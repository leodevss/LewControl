<?php

namespace App\Http\Controllers;

use App\Models\OrdemServico;
use App\Models\Cobranca;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FaturamentoController extends Controller
{
    /**
     * Dashboard de Faturamento (Kanban)
     */
    public function index()
    {
        // Busca OS concluídas agrupadas por status de faturamento
        $aFaturar = OrdemServico::with(['empenho.cliente', 'tipoServico'])
            ->where('status', 'concluido')
            ->where('status_faturamento', 'a_faturar')
            ->orderBy('data_execucao')
            ->get();

        $nfEmitida = OrdemServico::with(['empenho.cliente', 'tipoServico'])
            ->where('status_faturamento', 'nf_emitida')
            ->orderBy('data_emissao_nf')
            ->get();

        $nfEnviada = OrdemServico::with(['empenho.cliente', 'tipoServico'])
            ->where('status_faturamento', 'nf_enviada')
            ->orderBy('data_envio_nf')
            ->get();

        $emCobranca = OrdemServico::with(['empenho.cliente', 'tipoServico', 'cobrancas'])
            ->where('status_faturamento', 'em_cobranca')
            ->orderBy('data_vencimento_nf')
            ->get();

        $pago = OrdemServico::with(['empenho.cliente', 'tipoServico'])
            ->where('status_faturamento', 'pago')
            ->orderBy('data_pagamento', 'desc')
            ->limit(20)
            ->get();

        // Estatísticas
        $totalAReceber = OrdemServico::whereIn('status_faturamento', ['nf_emitida', 'nf_enviada', 'em_cobranca'])
            ->sum('valor');

        $totalPendente = $aFaturar->count() + $nfEmitida->count() + $nfEnviada->count() + $emCobranca->count();

        return view('faturamento.index', compact(
            'aFaturar',
            'nfEmitida',
            'nfEnviada',
            'emCobranca',
            'pago',
            'totalAReceber',
            'totalPendente'
        ));
    }

    /**
     * Emitir Nota Fiscal
     */
    public function emitirNota(Request $request, OrdemServico $ordemServico)
    {
        $request->validate([
            'numero_nf' => 'required|string|max:50',
            'data_emissao_nf' => 'required|date',
            'data_vencimento_nf' => 'nullable|date',
            'arquivo_nf' => 'nullable|file|mimes:pdf|max:10240', // Máx 10MB
        ]);

        $dados = [
            'status_faturamento' => 'nf_emitida',
            'numero_nf' => $request->numero_nf,
            'data_emissao_nf' => $request->data_emissao_nf,
            'data_vencimento_nf' => $request->data_vencimento_nf,
        ];

        // Upload do PDF da NF
        if ($request->hasFile('arquivo_nf')) {
            $arquivo = $request->file('arquivo_nf');
            $nomeArquivo = 'NF_' . $request->numero_nf . '_OS' . $ordemServico->id . '.' . $arquivo->getClientOriginalExtension();
            $caminho = $arquivo->storeAs('notas_fiscais', $nomeArquivo, 'public');
            $dados['arquivo_nf'] = $caminho;
        }

        $ordemServico->update($dados);

        return back()->with('success', "Nota Fiscal #{$request->numero_nf} emitida com sucesso!");
    }

    /**
     * Gera link mailto com email de cobrança pronto
     */
    public function gerarEmailCobranca(OrdemServico $ordemServico)
    {
        $cliente = $ordemServico->empenho->cliente;
        $emailCliente = $cliente->email ?? $cliente->email_nf ?? '';

        if (empty($emailCliente)) {
            return back()->with('error', 'Cliente não possui email cadastrado!');
        }

        // Monta o corpo do email
        $assunto = "Nota Fiscal {$ordemServico->numero_nf} - Serviço Prestado";

        $corpo = "Prezados,\n\n";
        $corpo .= "Segue em anexo a Nota Fiscal de Serviço referente ao atendimento realizado.\n\n";
        $corpo .= "Dados da Nota Fiscal:\n";
        $corpo .= "• Número: {$ordemServico->numero_nf}\n";
        $corpo .= "• Emissão: " . \Carbon\Carbon::parse($ordemServico->data_emissao_nf)->format('d/m/Y') . "\n";
        if ($ordemServico->data_vencimento_nf) {
            $corpo .= "• Vencimento: " . \Carbon\Carbon::parse($ordemServico->data_vencimento_nf)->format('d/m/Y') . "\n";
        }
        $corpo .= "• Valor: R$ " . number_format($ordemServico->valor, 2, ',', '.') . "\n\n";
        $corpo .= "Descrição: {$ordemServico->descricao_servico}\n\n";
        $corpo .= "Ficamos à disposição para quaisquer esclarecimentos.\n\n";
        $corpo .= "Atenciosamente,\n";
        $corpo .= auth()->user()->name ?? "LewControl";

        // Codifica para URL
        $mailto = "mailto:" . urlencode($emailCliente);
        $mailto .= "?subject=" . urlencode($assunto);
        $mailto .= "&body=" . urlencode($corpo);

        // Retorna view com script que abre o email e volta
        return view('faturamento.email-redirect', compact('mailto'));
    }

    /**
     * Enviar Nota Fiscal para o cliente
     */
    public function enviarNota(Request $request, OrdemServico $ordemServico)
    {
        $request->validate([
            'data_envio_nf' => 'required|date',
        ]);

        $ordemServico->update([
            'status_faturamento' => 'nf_enviada',
            'data_envio_nf' => $request->data_envio_nf,
        ]);

        return back()->with('success', "NF #{$ordemServico->numero_nf} marcada como enviada!");
    }

    /**
     * Registrar tentativa de cobrança
     */
    public function registrarCobranca(Request $request, OrdemServico $ordemServico)
    {
        $request->validate([
            'responsavel_cobranca' => 'nullable|string|max:255',
            'contato_cliente' => 'nullable|string|max:255',
            'observacao' => 'nullable|string',
            'proxima_cobranca' => 'nullable|date',
        ]);

        // Cria registro de cobrança
        Cobranca::create([
            'ordem_servico_id' => $ordemServico->id,
            'data_cobranca' => now(),
            'responsavel_cobranca' => $request->responsavel_cobranca ?? auth()->user()->name,
            'contato_cliente' => $request->contato_cliente,
            'observacao' => $request->observacao,
            'proxima_cobranca' => $request->proxima_cobranca,
        ]);

        // Atualiza status da OS para "em cobrança" se ainda não estiver
        if ($ordemServico->status_faturamento === 'nf_enviada') {
            $ordemServico->update(['status_faturamento' => 'em_cobranca']);
        }

        return back()->with('success', 'Cobrança registrada com sucesso!');
    }

    /**
     * Registrar pagamento recebido
     */
    public function registrarPagamento(Request $request, OrdemServico $ordemServico)
    {
        $request->validate([
            'data_pagamento' => 'required|date',
            'valor_pago' => 'required|numeric|min:0',
        ]);

        $ordemServico->update([
            'status' => 'faturado',
            'status_faturamento' => 'pago',
            'data_pagamento' => $request->data_pagamento,
            'valor_pago' => $request->valor_pago,
        ]);

        return back()->with('success', "Pagamento de R$ " . number_format($request->valor_pago, 2, ',', '.') . " registrado!");
    }

    /**
     * Ver histórico de cobranças de uma OS
     */
    public function historicoCobrancas(OrdemServico $ordemServico)
    {
        $cobrancas = $ordemServico->cobrancas()->orderBy('data_cobranca', 'desc')->get();
        return response()->json($cobrancas);
    }
}
