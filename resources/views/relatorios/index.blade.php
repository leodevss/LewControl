@extends('layouts.app')

@section('title', 'Relatórios')

@section('content')
<style>
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }
    .page-header h2 {
        font-size: 1.25rem;
        font-weight: 800;
        letter-spacing: -0.4px;
        color: var(--text-primary);
        margin: 0;
    }

    .resumo-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .resumo-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 1.15rem;
        transition: var(--transition);
    }
    .resumo-card:hover { box-shadow: var(--shadow); }
    .resumo-icon {
        width: 38px; height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        margin-bottom: 0.65rem;
    }
    .resumo-label {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-tertiary);
        margin-bottom: 4px;
    }
    .resumo-value {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--text-primary);
        line-height: 1.1;
    }
    .resumo-value.money { color: #10b981; }
    .resumo-sub {
        font-size: 0.68rem;
        color: var(--text-tertiary);
        margin-top: 4px;
    }

    .chart-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
    }
    .chart-header {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .chart-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .chart-title .icon {
        width: 28px; height: 28px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
    }
    .chart-body {
        padding: 1.25rem;
    }

    .table-ranking th {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-tertiary);
        border-bottom: 2px solid var(--border);
        padding: 0.75rem 1rem;
    }
    .table-ranking td {
        font-size: 0.8rem;
        padding: 0.75rem 1rem;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
    }
    .rank-number {
        width: 26px; height: 26px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 700;
    }
    .rank-1 { background: #fef3c7; color: #b45309; }
    .rank-2 { background: #f1f5f9; color: #475569; }
    .rank-3 { background: #fed7aa; color: #c2410c; }
    .rank-other { background: var(--bg); color: var(--text-tertiary); }

    .vencida-row {
        padding: 0.75rem 1rem;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: var(--transition);
    }
    .vencida-row:hover { background: rgba(239,68,68,0.02); }
    .vencida-row:last-child { border-bottom: none; }
    .vencida-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .dias-badge {
        font-size: 0.65rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        background: #fef2f2;
        color: #dc2626;
        white-space: nowrap;
    }

    .pipeline-bar {
        display: flex;
        border-radius: 8px;
        overflow: hidden;
        height: 32px;
        margin-bottom: 0.75rem;
    }
    .pipeline-segment {
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: 700;
        color: #fff;
        transition: all 0.3s;
        min-width: 40px;
    }
    .pipeline-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        font-size: 0.72rem;
        color: var(--text-secondary);
    }
    .pipeline-legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .pipeline-dot {
        width: 10px; height: 10px;
        border-radius: 3px;
    }

    @media (max-width: 992px) {
        .resumo-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 576px) {
        .resumo-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="page-header">
    <div>
        <h2>Relatórios Gerenciais</h2>
        <span style="font-size:0.72rem;color:var(--text-tertiary);font-weight:500;">
            Visão completa do desempenho da empresa
        </span>
    </div>
</div>

{{-- Resumo Geral --}}
<div class="resumo-grid">
    <div class="resumo-card">
        <div class="resumo-icon" style="background:rgba(16,185,129,0.1);color:#10b981;">
            <i class="bi bi-currency-dollar"></i>
        </div>
        <div class="resumo-label">Total Faturado</div>
        <div class="resumo-value money">R$ {{ number_format($resumo['total_faturado'], 2, ',', '.') }}</div>
        <div class="resumo-sub">desde o início</div>
    </div>

    <div class="resumo-card">
        <div class="resumo-icon" style="background:rgba(245,158,11,0.1);color:#f59e0b;">
            <i class="bi bi-hourglass-split"></i>
        </div>
        <div class="resumo-label">A Receber</div>
        <div class="resumo-value" style="color:#f59e0b;">R$ {{ number_format($resumo['total_a_receber'], 2, ',', '.') }}</div>
        <div class="resumo-sub">NFs pendentes de pagamento</div>
    </div>

    <div class="resumo-card">
        <div class="resumo-icon" style="background:rgba(99,102,241,0.1);color:var(--accent);">
            <i class="bi bi-clipboard-data"></i>
        </div>
        <div class="resumo-label">Total de OS</div>
        <div class="resumo-value">{{ $resumo['total_os'] }}</div>
        <div class="resumo-sub">{{ $resumo['os_mes'] }} neste mês</div>
    </div>

    <div class="resumo-card">
        <div class="resumo-icon" style="background:rgba(139,92,246,0.1);color:#8b5cf6;">
            <i class="bi bi-calendar-check"></i>
        </div>
        <div class="resumo-label">Tempo Médio de Pagamento</div>
        <div class="resumo-value">{{ $resumo['tempo_medio_pagamento'] }} <span style="font-size:0.8rem;">dias</span></div>
        <div class="resumo-sub">da emissão ao pagamento</div>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Gráfico Faturamento Mensal --}}
    <div class="col-lg-8">
        <div class="chart-card h-100">
            <div class="chart-header">
                <div class="chart-title">
                    <span class="icon" style="background:rgba(16,185,129,0.1);color:#10b981;">
                        <i class="bi bi-bar-chart-fill"></i>
                    </span>
                    Faturamento Mensal
                </div>
            </div>
            <div class="chart-body">
                <canvas id="chartFaturamento" height="280"></canvas>
            </div>
        </div>
    </div>

    {{-- Gráfico OS por Status --}}
    <div class="col-lg-4">
        <div class="chart-card h-100">
            <div class="chart-header">
                <div class="chart-title">
                    <span class="icon" style="background:rgba(99,102,241,0.1);color:var(--accent);">
                        <i class="bi bi-pie-chart-fill"></i>
                    </span>
                    OS por Status
                </div>
            </div>
            <div class="chart-body d-flex align-items-center justify-content-center">
                <canvas id="chartStatus" height="240"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Pipeline de Faturamento --}}
    <div class="col-lg-12">
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <span class="icon" style="background:rgba(245,158,11,0.1);color:#f59e0b;">
                        <i class="bi bi-funnel-fill"></i>
                    </span>
                    Pipeline de Faturamento
                </div>
                <span style="font-size:0.72rem;color:var(--text-tertiary);">
                    {{ $pipeline['a_faturar'] + $pipeline['nf_emitida'] + $pipeline['nf_enviada'] + $pipeline['em_cobranca'] + $pipeline['pago'] }} OS no total
                </span>
            </div>
            <div class="chart-body">
                @php
                    $totalPipeline = array_sum($pipeline) ?: 1;
                @endphp
                <div class="pipeline-bar">
                    <div class="pipeline-segment" style="width:{{ ($pipeline['a_faturar']/$totalPipeline)*100 }}%;background:#f59e0b;">
                        {{ $pipeline['a_faturar'] }}
                    </div>
                    <div class="pipeline-segment" style="width:{{ ($pipeline['nf_emitida']/$totalPipeline)*100 }}%;background:#3b82f6;">
                        {{ $pipeline['nf_emitida'] }}
                    </div>
                    <div class="pipeline-segment" style="width:{{ ($pipeline['nf_enviada']/$totalPipeline)*100 }}%;background:#8b5cf6;">
                        {{ $pipeline['nf_enviada'] }}
                    </div>
                    <div class="pipeline-segment" style="width:{{ ($pipeline['em_cobranca']/$totalPipeline)*100 }}%;background:#ef4444;">
                        {{ $pipeline['em_cobranca'] }}
                    </div>
                    <div class="pipeline-segment" style="width:{{ ($pipeline['pago']/$totalPipeline)*100 }}%;background:#10b981;">
                        {{ $pipeline['pago'] }}
                    </div>
                </div>
                <div class="pipeline-legend">
                    <div class="pipeline-legend-item"><div class="pipeline-dot" style="background:#f59e0b;"></div> A Faturar ({{ $pipeline['a_faturar'] }})</div>
                    <div class="pipeline-legend-item"><div class="pipeline-dot" style="background:#3b82f6;"></div> NF Emitida ({{ $pipeline['nf_emitida'] }})</div>
                    <div class="pipeline-legend-item"><div class="pipeline-dot" style="background:#8b5cf6;"></div> NF Enviada ({{ $pipeline['nf_enviada'] }})</div>
                    <div class="pipeline-legend-item"><div class="pipeline-dot" style="background:#ef4444;"></div> Em Cobrança ({{ $pipeline['em_cobranca'] }})</div>
                    <div class="pipeline-legend-item"><div class="pipeline-dot" style="background:#10b981;"></div> Pago ({{ $pipeline['pago'] }})</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Top Clientes --}}
    <div class="col-lg-7">
        <div class="chart-card h-100">
            <div class="chart-header">
                <div class="chart-title">
                    <span class="icon" style="background:rgba(99,102,241,0.1);color:var(--accent);">
                        <i class="bi bi-trophy-fill"></i>
                    </span>
                    Ranking de Clientes
                </div>
            </div>
            <div style="overflow-x:auto;">
                <table class="table table-ranking mb-0">
                    <thead>
                        <tr>
                            <th style="width:50px;">#</th>
                            <th>Cliente</th>
                            <th class="text-center">OS</th>
                            <th class="text-end">Total Pago</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topClientes as $i => $cliente)
                            <tr>
                                <td>
                                    <span class="rank-number {{ $i < 3 ? 'rank-'.($i+1) : 'rank-other' }}">
                                        {{ $i + 1 }}
                                    </span>
                                </td>
                                <td>
                                    <span style="font-weight:600;">{{ $cliente->nome_orgao }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-soft-secondary">{{ $cliente->total_os }}</span>
                                </td>
                                <td class="text-end">
                                    <span style="font-weight:700;color:#10b981;">
                                        R$ {{ number_format($cliente->total_pago, 2, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center" style="padding:2rem;color:var(--text-tertiary);font-size:0.8rem;">
                                    Nenhum pagamento registrado ainda
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- NFs Vencidas --}}
    <div class="col-lg-5">
        <div class="chart-card h-100">
            <div class="chart-header">
                <div class="chart-title">
                    <span class="icon" style="background:rgba(239,68,68,0.1);color:#ef4444;">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </span>
                    NFs Vencidas
                </div>
                @if($nfsVencidas->count() > 0)
                    <span class="badge" style="background:#fef2f2;color:#dc2626;font-size:0.68rem;">{{ $nfsVencidas->count() }}</span>
                @endif
            </div>
            <div style="max-height:360px;overflow-y:auto;">
                @forelse($nfsVencidas as $os)
                    @php
                        $diasVencida = \Carbon\Carbon::today()->diffInDays($os->data_vencimento_nf);
                    @endphp
                    <div class="vencida-row">
                        <div class="vencida-info">
                            <span class="dias-badge">{{ $diasVencida }}d</span>
                            <div>
                                <div style="font-size:0.8rem;font-weight:600;color:var(--text-primary);">
                                    NF {{ $os->numero_nf }}
                                </div>
                                <div style="font-size:0.7rem;color:var(--text-tertiary);">
                                    {{ $os->empenho->cliente->nome_orgao ?? '—' }}
                                </div>
                            </div>
                        </div>
                        <span style="font-weight:700;font-size:0.82rem;color:#ef4444;">
                            R$ {{ number_format($os->valor, 2, ',', '.') }}
                        </span>
                    </div>
                @empty
                    <div style="padding:2.5rem;text-align:center;">
                        <div style="font-size:2rem;margin-bottom:0.5rem;">
                            <i class="bi bi-check-circle" style="color:#10b981;"></i>
                        </div>
                        <div style="font-size:0.82rem;font-weight:600;color:var(--text-primary);">Tudo em dia!</div>
                        <div style="font-size:0.72rem;color:var(--text-tertiary);">Nenhuma NF vencida no momento.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Faturamento Mensal
    const fatData = @json($faturamentoMensal);
    new Chart(document.getElementById('chartFaturamento'), {
        type: 'bar',
        data: {
            labels: fatData.map(d => d.mes),
            datasets: [
                {
                    label: 'Pago',
                    data: fatData.map(d => d.pago),
                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                    borderRadius: 4,
                    borderSkipped: false,
                },
                {
                    label: 'Emitido',
                    data: fatData.map(d => d.emitido),
                    backgroundColor: 'rgba(99, 102, 241, 0.3)',
                    borderRadius: 4,
                    borderSkipped: false,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { font: { size: 11, weight: '600' }, usePointStyle: true, padding: 16 }
                },
                tooltip: {
                    callbacks: {
                        label: ctx => `${ctx.dataset.label}: R$ ${ctx.parsed.y.toLocaleString('pt-BR', { minimumFractionDigits: 2 })}`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: { size: 11 },
                        callback: v => 'R$ ' + (v >= 1000 ? (v/1000).toFixed(0) + 'k' : v)
                    },
                    grid: { color: 'rgba(0,0,0,0.04)' }
                },
                x: {
                    ticks: { font: { size: 11 } },
                    grid: { display: false }
                }
            }
        }
    });

    // OS por Status
    const statusData = @json($osPorStatus);
    const statusLabels = { pendente: 'Pendente', em_andamento: 'Em Andamento', concluido: 'Concluído', faturado: 'Faturado', cancelado: 'Cancelado' };
    const statusColors = ['#f59e0b', '#3b82f6', '#8b5cf6', '#10b981', '#9ca3af'];

    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusData).map(k => statusLabels[k]),
            datasets: [{
                data: Object.values(statusData),
                backgroundColor: statusColors,
                borderWidth: 0,
                hoverOffset: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { font: { size: 11, weight: '600' }, usePointStyle: true, padding: 12 }
                }
            }
        }
    });
});
</script>
@endsection
