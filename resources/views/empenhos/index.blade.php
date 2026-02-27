@extends('layouts.app')

@section('title', 'Empenhos')

@section('content')
<style>
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.25rem;
    }
    .page-header h2 {
        font-size: 1.25rem;
        font-weight: 800;
        letter-spacing: -0.4px;
        color: var(--text-primary);
        margin: 0;
    }
    .page-header p {
        font-size: 0.75rem;
        color: var(--text-tertiary);
        margin: 0;
    }
    .search-box {
        position: relative;
        width: 260px;
    }
    .search-box input {
        padding-left: 2.2rem;
        height: 36px;
    }
    .search-box i {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-tertiary);
        font-size: 0.85rem;
    }
    .emp-table th { white-space: nowrap; }
    .emp-client-name {
        font-weight: 600;
        font-size: 0.8rem;
        color: var(--text-primary);
    }
    .emp-client-city {
        font-size: 0.68rem;
        color: var(--text-tertiary);
    }
    .emp-code {
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--text-secondary);
        background: var(--bg);
        padding: 2px 8px;
        border-radius: 6px;
        border: 1px solid var(--border);
        font-family: 'Plus Jakarta Sans', monospace;
    }
    .emp-valor {
        font-weight: 700;
        font-size: 0.82rem;
        color: var(--text-primary);
    }
    .emp-date {
        font-size: 0.75rem;
        color: var(--text-tertiary);
    }
    .emp-date.expired {
        color: #dc2626;
        font-weight: 600;
    }
    .progress-thin {
        width: 50px;
        height: 5px;
        background: #f1f5f9;
        border-radius: 10px;
        overflow: hidden;
    }
    .progress-thin .bar {
        height: 100%;
        border-radius: 10px;
        transition: width 0.5s ease;
    }
    .health-pct {
        font-size: 0.7rem;
        font-weight: 700;
    }
    .health-pct.danger { color: #ef4444; }
    .health-pct.warning { color: #f59e0b; }
    .health-pct.success { color: #10b981; }
    .action-btn {
        width: 30px; height: 30px;
        border-radius: 8px;
        border: 1px solid var(--border);
        background: var(--surface);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--text-secondary);
        transition: var(--transition);
        font-size: 0.8rem;
        cursor: pointer;
        text-decoration: none;
    }
    .action-btn:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-subtle); }
    .action-btn.danger:hover { border-color: #ef4444; color: #ef4444; background: rgba(239,68,68,0.08); }
    .empty-table {
        padding: 3rem 1.5rem;
        text-align: center;
    }
    .empty-table .empty-icon {
        width: 56px; height: 56px;
        border-radius: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        background: var(--bg);
        color: var(--text-tertiary);
        margin-bottom: 1rem;
    }
    .emp-count {
        font-size: 0.72rem;
        color: var(--text-tertiary);
        font-weight: 500;
    }
</style>

{{-- Header --}}
<div class="page-header">
    <div>
        <h2>Gerenciar Empenhos</h2>
        <p>Alocações orçamentárias vinculadas aos clientes.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" class="form-control" placeholder="Buscar empenho..." data-search-table="tblEmpenhos">
        </div>
        <a href="{{ route('empenhos.create') }}" class="btn btn-primary btn-sm px-3">
            <i class="bi bi-plus-lg me-1"></i> Novo Empenho
        </a>
    </div>
</div>

{{-- Table Card --}}
<div class="card">
    <div class="card-body p-0">
        <div class="d-flex align-items-center justify-content-between px-4 py-2" style="border-bottom:1px solid var(--border);">
            <span class="emp-count"><i class="bi bi-receipt me-1"></i> <strong id="tblEmpenhos-count">{{ $empenhos->total() }}</strong> empenho(s)</span>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0 emp-table" id="tblEmpenhos">
                <thead>
                    <tr>
                        <th class="ps-4" style="width:50px">#</th>
                        <th>Cliente</th>
                        <th>N. Empenho</th>
                        <th>Valor Total</th>
                        <th>Saldo Atual</th>
                        <th class="text-center" style="width:110px">Saúde</th>
                        <th>Validade</th>
                        <th class="text-center" style="width:80px">Status</th>
                        <th class="text-center" style="width:50px">OS</th>
                        <th class="text-end pe-4" style="width:90px">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($empenhos as $empenho)
                        @php
                            $percentual = $empenho->valor_total > 0
                                ? round(($empenho->saldo_atual / $empenho->valor_total) * 100, 1)
                                : 0;
                            $corBarra = $percentual < 20 ? 'danger' : ($percentual < 50 ? 'warning' : 'success');
                            $vencido = \Carbon\Carbon::parse($empenho->data_validade)->isPast();
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <span style="font-size:0.72rem;color:var(--text-tertiary);font-weight:600;">{{ $empenho->id }}</span>
                            </td>
                            <td>
                                <div class="emp-client-name">{{ $empenho->cliente->nome_orgao ?? '—' }}</div>
                                <div class="emp-client-city">{{ $empenho->cliente->cidade ?? '' }}</div>
                            </td>
                            <td><span class="emp-code">{{ $empenho->numero_empenho }}</span></td>
                            <td><span class="emp-valor">R$ {{ number_format($empenho->valor_total, 2, ',', '.') }}</span></td>
                            <td><span class="emp-valor">R$ {{ number_format($empenho->saldo_atual, 2, ',', '.') }}</span></td>
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <div class="progress-thin">
                                        <div class="bar" style="width:{{ $percentual }}%;
                                            @if($corBarra === 'danger') background:linear-gradient(90deg,#ef4444,#f87171);
                                            @elseif($corBarra === 'warning') background:linear-gradient(90deg,#f59e0b,#fbbf24);
                                            @else background:linear-gradient(90deg,#10b981,#34d399);
                                            @endif
                                        "></div>
                                    </div>
                                    <span class="health-pct {{ $corBarra }}">{{ $percentual }}%</span>
                                </div>
                            </td>
                            <td>
                                @if($vencido)
                                    <span class="emp-date expired">
                                        <i class="bi bi-exclamation-triangle me-1"></i>{{ \Carbon\Carbon::parse($empenho->data_validade)->format('d/m/Y') }}
                                    </span>
                                @else
                                    <span class="emp-date">{{ \Carbon\Carbon::parse($empenho->data_validade)->format('d/m/Y') }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($empenho->ativo)
                                    <span class="badge badge-soft-success">Ativo</span>
                                @else
                                    <span class="badge badge-soft-secondary">Inativo</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge badge-soft-secondary" style="min-width:28px;">{{ $empenho->ordens_servico_count }}</span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex align-items-center justify-content-end gap-1">
                                    <a href="{{ route('empenhos.edit', $empenho) }}" class="action-btn" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('empenhos.destroy', $empenho) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn danger" title="Excluir"
                                                data-confirm="O empenho {{ $empenho->numero_empenho }} será removido permanentemente."
                                                data-confirm-title="Excluir empenho?">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10">
                                <div class="empty-table">
                                    <div class="empty-icon">
                                        <i class="bi bi-receipt-cutoff"></i>
                                    </div>
                                    <h6 style="font-weight:700;font-size:0.85rem;color:var(--text-primary);margin-bottom:4px;">Nenhum empenho cadastrado</h6>
                                    <p style="font-size:0.75rem;color:var(--text-tertiary);margin-bottom:1rem;">Comece cadastrando o primeiro empenho.</p>
                                    <a href="{{ route('empenhos.create') }}" class="btn btn-primary btn-sm px-3">
                                        <i class="bi bi-plus-lg me-1"></i> Cadastrar primeiro empenho
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($empenhos->hasPages())
        <div style="padding: 0.75rem 1.25rem; border-top: 1px solid var(--border);">
            {{ $empenhos->links() }}
        </div>
    @endif
</div>
@endsection
