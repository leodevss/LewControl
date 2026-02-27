<?php

namespace App\Http\Controllers;

use App\Models\OrdemServico;
use App\Models\Empenho;
use App\Models\Rota;
use App\Models\Cliente;
use App\Models\Equipe;
use App\Models\Material;
use App\Models\TipoServico;
use App\Models\Viagem;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $inicioMes = Carbon::now()->startOfMonth();
        $fimMes = Carbon::now()->endOfMonth();

        // Total faturado no mês (OS com status 'faturado')
        $totalFaturadoMes = OrdemServico::where('status', 'faturado')
            ->whereBetween('data_execucao', [$inicioMes, $fimMes])
            ->sum('valor');

        // Total de OS pendentes
        $totalPendentes = OrdemServico::where('status', 'pendente')->count();

        // Empenhos críticos: saldo_atual < 20% do valor_total
        $empenhosCriticos = Empenho::where('ativo', true)
            ->whereRaw('saldo_atual < (valor_total * 0.20)')
            ->with('cliente')
            ->get();

        // Próximas viagens: OS pendentes agrupadas por Rota
        $proximasViagens = Rota::whereHas('clientes.empenhos.ordensServico', function ($query) {
            $query->where('status', 'pendente');
        })
        ->with(['clientes' => function ($query) {
            $query->whereHas('empenhos.ordensServico', function ($q) {
                $q->where('status', 'pendente');
            });
        }, 'clientes.empenhos.ordensServico' => function ($query) {
            $query->where('status', 'pendente');
        }])
        ->get();

        // Total de OS no mês
        $totalOsMes = OrdemServico::whereBetween('created_at', [$inicioMes, $fimMes])->count();

        // Guia de configuração
        $guia = [
            ['nome' => 'Cadastrar Materiais',       'icone' => 'bi-box-seam',          'cor' => '#8b5cf6', 'rota' => 'materiais.index',       'total' => Material::count()],
            ['nome' => 'Criar Tipos de Serviço',     'icone' => 'bi-layers',            'cor' => '#6366f1', 'rota' => 'tipo-servicos.index',   'total' => TipoServico::count()],
            ['nome' => 'Criar Equipes',              'icone' => 'bi-people',            'cor' => '#3b82f6', 'rota' => 'equipes.index',         'total' => Equipe::count()],
            ['nome' => 'Criar Regiões',              'icone' => 'bi-signpost-split',    'cor' => '#0ea5e9', 'rota' => 'rotas.index',           'total' => Rota::count()],
            ['nome' => 'Cadastrar Clientes',         'icone' => 'bi-building',          'cor' => '#14b8a6', 'rota' => 'clientes.index',        'total' => Cliente::count()],
            ['nome' => 'Criar Empenhos',             'icone' => 'bi-wallet2',           'cor' => '#10b981', 'rota' => 'empenhos.index',        'total' => Empenho::count()],
            ['nome' => 'Criar Ordens de Serviço',    'icone' => 'bi-clipboard-check',   'cor' => '#f59e0b', 'rota' => 'os.index',              'total' => OrdemServico::count()],
            ['nome' => 'Planejar Viagens',           'icone' => 'bi-truck',             'cor' => '#ef4444', 'rota' => 'viagens.index',         'total' => Viagem::count()],
        ];
        $guiaConcluidos = collect($guia)->filter(fn($p) => $p['total'] > 0)->count();
        $guiaTotal = count($guia);

        return view('dashboard', compact(
            'totalFaturadoMes',
            'totalPendentes',
            'empenhosCriticos',
            'proximasViagens',
            'totalOsMes',
            'guia',
            'guiaConcluidos',
            'guiaTotal'
        ));
    }
}
