@extends('layouts.app')

@section('title', 'Equipes')

@section('content')
<style>
    .equipe-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        display: flex;
        flex-direction: column;
        height: 100%;
        transition: var(--transition);
    }
    .equipe-card:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--accent-light);
    }
    .equipe-card-body { padding: 1.25rem; flex: 1; }
    .equipe-card-footer {
        padding: 0.85rem 1.25rem;
        border-top: 1px solid var(--border);
        display: flex;
        gap: 0.5rem;
    }
    .equipe-name {
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--text-primary);
        letter-spacing: -0.2px;
    }
    .member-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: 50px;
        padding: 0.15rem 0.6rem 0.15rem 0.4rem;
        font-size: 0.7rem;
        font-weight: 600;
        color: var(--text-secondary);
    }
    .member-chip i { font-size: 0.65rem; }
    .member-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.7rem;
    }
    .member-avatar.regular {
        background: var(--accent-subtle);
        color: var(--accent);
    }
    .member-avatar.leader {
        background: rgba(245,158,11,0.1);
        color: #f59e0b;
    }
    .member-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.3rem 0;
    }
    .member-name {
        font-size: 0.78rem;
        font-weight: 500;
        color: var(--text-primary);
    }
    .empty-state {
        text-align: center;
        padding: 3.5rem 1rem;
    }
    .empty-state-icon {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        background: var(--bg);
        border: 1px solid var(--border);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }
    .empty-state-icon i {
        font-size: 1.6rem;
        color: var(--text-tertiary);
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-1" style="letter-spacing:-0.3px">Equipes de Trabalho</h5>
        <p class="mb-0 small" style="color:var(--text-secondary)">Gerencie as equipes técnicas e seus membros.</p>
    </div>
    <a href="{{ route('equipes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Nova Equipe
    </a>
</div>

<div class="row g-4">
    @forelse($equipes as $equipe)
        <div class="col-md-6 col-xl-4">
            <div class="equipe-card">
                <div class="equipe-card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="equipe-name mb-1">
                                <i class="bi bi-people-fill me-1" style="color:var(--accent)"></i>
                                {{ $equipe->nome }}
                            </div>
                            <span class="badge {{ $equipe->ativa ? 'badge-soft-success' : 'badge-soft-secondary' }}">
                                {{ $equipe->ativa ? 'Ativa' : 'Inativa' }}
                            </span>
                        </div>
                        <div class="member-chip">
                            <i class="bi bi-person-fill"></i>
                            {{ $equipe->membros_count }} {{ $equipe->membros_count === 1 ? 'membro' : 'membros' }}
                        </div>
                    </div>

                    @if($equipe->membros->count() > 0)
                        <div class="mb-1">
                            @foreach($equipe->membros->take(5) as $membro)
                                <div class="member-row">
                                    <div class="member-avatar {{ $membro->cargo === 'lider' ? 'leader' : 'regular' }}">
                                        <i class="bi {{ $membro->cargo === 'lider' ? 'bi-star-fill' : 'bi-person-fill' }}"></i>
                                    </div>
                                    <span class="member-name">
                                        {{ $membro->nome }}
                                    </span>
                                    @if($membro->cargo === 'lider')
                                        <span class="badge badge-soft-warning ms-auto">Líder</span>
                                    @endif
                                </div>
                            @endforeach
                            @if($equipe->membros->count() > 5)
                                <div class="ps-1 mt-1">
                                    <small style="color:var(--text-tertiary);font-size:0.72rem">+{{ $equipe->membros->count() - 5 }} mais...</small>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="equipe-card-footer">
                    <a href="{{ route('equipes.edit', $equipe) }}" class="btn btn-sm btn-light flex-fill">
                        <i class="bi bi-pencil me-1"></i> Editar
                    </a>
                    <form action="{{ route('equipes.destroy', $equipe) }}" method="POST" class="flex-fill">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-light w-100" style="color:#ef4444"
                                data-confirm="Excluir equipe {{ $equipe->nome }}?"
                                data-confirm-title="Excluir equipe?">
                            <i class="bi bi-trash me-1"></i> Excluir
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <p style="color:var(--text-secondary);font-size:0.85rem;margin-bottom:0.75rem">Nenhuma equipe cadastrada.</p>
                        <a href="{{ route('equipes.create') }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-plus-lg me-1"></i> Criar primeira equipe
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endforelse
</div>

@if($equipes->hasPages())
    <div class="mt-4">{{ $equipes->links() }}</div>
@endif
@endsection
