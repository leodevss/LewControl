@extends('layouts.app')

@section('title', 'Ordens de Servico')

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
    .search-box {
        position: relative;
        width: 260px;
    }
    .search-box input { padding-left: 2.2rem; height: 36px; }
    .search-box i {
        position: absolute; left: 0.75rem; top: 50%;
        transform: translateY(-50%); color: var(--text-tertiary); font-size: 0.85rem;
    }
    .os-table th { white-space: nowrap; }
    .os-client-name { font-weight: 600; font-size: 0.8rem; color: var(--text-primary); }
    .os-client-city { font-size: 0.68rem; color: var(--text-tertiary); }
    .os-desc {
        font-size: 0.78rem; color: var(--text-secondary);
        max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .os-valor { font-weight: 700; font-size: 0.82rem; color: var(--text-primary); }
    .os-date { font-size: 0.75rem; color: var(--text-tertiary); }
    .status-dot { width: 7px; height: 7px; border-radius: 50%; display: inline-block; margin-right: 5px; }
    .status-dot.pendente { background: #f59e0b; }
    .status-dot.concluido { background: var(--accent); }
    .status-dot.faturado { background: #10b981; }
    .status-dot.cancelado { background: #9ca3af; }
    .status-label { font-size: 0.72rem; font-weight: 600; }
    .action-btn {
        width: 30px; height: 30px; border-radius: 8px;
        border: 1px solid var(--border); background: var(--surface);
        display: inline-flex; align-items: center; justify-content: center;
        color: var(--text-secondary); transition: var(--transition);
        font-size: 0.8rem; cursor: pointer; text-decoration: none;
    }
    .action-btn:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-subtle); }
    .action-btn.success:hover { border-color: #10b981; color: #10b981; background: rgba(16,185,129,0.08); }
    .empty-table { padding: 3rem 1.5rem; text-align: center; }
    .empty-table .empty-icon {
        width: 56px; height: 56px; border-radius: 16px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 1.4rem; background: var(--bg); color: var(--text-tertiary); margin-bottom: 1rem;
    }
    .os-count { font-size: 0.72rem; color: var(--text-tertiary); font-weight: 500; }

    .filters-bar {
        display: flex; align-items: center; gap: 0.5rem;
        padding: 0.75rem 1.25rem; border-bottom: 1px solid var(--border);
        flex-wrap: wrap; background: var(--bg);
    }
    .filter-pill {
        display: inline-flex; align-items: center; padding: 5px 12px;
        border-radius: 20px; border: 1px solid var(--border); background: var(--surface);
        font-size: 0.7rem; font-weight: 600; color: var(--text-secondary);
        cursor: pointer; transition: var(--transition); text-decoration: none; gap: 4px;
    }
    .filter-pill:hover, .filter-pill.active {
        border-color: var(--accent); color: var(--accent); background: var(--accent-subtle); text-decoration: none;
    }
    .filter-pill.active-warning { border-color: #f59e0b; color: #b45309; background: #fef3c7; }
    .filter-pill.active-success { border-color: #10b981; color: #065f46; background: #d1fae5; }
    .filter-pill.active-danger { border-color: #ef4444; color: #991b1b; background: #fef2f2; }
    .filter-select {
        padding: 5px 10px; border-radius: 20px; border: 1px solid var(--border);
        background: var(--surface); font-size: 0.7rem; font-weight: 600;
        color: var(--text-secondary); cursor: pointer; outline: none;
    }
    .filter-select:focus { border-color: var(--accent); }
    .filter-clear { font-size: 0.68rem; color: var(--text-tertiary); text-decoration: none; font-weight: 500; }
    .filter-clear:hover { color: #ef4444; }
</style>

<div class="page-header">
    <div>
        <h2>Ordens de Servico</h2>
        <span class="os-count" id="tblOS-count">{{ $ordens->total() }} registro(s)</span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <div class="search-box d-none d-md-block">
            <i class="bi bi-search"></i>
            <input type="text" class="form-control" placeholder="Buscar OS..." data-search-table="tblOS">
        </div>
        <div class="btn-group">
            <button type="button" class="btn btn-outline-danger btn-sm px-3 dropdown-toggle" data-bs-toggle="dropdown">
                <i class="bi bi-file-pdf me-1"></i> AUVO
            </button>
            <ul class="dropdown-menu">
                <li><h6 class="dropdown-header" style="font-size:0.7rem;">Periodo</h6></li>
                <li><a class="dropdown-item" href="{{ route('os.export_auvo', ['periodo' => 'hoje']) }}" style="font-size:0.8rem;"><i class="bi bi-calendar-day me-2"></i> Hoje</a></li>
                <li><a class="dropdown-item" href="{{ route('os.export_auvo', ['periodo' => 'semana']) }}" style="font-size:0.8rem;"><i class="bi bi-calendar-week me-2"></i> Semana</a></li>
                <li><a class="dropdown-item" href="{{ route('os.export_auvo', ['periodo' => 'mes']) }}" style="font-size:0.8rem;"><i class="bi bi-calendar-range me-2"></i> Mes</a></li>
                <li><hr class="dropdown-divider" style="margin:0.3rem 0;"></li>
                <li><a class="dropdown-item" href="{{ route('os.export_auvo') }}" style="font-size:0.8rem;"><i class="bi bi-list-ul me-2"></i> Todas Pendentes</a></li>
            </ul>
        </div>
        <a href="{{ route('os.create') }}" class="btn btn-primary btn-sm px-3">
            <i class="bi bi-plus-lg me-1"></i> Nova OS
        </a>
    </div>
</div>

<div class="card">
    {{-- Filtros --}}
    <div class="filters-bar">
        <span style="font-size:0.68rem;font-weight:700;color:var(--text-tertiary);text-transform:uppercase;letter-spacing:0.5px;">Filtros:</span>

        <a href="{{ route('os.index', request()->except('status', 'page')) }}"
           class="filter-pill {{ !request('status') ? 'active' : '' }}">Todos</a>
        <a href="{{ route('os.index', array_merge(request()->except('page'), ['status' => 'pendente'])) }}"
           class="filter-pill {{ request('status') == 'pendente' ? 'active-warning' : '' }}">
            <span class="status-dot pendente" style="margin:0;"></span> Pendente
        </a>
        <a href="{{ route('os.index', array_merge(request()->except('page'), ['status' => 'concluido'])) }}"
           class="filter-pill {{ request('status') == 'concluido' ? 'active' : '' }}">
            <span class="status-dot concluido" style="margin:0;"></span> Concluido
        </a>
        <a href="{{ route('os.index', array_merge(request()->except('page'), ['status' => 'faturado'])) }}"
           class="filter-pill {{ request('status') == 'faturado' ? 'active-success' : '' }}">
            <span class="status-dot faturado" style="margin:0;"></span> Faturado
        </a>
        <a href="{{ route('os.index', array_merge(request()->except('page'), ['status' => 'cancelado'])) }}"
           class="filter-pill {{ request('status') == 'cancelado' ? 'active-danger' : '' }}">
            <span class="status-dot cancelado" style="margin:0;"></span> Cancelado
        </a>

        <span style="color:var(--border);">|</span>

        <select class="filter-select" onchange="applyFilter('periodo', this.value)">
            <option value="">Periodo</option>
            <option value="hoje" {{ request('periodo') == 'hoje' ? 'selected' : '' }}>Hoje</option>
            <option value="semana" {{ request('periodo') == 'semana' ? 'selected' : '' }}>Semana</option>
            <option value="mes" {{ request('periodo') == 'mes' ? 'selected' : '' }}>Mes</option>
        </select>

        <select class="filter-select" onchange="applyFilter('cliente', this.value)">
            <option value="">Cliente</option>
            @foreach($clientes as $c)
                <option value="{{ $c->id }}" {{ request('cliente') == $c->id ? 'selected' : '' }}>{{ Str::limit($c->nome_orgao, 30) }}</option>
            @endforeach
        </select>

        @if(request()->hasAny(['status', 'periodo', 'cliente']))
            <a href="{{ route('os.index') }}" class="filter-clear"><i class="bi bi-x-circle me-1"></i>Limpar</a>
        @endif
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0 os-table" id="tblOS">
                <thead>
                    <tr>
                        <th class="ps-4" style="width:50px">#</th>
                        <th>Cliente</th>
                        <th>Empenho</th>
                        <th>Descricao</th>
                        <th>Valor</th>
                        <th>Execucao</th>
                        <th>Prioridade</th>
                        <th>Status</th>
                        <th class="text-end pe-4" style="width:140px">Acoes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ordens as $os)
                        <tr>
                            <td class="ps-4">
                                <span style="font-size:0.72rem;color:var(--text-tertiary);font-weight:600;">{{ $os->id }}</span>
                            </td>
                            <td>
                                <div class="os-client-name">{{ $os->empenho->cliente->nome_orgao ?? '---' }}</div>
                                <div class="os-client-city">{{ $os->empenho->cliente->cidade ?? '' }}</div>
                            </td>
                            <td>
                                <span style="font-size:0.72rem;font-weight:600;color:var(--text-secondary);background:var(--bg);padding:2px 8px;border-radius:6px;border:1px solid var(--border);">
                                    {{ $os->empenho->numero_empenho ?? '---' }}
                                </span>
                            </td>
                            <td>
                                <div class="os-desc" title="{{ $os->descricao_servico }}">{{ $os->descricao_servico }}</div>
                                @if($os->tipoServico)
                                    <span style="display:inline-flex;align-items:center;gap:3px;padding:0.15em 0.5em;border-radius:4px;font-size:0.62rem;font-weight:600;background:var(--accent-subtle);color:var(--accent);margin-top:2px;">
                                        <i class="bi bi-layers" style="font-size:0.55rem;"></i> {{ $os->tipoServico->nome }}
                                    </span>
                                @endif
                            </td>
                            <td><span class="os-valor">R$ {{ number_format($os->valor, 2, ',', '.') }}</span></td>
                            <td><span class="os-date">{{ \Carbon\Carbon::parse($os->data_execucao)->format('d/m/Y') }}</span></td>
                            <td>
                                @if($os->prioridade == 'alta')
                                    <span class="badge badge-soft-danger">Alta</span>
                                @elseif($os->prioridade == 'normal')
                                    <span class="badge badge-soft-warning">Normal</span>
                                @else
                                    <span class="badge badge-soft-secondary">Baixa</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    <span class="status-dot {{ $os->status }}"></span>
                                    <span class="status-label">
                                        @switch($os->status)
                                            @case('pendente') Pendente @break
                                            @case('concluido') Concluido @break
                                            @case('faturado') Faturado @break
                                            @case('cancelado') Cancelado @break
                                            @default {{ ucfirst($os->status) }}
                                        @endswitch
                                    </span>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex align-items-center justify-content-end gap-1">
                                    <a href="{{ route('os.edit', $os) }}" class="action-btn" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    @if($os->status === 'pendente')
                                        <form action="{{ route('os.status', $os) }}" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="concluido">
                                            <button type="submit" class="action-btn success" title="Concluir"
                                                    data-confirm="Marcar OS #{{ $os->id }} como concluida?"
                                                    data-confirm-title="Concluir OS?"
                                                    data-confirm-btn="Sim, Concluir"
                                                    data-confirm-btn-class="btn-success">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>
                                    @elseif($os->status === 'concluido')
                                        <a href="{{ route('faturamento.index') }}" class="action-btn" title="Faturar" style="border-color:#10b981;color:#10b981;">
                                            <i class="bi bi-cash-coin"></i>
                                        </a>
                                    @elseif($os->status === 'faturado')
                                        <span class="action-btn" style="border-color:#10b981;color:#10b981;cursor:default;" title="Faturado">
                                            <i class="bi bi-check2-all"></i>
                                        </span>
                                    @endif

                                    @if($os->link_relatorio_auvo)
                                        <a href="{{ $os->link_relatorio_auvo }}" target="_blank" class="action-btn" title="Relatorio Auvo">
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty-table">
                                    <div class="empty-icon"><i class="bi bi-clipboard-x"></i></div>
                                    <h6 style="font-weight:700;font-size:0.85rem;color:var(--text-primary);margin-bottom:4px;">
                                        {{ request()->hasAny(['status', 'periodo', 'cliente']) ? 'Nenhuma OS com esses filtros' : 'Nenhuma OS cadastrada' }}
                                    </h6>
                                    <p style="font-size:0.75rem;color:var(--text-tertiary);margin-bottom:1rem;">
                                        {{ request()->hasAny(['status', 'periodo', 'cliente']) ? 'Tente ajustar os filtros.' : 'Comece criando a primeira OS.' }}
                                    </p>
                                    @if(request()->hasAny(['status', 'periodo', 'cliente']))
                                        <a href="{{ route('os.index') }}" class="btn btn-light btn-sm px-3"><i class="bi bi-x-circle me-1"></i> Limpar filtros</a>
                                    @else
                                        <a href="{{ route('os.create') }}" class="btn btn-primary btn-sm px-3"><i class="bi bi-plus-lg me-1"></i> Criar primeira OS</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($ordens->hasPages())
        <div style="padding: 0.75rem 1.25rem; border-top: 1px solid var(--border);">
            {{ $ordens->links() }}
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
function applyFilter(key, value) {
    const url = new URL(window.location);
    if (value) {
        url.searchParams.set(key, value);
    } else {
        url.searchParams.delete(key);
    }
    url.searchParams.set('page', '1');
    window.location = url.toString();
}
</script>
@endpush
