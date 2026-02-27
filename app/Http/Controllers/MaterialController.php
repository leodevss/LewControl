<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index()
    {
        $materiais = Material::withCount('tipoServicos')->orderBy('categoria')->orderBy('nome')->paginate(20);
        $categorias = Material::whereNotNull('categoria')->distinct()->pluck('categoria')->sort();

        return view('materiais.index', compact('materiais', 'categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome'      => 'required|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'unidade'   => 'required|string|max:20',
        ]);

        Material::create($request->only('nome', 'categoria', 'unidade'));

        return redirect()->route('materiais.index')->with('success', 'Material cadastrado com sucesso!');
    }

    public function update(Request $request, Material $material)
    {
        $request->validate([
            'nome'      => 'required|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'unidade'   => 'required|string|max:20',
        ]);

        $material->update($request->only('nome', 'categoria', 'unidade'));

        return redirect()->route('materiais.index')->with('success', 'Material atualizado!');
    }

    public function destroy(Material $material)
    {
        if ($material->tipoServicos()->count() > 0) {
            return back()->with('error', 'Este material está vinculado a tipos de serviço. Remova os vínculos primeiro.');
        }

        $material->delete();
        return redirect()->route('materiais.index')->with('success', 'Material excluído!');
    }
}
