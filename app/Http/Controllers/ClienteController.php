<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Rota;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::with('rota')
            ->withCount('empenhos')
            ->orderBy('nome_orgao')
            ->paginate(15);

        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        $rotas = Rota::orderBy('nome')->get();
        return view('clientes.create', compact('rotas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rota_id'      => 'required|exists:rotas,id',
            'nome_orgao'   => 'required|string|max:255',
            'cnpj'         => 'nullable|string|max:20',
            'email_nf'     => 'nullable|email|max:255',
            'cidade'       => 'required|string|max:255',
            'endereco'     => 'nullable|string|max:500',
            'responsavel'  => 'nullable|string|max:255',
            'telefone'     => 'nullable|string|max:20',
        ]);

        Cliente::create($request->only('rota_id', 'nome_orgao', 'cnpj', 'email_nf', 'cidade', 'endereco', 'responsavel', 'telefone'));

        return redirect()->route('clientes.index')->with('success', 'Cliente cadastrado com sucesso!');
    }

    public function edit(Cliente $cliente)
    {
        $rotas = Rota::orderBy('nome')->get();
        return view('clientes.edit', compact('cliente', 'rotas'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $request->validate([
            'rota_id'      => 'required|exists:rotas,id',
            'nome_orgao'   => 'required|string|max:255',
            'cnpj'         => 'nullable|string|max:20',
            'email_nf'     => 'nullable|email|max:255',
            'cidade'       => 'required|string|max:255',
            'endereco'     => 'nullable|string|max:500',
            'responsavel'  => 'nullable|string|max:255',
            'telefone'     => 'nullable|string|max:20',
        ]);

        $cliente->update($request->only('rota_id', 'nome_orgao', 'cnpj', 'email_nf', 'cidade', 'endereco', 'responsavel', 'telefone'));

        return redirect()->route('clientes.index')->with('success', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Cliente $cliente)
    {
        if ($cliente->empenhos()->count() > 0) {
            return back()->with('error', 'Não é possível excluir este cliente pois existem empenhos vinculados.');
        }

        $cliente->delete();
        return redirect()->route('clientes.index')->with('success', 'Cliente excluído com sucesso!');
    }
}
