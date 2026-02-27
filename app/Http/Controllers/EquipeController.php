<?php

namespace App\Http\Controllers;

use App\Models\Equipe;
use App\Models\Membro;
use Illuminate\Http\Request;

class EquipeController extends Controller
{
    public function index()
    {
        $equipes = Equipe::with('membros')->withCount('membros')->latest()->paginate(15);
        return view('equipes.index', compact('equipes'));
    }

    public function create()
    {
        return view('equipes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'membros' => 'required|array|min:1',
            'membros.*.nome' => 'required|string|max:255',
            'membros.*.telefone' => 'nullable|string|max:20',
            'membros.*.cargo' => 'required|in:tecnico,lider',
        ]);

        $equipe = Equipe::create(['nome' => $request->nome]);

        foreach ($request->membros as $membro) {
            $equipe->membros()->create($membro);
        }

        return redirect()->route('equipes.index')->with('success', "Equipe \"{$equipe->nome}\" criada com {$equipe->membros()->count()} membro(s).");
    }

    public function edit(Equipe $equipe)
    {
        $equipe->load('membros');
        return view('equipes.edit', compact('equipe'));
    }

    public function update(Request $request, Equipe $equipe)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'ativa' => 'nullable|boolean',
            'membros' => 'required|array|min:1',
            'membros.*.id' => 'nullable|integer',
            'membros.*.nome' => 'required|string|max:255',
            'membros.*.telefone' => 'nullable|string|max:20',
            'membros.*.cargo' => 'required|in:tecnico,lider',
        ]);

        $equipe->update([
            'nome' => $request->nome,
            'ativa' => $request->boolean('ativa', true),
        ]);

        // IDs dos membros mantidos
        $idsRecebidos = collect($request->membros)->pluck('id')->filter()->toArray();

        // Remove membros que não vieram no request
        $equipe->membros()->whereNotIn('id', $idsRecebidos)->delete();

        // Cria ou atualiza membros
        foreach ($request->membros as $dados) {
            if (!empty($dados['id'])) {
                Membro::where('id', $dados['id'])->update([
                    'nome' => $dados['nome'],
                    'telefone' => $dados['telefone'] ?? null,
                    'cargo' => $dados['cargo'],
                ]);
            } else {
                $equipe->membros()->create($dados);
            }
        }

        return redirect()->route('equipes.index')->with('success', "Equipe \"{$equipe->nome}\" atualizada.");
    }

    public function destroy(Equipe $equipe)
    {
        $nome = $equipe->nome;
        $equipe->delete();
        return redirect()->route('equipes.index')->with('success', "Equipe \"{$nome}\" excluída.");
    }
}
