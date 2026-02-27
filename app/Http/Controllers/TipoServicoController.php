<?php

namespace App\Http\Controllers;

use App\Models\TipoServico;
use App\Models\Material;
use Illuminate\Http\Request;

class TipoServicoController extends Controller
{
    public function index()
    {
        $tipos = TipoServico::withCount('materiais')
            ->with('materiais')
            ->orderBy('nome')
            ->paginate(15);

        return view('tipo-servicos.index', compact('tipos'));
    }

    public function create()
    {
        $materiais = Material::orderBy('categoria')->orderBy('nome')->get();
        return view('tipo-servicos.create', compact('materiais'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome'                 => 'required|string|max:255',
            'descricao_padrao'     => 'nullable|string',
            'complexidade_padrao'  => 'required|in:simples,medio,complexo',
            'materiais'            => 'nullable|array',
            'materiais.*.id'       => 'required_with:materiais|exists:materiais,id',
            'materiais.*.qtd'      => 'required_with:materiais|numeric|min:0.01',
        ]);

        $tipo = TipoServico::create($request->only('nome', 'descricao_padrao', 'complexidade_padrao'));

        if ($request->has('materiais')) {
            $syncData = [];
            foreach ($request->materiais as $item) {
                $syncData[$item['id']] = ['quantidade' => $item['qtd']];
            }
            $tipo->materiais()->sync($syncData);
        }

        return redirect()->route('tipo-servicos.index')->with('success', 'Tipo de serviço criado com sucesso!');
    }

    public function edit(TipoServico $tipoServico)
    {
        $tipoServico->load('materiais');
        $materiais = Material::orderBy('categoria')->orderBy('nome')->get();

        return view('tipo-servicos.edit', compact('tipoServico', 'materiais'));
    }

    public function update(Request $request, TipoServico $tipoServico)
    {
        $request->validate([
            'nome'                 => 'required|string|max:255',
            'descricao_padrao'     => 'nullable|string',
            'complexidade_padrao'  => 'required|in:simples,medio,complexo',
            'materiais'            => 'nullable|array',
            'materiais.*.id'       => 'required_with:materiais|exists:materiais,id',
            'materiais.*.qtd'      => 'required_with:materiais|numeric|min:0.01',
        ]);

        $tipoServico->update($request->only('nome', 'descricao_padrao', 'complexidade_padrao'));

        $syncData = [];
        if ($request->has('materiais')) {
            foreach ($request->materiais as $item) {
                $syncData[$item['id']] = ['quantidade' => $item['qtd']];
            }
        }
        $tipoServico->materiais()->sync($syncData);

        return redirect()->route('tipo-servicos.index')->with('success', 'Tipo de serviço atualizado!');
    }

    public function destroy(TipoServico $tipoServico)
    {
        $tipoServico->delete();
        return redirect()->route('tipo-servicos.index')->with('success', 'Tipo de serviço excluído!');
    }

    public function apiShow(TipoServico $tipoServico)
    {
        $tipoServico->load('materiais');

        return response()->json([
            'id'                  => $tipoServico->id,
            'nome'                => $tipoServico->nome,
            'descricao_padrao'    => $tipoServico->descricao_padrao,
            'complexidade_padrao' => $tipoServico->complexidade_padrao,
            'materiais'           => $tipoServico->materiais->map(fn($m) => [
                'id'        => $m->id,
                'nome'      => $m->nome,
                'unidade'   => $m->unidade,
                'categoria' => $m->categoria,
                'quantidade' => $m->pivot->quantidade,
            ]),
        ]);
    }
}
