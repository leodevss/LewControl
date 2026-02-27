<?php

namespace App\Http\Controllers;

use App\Models\OrdemServico;
use App\Models\Empenho;
use App\Models\Cliente;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RelatorioController extends Controller
{
    public function index(Request $request)
    {
        $ano = $request->get('ano', Carbon::now()->year);

        // Faturamento mensal (últimos 12 meses)
        $faturamentoMensal = [];
        for ($i = 11; $i >= 0; $i--) {
            $mes = Carbon::now()->subMonths($i);
            $inicio = $mes->copy()->startOfMonth();
            $fim = $mes->copy()->endOfMonth();

            $faturado = OrdemServico::where('status_faturamento', 'pago')
                ->whereBetween('data_pagamento', [$inicio, $fim])
                ->sum('valor_pago');

            $emitido = OrdemServico::whereNotIn('status_faturamento', ['a_faturar'])
                ->whereBetween('data_emissao_nf', [$inicio, $fim])
                ->sum('valor');

            $faturamentoMensal[] = [
                'mes' => $mes->translatedFormat('M/y'),
                'pago' => round($faturado, 2),
                'emitido' => round($emitido, 2),
            ];
        }

        // OS por status
        $osPorStatus = [
            'pendente' => OrdemServico::where('status', 'pendente')->count(),
            'em_andamento' => OrdemServico::where('status', 'em_andamento')->count(),
            'concluido' => OrdemServico::where('status', 'concluido')->count(),
            'faturado' => OrdemServico::where('status', 'faturado')->count(),
            'cancelado' => OrdemServico::where('status', 'cancelado')->count(),
        ];

        // Pipeline faturamento
        $pipeline = [
            'a_faturar' => OrdemServico::where('status_faturamento', 'a_faturar')->where('status', 'concluido')->count(),
            'nf_emitida' => OrdemServico::where('status_faturamento', 'nf_emitida')->count(),
            'nf_enviada' => OrdemServico::where('status_faturamento', 'nf_enviada')->count(),
            'em_cobranca' => OrdemServico::where('status_faturamento', 'em_cobranca')->count(),
            'pago' => OrdemServico::where('status_faturamento', 'pago')->count(),
        ];

        // Top clientes por valor faturado
        $topClientes = Cliente::select('clientes.id', 'clientes.nome_orgao')
            ->join('empenhos', 'clientes.id', '=', 'empenhos.cliente_id')
            ->join('ordem_servicos', 'empenhos.id', '=', 'ordem_servicos.empenho_id')
            ->where('ordem_servicos.status_faturamento', 'pago')
            ->groupBy('clientes.id', 'clientes.nome_orgao')
            ->selectRaw('SUM(ordem_servicos.valor_pago) as total_pago')
            ->selectRaw('COUNT(ordem_servicos.id) as total_os')
            ->orderByDesc('total_pago')
            ->limit(10)
            ->get();

        // Resumo geral
        $resumo = [
            'total_os' => OrdemServico::count(),
            'os_mes' => OrdemServico::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)->count(),
            'total_faturado' => OrdemServico::where('status_faturamento', 'pago')->sum('valor_pago'),
            'total_a_receber' => OrdemServico::whereIn('status_faturamento', ['nf_emitida', 'nf_enviada', 'em_cobranca'])->sum('valor'),
            'ticket_medio' => OrdemServico::where('valor', '>', 0)->avg('valor'),
            'tempo_medio_pagamento' => $this->tempoMedioPagamento(),
            'total_clientes' => Cliente::count(),
            'empenhos_ativos' => Empenho::where('ativo', true)->count(),
        ];

        // NFs vencidas (para tabela de atenção)
        $nfsVencidas = OrdemServico::with('empenho.cliente')
            ->whereIn('status_faturamento', ['nf_emitida', 'nf_enviada', 'em_cobranca'])
            ->whereNotNull('data_vencimento_nf')
            ->where('data_vencimento_nf', '<', Carbon::today())
            ->orderBy('data_vencimento_nf')
            ->get();

        return view('relatorios.index', compact(
            'faturamentoMensal',
            'osPorStatus',
            'pipeline',
            'topClientes',
            'resumo',
            'nfsVencidas',
            'ano'
        ));
    }

    private function tempoMedioPagamento()
    {
        $osComPagamento = OrdemServico::where('status_faturamento', 'pago')
            ->whereNotNull('data_emissao_nf')
            ->whereNotNull('data_pagamento')
            ->get();

        if ($osComPagamento->isEmpty()) {
            return 0;
        }

        $totalDias = 0;
        foreach ($osComPagamento as $os) {
            $totalDias += Carbon::parse($os->data_emissao_nf)->diffInDays($os->data_pagamento);
        }

        return round($totalDias / $osComPagamento->count());
    }
}
