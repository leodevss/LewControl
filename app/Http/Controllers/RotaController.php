<?php

namespace App\Http\Controllers;

use App\Models\Rota;
use App\Models\Cliente;
use Illuminate\Http\Request;

class RotaController extends Controller
{
    public function index()
    {
        $rotas = Rota::withCount('clientes')
            ->with('clientes')
            ->orderBy('nome')
            ->paginate(15);

        return view('rotas.index', compact('rotas'));
    }

    public function create()
    {
        $clientes = Cliente::orderBy('cidade')->orderBy('nome_orgao')->get();

        return view('rotas.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome'      => 'required|string|max:255|unique:rotas,nome',
            'descricao' => 'nullable|string|max:500',
            'clientes'  => 'nullable|array',
            'clientes.*' => 'exists:clientes,id',
        ], [
            'nome.required' => 'Informe o nome da rota.',
            'nome.unique'   => 'Já existe uma rota com este nome.',
        ]);

        $rota = Rota::create($request->only('nome', 'descricao'));

        // Vincular clientes selecionados a esta rota
        if ($request->filled('clientes')) {
            Cliente::whereIn('id', $request->clientes)->update(['rota_id' => $rota->id]);
        }

        return redirect('/rotas')->with('success', 'Rota cadastrada com sucesso!');
    }

    public function edit(Rota $rota)
    {
        $clientes = Cliente::orderBy('cidade')->orderBy('nome_orgao')->get();
        $clientesDaRota = $rota->clientes->pluck('id')->toArray();

        return view('rotas.edit', compact('rota', 'clientes', 'clientesDaRota'));
    }

    public function update(Request $request, Rota $rota)
    {
        $request->validate([
            'nome'      => 'required|string|max:255|unique:rotas,nome,' . $rota->id,
            'descricao' => 'nullable|string|max:500',
            'clientes'  => 'nullable|array',
            'clientes.*' => 'exists:clientes,id',
        ], [
            'nome.required' => 'Informe o nome da rota.',
            'nome.unique'   => 'Já existe uma rota com este nome.',
        ]);

        $rota->update($request->only('nome', 'descricao'));

        // Desvincular clientes que foram removidos desta rota
        Cliente::where('rota_id', $rota->id)
            ->whereNotIn('id', $request->clientes ?? [])
            ->update(['rota_id' => null]);

        // Vincular clientes selecionados
        if ($request->filled('clientes')) {
            Cliente::whereIn('id', $request->clientes)->update(['rota_id' => $rota->id]);
        }

        return redirect('/rotas')->with('success', 'Rota atualizada com sucesso!');
    }

    public function destroy(Rota $rota)
    {
        // Desvincular clientes antes de excluir
        Cliente::where('rota_id', $rota->id)->update(['rota_id' => null]);

        $rota->delete();

        return redirect('/rotas')->with('success', 'Rota excluída com sucesso! Clientes desvinculados.');
    }
}
