<?php

namespace App\Http\Controllers;

use App\Models\OrdemServico;
use App\Models\Empenho;
use App\Models\Cobranca;
use Carbon\Carbon;

class NotificacaoController extends Controller
{
    public function listar()
    {
        $notificacoes = [];
        $hoje = Carbon::today();

        // 1. NFs VENCIDAS (não pagas)
        $nfsVencidas = OrdemServico::with('empenho.cliente')
            ->whereIn('status_faturamento', ['nf_emitida', 'nf_enviada', 'em_cobranca'])
            ->whereNotNull('data_vencimento_nf')
            ->where('data_vencimento_nf', '<', $hoje)
            ->orderBy('data_vencimento_nf')
            ->get();

        foreach ($nfsVencidas as $os) {
            $dias = $hoje->diffInDays($os->data_vencimento_nf);
            $notificacoes[] = [
                'tipo' => 'danger',
                'icone' => 'exclamation-triangle-fill',
                'titulo' => "NF {$os->numero_nf} vencida há {$dias} dias",
                'detalhe' => $os->empenho->cliente->nome_orgao ?? 'Cliente',
                'valor' => 'R$ ' . number_format($os->valor, 2, ',', '.'),
                'link' => route('faturamento.index'),
                'tempo' => Carbon::parse($os->data_vencimento_nf)->format('d/m/Y'),
            ];
        }

        // 2. NFs VENCENDO EM 7 DIAS
        $nfsVencendo = OrdemServico::with('empenho.cliente')
            ->whereIn('status_faturamento', ['nf_emitida', 'nf_enviada', 'em_cobranca'])
            ->whereNotNull('data_vencimento_nf')
            ->whereBetween('data_vencimento_nf', [$hoje, $hoje->copy()->addDays(7)])
            ->orderBy('data_vencimento_nf')
            ->get();

        foreach ($nfsVencendo as $os) {
            $dias = $hoje->diffInDays($os->data_vencimento_nf);
            $label = $dias === 0 ? 'vence HOJE' : "vence em {$dias} dias";
            $notificacoes[] = [
                'tipo' => 'warning',
                'icone' => 'clock-fill',
                'titulo' => "NF {$os->numero_nf} {$label}",
                'detalhe' => $os->empenho->cliente->nome_orgao ?? 'Cliente',
                'valor' => 'R$ ' . number_format($os->valor, 2, ',', '.'),
                'link' => route('faturamento.index'),
                'tempo' => Carbon::parse($os->data_vencimento_nf)->format('d/m/Y'),
            ];
        }

        // 3. COBRANÇAS AGENDADAS PARA HOJE OU ATRASADAS
        $cobrancasPendentes = Cobranca::with('ordemServico.empenho.cliente')
            ->whereNotNull('proxima_cobranca')
            ->where('proxima_cobranca', '<=', $hoje)
            ->whereHas('ordemServico', function ($q) {
                $q->where('status_faturamento', '!=', 'pago');
            })
            ->orderBy('proxima_cobranca')
            ->get();

        foreach ($cobrancasPendentes as $cob) {
            $os = $cob->ordemServico;
            $atrasada = Carbon::parse($cob->proxima_cobranca)->lt($hoje);
            $notificacoes[] = [
                'tipo' => $atrasada ? 'warning' : 'info',
                'icone' => 'telephone-fill',
                'titulo' => $atrasada ? "Cobrança atrasada - NF {$os->numero_nf}" : "Cobrar hoje - NF {$os->numero_nf}",
                'detalhe' => $os->empenho->cliente->nome_orgao ?? 'Cliente',
                'valor' => '',
                'link' => route('faturamento.index'),
                'tempo' => Carbon::parse($cob->proxima_cobranca)->format('d/m/Y'),
            ];
        }

        // 4. EMPENHOS CRÍTICOS (saldo < 20%)
        $empenhosCriticos = Empenho::with('cliente')
            ->where('ativo', true)
            ->whereRaw('saldo_atual < (valor_total * 0.20)')
            ->where('saldo_atual', '>', 0)
            ->get();

        foreach ($empenhosCriticos as $emp) {
            $percent = $emp->valor_total > 0 ? round(($emp->saldo_atual / $emp->valor_total) * 100) : 0;
            $notificacoes[] = [
                'tipo' => 'danger',
                'icone' => 'wallet2',
                'titulo' => "Empenho com apenas {$percent}% de saldo",
                'detalhe' => $emp->cliente->nome_orgao ?? 'Cliente',
                'valor' => 'R$ ' . number_format($emp->saldo_atual, 2, ',', '.'),
                'link' => route('empenhos.index'),
                'tempo' => $emp->numero_empenho,
            ];
        }

        // 5. OS CONCLUÍDAS SEM FATURAR (há mais de 3 dias)
        $osSemFaturar = OrdemServico::with('empenho.cliente')
            ->where('status', 'concluido')
            ->where('status_faturamento', 'a_faturar')
            ->where('updated_at', '<', $hoje->copy()->subDays(3))
            ->get();

        foreach ($osSemFaturar as $os) {
            $dias = $hoje->diffInDays($os->updated_at);
            $notificacoes[] = [
                'tipo' => 'info',
                'icone' => 'receipt',
                'titulo' => "OS #{$os->id} concluída há {$dias} dias sem NF",
                'detalhe' => $os->empenho->cliente->nome_orgao ?? 'Cliente',
                'valor' => 'R$ ' . number_format($os->valor, 2, ',', '.'),
                'link' => route('faturamento.index'),
                'tempo' => $os->updated_at->format('d/m/Y'),
            ];
        }

        return response()->json([
            'total' => count($notificacoes),
            'notificacoes' => $notificacoes,
        ]);
    }
}
