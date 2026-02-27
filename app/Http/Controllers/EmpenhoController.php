<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Empenho;
use Illuminate\Http\Request;

class EmpenhoController extends Controller
{
    public function index()
    {
        $empenhos = Empenho::with('cliente.rota')
            ->withCount('ordensServico')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('empenhos.index', compact('empenhos'));
    }

    public function create()
    {
        $clientes = Cliente::with('rota')->orderBy('nome_orgao')->get();

        return view('empenhos.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id'      => 'required|exists:clientes,id',
            'numero_empenho'  => 'required|string|max:255|unique:empenhos,numero_empenho',
            'valor_total'     => 'required|numeric|min:0.01',
            'data_validade'   => 'required|date|after_or_equal:today',
        ], [
            'cliente_id.required'       => 'Selecione um cliente.',
            'numero_empenho.required'   => 'Informe o número do empenho.',
            'numero_empenho.unique'     => 'Este número de empenho já está cadastrado.',
            'valor_total.required'      => 'Informe o valor total.',
            'valor_total.min'           => 'O valor deve ser maior que zero.',
            'data_validade.required'    => 'Informe a data de validade.',
            'data_validade.after_or_equal' => 'A data de validade não pode ser no passado.',
        ]);

        Empenho::create([
            'cliente_id'     => $request->cliente_id,
            'numero_empenho' => $request->numero_empenho,
            'valor_total'    => $request->valor_total,
            'saldo_atual'    => $request->valor_total, // Saldo inicial = valor total
            'data_validade'  => $request->data_validade,
            'ativo'          => true,
        ]);

        return redirect('/empenhos')->with('success', 'Empenho cadastrado com sucesso!');
    }

    public function edit(Empenho $empenho)
    {
        $clientes = Cliente::with('rota')->orderBy('nome_orgao')->get();

        return view('empenhos.edit', compact('empenho', 'clientes'));
    }

    public function update(Request $request, Empenho $empenho)
    {
        $request->validate([
            'cliente_id'      => 'required|exists:clientes,id',
            'numero_empenho'  => 'required|string|max:255|unique:empenhos,numero_empenho,' . $empenho->id,
            'valor_total'     => 'required|numeric|min:0.01',
            'data_validade'   => 'required|date',
            'ativo'           => 'required|boolean',
        ], [
            'cliente_id.required'     => 'Selecione um cliente.',
            'numero_empenho.required' => 'Informe o número do empenho.',
            'numero_empenho.unique'   => 'Este número de empenho já está cadastrado.',
            'valor_total.required'    => 'Informe o valor total.',
            'data_validade.required'  => 'Informe a data de validade.',
        ]);

        // Recalcular saldo se valor_total mudou
        $diferenca = $request->valor_total - $empenho->valor_total;
        $novoSaldo = $empenho->saldo_atual + $diferenca;

        if ($novoSaldo < 0) {
            return back()->withInput()->withErrors([
                'valor_total' => 'O novo valor total geraria saldo negativo. O saldo atual consumido é de R$ ' .
                    number_format($empenho->valor_total - $empenho->saldo_atual, 2, ',', '.') . '.'
            ]);
        }

        $empenho->update([
            'cliente_id'     => $request->cliente_id,
            'numero_empenho' => $request->numero_empenho,
            'valor_total'    => $request->valor_total,
            'saldo_atual'    => $novoSaldo,
            'data_validade'  => $request->data_validade,
            'ativo'          => $request->ativo,
        ]);

        return redirect('/empenhos')->with('success', 'Empenho atualizado com sucesso!');
    }

    public function destroy(Empenho $empenho)
    {
        if ($empenho->ordensServico()->count() > 0) {
            return back()->with('error', 'Não é possível excluir este empenho pois existem ordens de serviço vinculadas.');
        }

        $empenho->delete();

        return redirect('/empenhos')->with('success', 'Empenho excluído com sucesso!');
    }
}
