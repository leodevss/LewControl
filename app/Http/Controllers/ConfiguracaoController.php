<?php

namespace App\Http\Controllers;

use App\Models\Configuracao;
use Illuminate\Http\Request;

class ConfiguracaoController extends Controller
{
    public function index()
    {
        $configs = [
            'tempo_simples' => Configuracao::get('tempo_simples', '60'),
            'tempo_medio' => Configuracao::get('tempo_medio', '120'),
            'tempo_complexo' => Configuracao::get('tempo_complexo', '240'),
        ];

        return view('configuracoes.index', compact('configs'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'tempo_simples' => 'required|integer|min:15|max:720',
            'tempo_medio' => 'required|integer|min:15|max:720',
            'tempo_complexo' => 'required|integer|min:15|max:720',
        ]);

        Configuracao::set('tempo_simples', $request->tempo_simples);
        Configuracao::set('tempo_medio', $request->tempo_medio);
        Configuracao::set('tempo_complexo', $request->tempo_complexo);

        return back()->with('success', 'Configurações atualizadas com sucesso.');
    }
}
