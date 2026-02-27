@extends('layouts.app')

@section('title', 'Rotas')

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
    .page-header-sub {
        font-size: 0.75rem;
        color: var(--text-tertiary);
        margin-top: 2px;
    }

    /* ── Rota Card ── */
    .rota-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        display: flex;
        flex-direction: column;
        height: 100%;
        transition: var(--transition);
    }
    .rota-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }
    .rota-card-body {
        padding: 1.25rem;
        flex: 1;
    }
    .rota-card-footer {
        padding: 0.75rem 1.25rem;
        border-top: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .rota-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: var(--accent-subtle);
        color: var(--accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .rota-name {
        font-weight: 700;
        font-size: 0.88rem;
        color: var(--text-primary);
        margin: 0;
    }
    .rota-desc {
        font-size: 0.72rem;
        color: var(--text-tertiary);
        margin: 0;
    }

    .city-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: 6px;
        padding: 0.2em 0.55em;
        font-size: 0.68rem;
        font-weight: 500;
        color: var(--text-secondary);
        white-space: nowrap;
    }
    .city-chip i {
        font-size: 0.6rem;
        color: var(--accent);
    }

    .rota-footer-count {
        font-size: 0.72rem;
        color: var(--text-tertiary);
        font-weight: 500;
    }
    .rota-footer-count i {
        font-size: 0.78rem;
    }

    /* ── Dropdown ── */
    .rota-dropdown .btn {
        width: 32px;
        height: 32px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: var(--radius-sm);
        border: 1px solid transparent;
        background: transparent;
        color: var(--text-tertiary);
        transition: var(--transition);
    }
    .rota-dropdown .btn:hover {
        background: var(--bg);
        border-color: var(--border);
        color: var(--text-primary);
    }
    .rota-dropdown .dropdown-menu {
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
        padding: 0.35rem;
        min-width: 160px;
    }
    .rota-dropdown .dropdown-item {
        font-size: 0.78rem;
        font-weight: 500;
        border-radius: 6px;
        padding: 0.45rem 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .rota-dropdown .dropdown-item:hover {
        background: var(--bg);
    }
    .rota-dropdown .dropdown-item i {
        font-size: 0.85rem;
        width: 16px;
        text-align: center;
    }
    .rota-dropdown .dropdown-divider {
        margin: 0.25rem 0;
        border-color: var(--border);
    }

    /* ── Empty State ── */
    .empty-state {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 3.5rem 2rem;
        text-align: center;
    }
    .empty-state-icon {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        background: var(--accent-subtle);
        color: var(--accent);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        margin-bottom: 1rem;
        opacity: 0.7;
    }
    .empty-state p {
        font-size: 0.82rem;
        color: var(--text-tertiary);
        margin-bottom: 1rem;
    }
</style>

<div class="page-header">
    <div>
        <h2>Gerenciar Rotas</h2>
        <div class="page-header-sub">Regiões de atendimento agrupando clientes por proximidade.</div>
    </div>
    <a href="{{ route('rotas.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Nova Rota
    </a>
</div>

<div class="row g-3">
    @forelse($rotas as $rota)
        <div class="col-md-6 col-xl-4">
            <div class="rota-card">
                <div class="rota-card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rota-icon">
                                <i class="bi bi-signpost-split-fill"></i>
                            </div>
                            <div>
                                <h6 class="rota-name">{{ $rota->nome }}</h6>
                                @if($rota->descricao)
                                    <p class="rota-desc">{{ $rota->descricao }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="dropdown rota-dropdown">
                            <button class="btn" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('rotas.edit', $rota) }}">
                                        <i class="bi bi-pencil" style="color:var(--accent)"></i> Editar
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('rotas.destroy', $rota) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger"
                                                data-confirm="A rota {{ $rota->nome }} será excluída. Os clientes vinculados ficarão sem rota."
                                                data-confirm-title="Excluir rota?">
                                            <i class="bi bi-trash3"></i> Excluir
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- Lista de cidades/clientes --}}
                    @if($rota->clientes->isEmpty())
                        <div class="text-center py-2" style="color:var(--text-tertiary); font-size:0.75rem;">
                            <i class="bi bi-info-circle me-1"></i> Nenhum cliente vinculado.
                        </div>
                    @else
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($rota->clientes->sortBy('cidade') as $cliente)
                                <span class="city-chip">
                                    <i class="bi bi-geo-alt-fill"></i>{{ $cliente->cidade }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="rota-card-footer">
                    <span class="rota-footer-count">
                        <i class="bi bi-building me-1"></i>{{ $rota->clientes_count }} cliente(s)
                    </span>
                    <a href="{{ route('rotas.edit', $rota) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil me-1"></i> Gerenciar
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="bi bi-signpost-split-fill"></i>
                </div>
                <p>Nenhuma rota cadastrada ainda.</p>
                <a href="{{ route('rotas.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Cadastrar primeira rota
                </a>
            </div>
        </div>
    @endforelse
</div>

@if($rotas->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $rotas->links() }}
    </div>
@endif
@endsection
