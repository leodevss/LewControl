<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Empenho;
use App\Models\OrdemServico;
use App\Models\TipoServico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrdemServicoController extends Controller
{
    /**
     * Lista todas as OS com filtros.
     */
    public function index(Request $request)
    {
        $query = OrdemServico::with(['empenho.cliente.rota', 'tipoServico']);

        // Filtro por status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtro por cliente
        if ($request->filled('cliente')) {
            $query->whereHas('empenho.cliente', function ($q) use ($request) {
                $q->where('id', $request->cliente);
            });
        }

        // Filtro por período
        if ($request->filled('periodo')) {
            switch ($request->periodo) {
                case 'hoje':
                    $query->whereDate('data_execucao', today());
                    break;
                case 'semana':
                    $query->whereBetween('data_execucao', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'mes':
                    $query->whereMonth('data_execucao', now()->month)
                          ->whereYear('data_execucao', now()->year);
                    break;
            }
        }

        // Filtro por prioridade
        if ($request->filled('prioridade')) {
            $query->where('prioridade', $request->prioridade);
        }

        $ordens = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        $clientes = Cliente::orderBy('nome_orgao')->get();

        return view('os.index', compact('ordens', 'clientes'));
    }

    /**
     * Mostra o formulário de criar nova OS.
     */
    public function create()
    {
        $clientes = Cliente::with('rota')
            ->whereHas('empenhos', function ($q) {
                $q->where('ativo', true)->where('saldo_atual', '>', 0);
            })
            ->orderBy('nome_orgao')
            ->get();

        $clientesSemEmpenho = Cliente::whereDoesntHave('empenhos', function ($q) {
                $q->where('ativo', true)->where('saldo_atual', '>', 0);
            })
            ->orderBy('nome_orgao')
            ->get();

        $tiposServico = TipoServico::where('ativo', true)->orderBy('nome')->get();

        return view('os.create', compact('clientes', 'clientesSemEmpenho', 'tiposServico'));
    }

    /**
     * Salva a nova OS no banco.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cliente_id'          => 'required',
            'empenho_id'          => 'required|exists:empenhos,id',
            'tipo_servico_id'     => 'nullable|exists:tipo_servicos,id',
            'descricao_servico'   => 'required|string|max:255',
            'valor'               => 'required|numeric|min:0.01',
            'data_execucao'       => 'required|date',
            'prioridade'          => 'nullable|string',
            'complexidade'        => 'nullable|in:simples,medio,complexo',
            'link_relatorio_auvo' => 'nullable|url|max:255',
        ], [
            'empenho_id.required' => 'É obrigatório selecionar um Empenho (Contrato).',
            'valor.required'      => 'O valor do serviço é obrigatório.',
        ]);

        $empenho = Empenho::findOrFail($request->empenho_id);

        if ($request->valor > $empenho->saldo_atual) {
            return back()
                ->withInput()
                ->withErrors([
                    'valor' => "Saldo Insuficiente! O contrato tem apenas R$ " .
                               number_format($empenho->saldo_atual, 2, ',', '.') . " disponíveis."
                ]);
        }

        DB::transaction(function () use ($request, $empenho) {
            OrdemServico::create([
                'empenho_id'          => $request->empenho_id,
                'tipo_servico_id'     => $request->tipo_servico_id,
                'descricao_servico'   => $request->descricao_servico,
                'valor'               => $request->valor,
                'link_relatorio_auvo' => $request->link_relatorio_auvo,
                'status'              => 'pendente',
                'data_execucao'       => $request->data_execucao,
                'prioridade'          => $request->prioridade ?? 'normal',
                'complexidade'        => $request->complexidade ?? 'simples',
            ]);

            $empenho->decrement('saldo_atual', $request->valor);
        });

        return redirect()->route('os.index')
            ->with('success', 'Ordem de Serviço criada com sucesso! Saldo atualizado.');
    }

    /**
     * Formulário de edição da OS.
     */
    public function edit(OrdemServico $ordemServico)
    {
        $ordemServico->load('empenho.cliente');
        $tiposServico = TipoServico::where('ativo', true)->orderBy('nome')->get();

        return view('os.edit', compact('ordemServico', 'tiposServico'));
    }

    /**
     * Atualiza a OS no banco.
     */
    public function update(Request $request, OrdemServico $ordemServico)
    {
        $request->validate([
            'tipo_servico_id'     => 'nullable|exists:tipo_servicos,id',
            'descricao_servico'   => 'required|string|max:255',
            'valor'               => 'required|numeric|min:0.01',
            'data_execucao'       => 'required|date',
            'prioridade'          => 'nullable|string',
            'complexidade'        => 'nullable|in:simples,medio,complexo',
            'link_relatorio_auvo' => 'nullable|url|max:255',
        ]);

        $valorAntigo = $ordemServico->valor;
        $valorNovo = $request->valor;
        $diferenca = $valorNovo - $valorAntigo;

        // Se o valor aumentou, verifica saldo
        if ($diferenca > 0) {
            $empenho = $ordemServico->empenho;
            if ($diferenca > $empenho->saldo_atual) {
                return back()->withInput()->withErrors([
                    'valor' => "Saldo Insuficiente! O contrato tem apenas R$ " .
                               number_format($empenho->saldo_atual, 2, ',', '.') . " disponíveis."
                ]);
            }
        }

        DB::transaction(function () use ($request, $ordemServico, $diferenca) {
            $ordemServico->update([
                'tipo_servico_id'     => $request->tipo_servico_id,
                'descricao_servico'   => $request->descricao_servico,
                'valor'               => $request->valor,
                'data_execucao'       => $request->data_execucao,
                'prioridade'          => $request->prioridade ?? 'normal',
                'complexidade'        => $request->complexidade ?? 'simples',
                'link_relatorio_auvo' => $request->link_relatorio_auvo,
            ]);

            // Ajusta saldo do empenho
            if ($diferenca != 0) {
                $empenho = $ordemServico->empenho;
                $empenho->decrement('saldo_atual', $diferenca);
            }
        });

        return redirect()->route('os.index')
            ->with('success', "OS #{$ordemServico->id} atualizada com sucesso!");
    }

    /**
     * Exclui a OS e devolve o saldo ao empenho.
     */
    public function destroy(OrdemServico $ordemServico)
    {
        if (!in_array($ordemServico->status, ['pendente', 'cancelado'])) {
            return back()->with('error', 'Só é possível excluir OS pendentes ou canceladas.');
        }

        DB::transaction(function () use ($ordemServico) {
            // Devolve o valor ao saldo do empenho
            if ($ordemServico->status === 'pendente') {
                $ordemServico->empenho->increment('saldo_atual', $ordemServico->valor);
            }
            $ordemServico->delete();
        });

        return redirect()->route('os.index')
            ->with('success', "OS #{$ordemServico->id} excluída e saldo devolvido ao empenho.");
    }

    /**
     * API: Busca global.
     */
    public function buscaGlobal(Request $request)
    {
        $termo = $request->get('q', '');
        if (strlen($termo) < 2) {
            return response()->json([]);
        }

        $resultados = [];

        // Busca OS
        $oss = OrdemServico::with('empenho.cliente')
            ->where(function ($q) use ($termo) {
                $q->where('id', 'like', "%{$termo}%")
                  ->orWhere('descricao_servico', 'like', "%{$termo}%")
                  ->orWhere('numero_nf', 'like', "%{$termo}%");
            })
            ->limit(5)->get();

        foreach ($oss as $os) {
            $resultados[] = [
                'tipo' => 'OS',
                'icone' => 'clipboard-check',
                'titulo' => "OS #{$os->id}",
                'detalhe' => $os->empenho->cliente->nome_orgao ?? '—',
                'url' => route('os.index', ['status' => $os->status]),
            ];
        }

        // Busca Clientes
        $clientes = Cliente::where('nome_orgao', 'like', "%{$termo}%")
            ->orWhere('cidade', 'like', "%{$termo}%")
            ->limit(5)->get();

        foreach ($clientes as $c) {
            $resultados[] = [
                'tipo' => 'Cliente',
                'icone' => 'building',
                'titulo' => $c->nome_orgao,
                'detalhe' => $c->cidade ?? '—',
                'url' => route('clientes.edit', $c),
            ];
        }

        // Busca Empenhos
        $empenhos = Empenho::with('cliente')
            ->where('numero_empenho', 'like', "%{$termo}%")
            ->limit(5)->get();

        foreach ($empenhos as $e) {
            $resultados[] = [
                'tipo' => 'Empenho',
                'icone' => 'wallet2',
                'titulo' => $e->numero_empenho,
                'detalhe' => $e->cliente->nome_orgao ?? '—',
                'url' => route('empenhos.edit', $e),
            ];
        }

        return response()->json($resultados);
    }

    /**
     * API AJAX: Busca empenhos ao selecionar o cliente no formulário.
     */
    public function empenhosPorCliente($cliente_id)
    {
        $empenhos = Empenho::where('cliente_id', $cliente_id)
            ->where('ativo', true)
            ->where('saldo_atual', '>', 0)
            ->get(['id', 'numero_empenho', 'saldo_atual', 'valor_total', 'data_validade']);

        return response()->json($empenhos);
    }

    /**
     * API AJAX: Oportunidade Logística.
     */
    public function verificarRota($cliente_id)
    {
        $cliente = Cliente::with('rota')->findOrFail($cliente_id);

        if (!$cliente->rota) {
             return response()->json(['tem_oportunidade' => false]);
        }

        $rota = $cliente->rota;

        $outrosClientes = Cliente::where('rota_id', $rota->id)
            ->where('id', '!=', $cliente->id)
            ->get();

        $pendencias = [];

        foreach ($outrosClientes as $outroCliente) {
            $qtdPendentes = OrdemServico::whereHas('empenho', function ($query) use ($outroCliente) {
                $query->where('cliente_id', $outroCliente->id);
            })->where('status', 'pendente')->count();

            if ($qtdPendentes > 0) {
                $pendencias[] = [
                    'cliente' => $outroCliente->nome_orgao,
                    'cidade'  => $outroCliente->cidade,
                    'qtd'     => $qtdPendentes,
                ];
            }
        }

        return response()->json([
            'rota_nome'        => $rota->nome,
            'cliente_cidade'   => $cliente->cidade,
            'tem_oportunidade' => count($pendencias) > 0,
            'pendencias'       => $pendencias,
        ]);
    }

    /**
     * Atualiza o status.
     */
    public function atualizarStatus(Request $request, OrdemServico $ordemServico)
    {
        $request->validate([
            'status' => 'required|in:pendente,concluido,faturado,cancelado',
        ]);

        $dados = ['status' => $request->status];

        if ($request->status === 'concluido') {
            $dados['status_faturamento'] = 'a_faturar';
        }

        $ordemServico->update($dados);

        $mensagem = "Status da OS #{$ordemServico->id} atualizado para {$request->status}.";

        if ($request->status === 'concluido') {
            $mensagem .= " A OS está pronta para faturamento!";
        }

        return back()->with('success', $mensagem);
    }

    /**
     * Gera PDF para AUVO.
     */
    public function exportAuvo(Request $request)
    {
        $query = OrdemServico::with([
            'empenho.cliente.rota',
            'tipoServico',
            'equipe.membros'
        ])
        ->where('status', 'pendente');

        $periodo = $request->get('periodo');
        $dataInicio = null;
        $dataFim = null;

        switch ($periodo) {
            case 'hoje':
                $dataInicio = now()->startOfDay();
                $dataFim = now()->endOfDay();
                break;
            case 'semana':
                $dataInicio = now()->startOfWeek();
                $dataFim = now()->endOfWeek();
                break;
            case 'mes':
                $dataInicio = now()->startOfMonth();
                $dataFim = now()->endOfMonth();
                break;
        }

        if ($dataInicio && $dataFim) {
            $query->whereBetween('data_execucao', [$dataInicio, $dataFim]);
        }

        $ordensServico = $query->orderBy('data_execucao')->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('os.export-auvo', compact('ordensServico'));
        $pdf->setPaper('a4', 'portrait');

        $sufixoPeriodo = $periodo ? '_' . $periodo : '';
        $nomeArquivo = 'export_auvo' . $sufixoPeriodo . '_' . now()->format('Y-m-d_His') . '.pdf';
        return $pdf->download($nomeArquivo);
    }
}
