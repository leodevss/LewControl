@extends('layouts.app')

@section('title', 'Editar Equipe')

@section('content')
<style>
    .form-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
    }
    .form-card-header {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }
    .form-card-header .hicon {
        width: 32px; height: 32px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        flex-shrink: 0;
    }
    .form-card-header h5 {
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }
    .form-card-body { padding: 1.5rem; }

    .membro-row {
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 1rem;
        margin-bottom: 0.5rem;
        transition: var(--transition);
    }
    .membro-row:hover {
        border-color: var(--accent-light);
    }

    .section-divider {
        height: 1px;
        background: var(--border);
        margin: 1.5rem 0;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.85rem;
    }
    .section-title {
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }
    .section-title i { color: var(--accent); }

    .btn-remove-membro {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
        background: var(--surface);
        color: var(--text-tertiary);
        transition: var(--transition);
        cursor: pointer;
        flex-shrink: 0;
    }
    .btn-remove-membro:hover {
        border-color: #fca5a5;
        background: #fef2f2;
        color: #ef4444;
    }
    .btn-remove-membro i { font-size: 0.75rem; }
</style>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="form-card">
            <div class="form-card-header">
                <div class="hicon" style="background:var(--accent-subtle);color:var(--accent);">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <h5>Editar: {{ $equipe->nome }}</h5>
            </div>
            <div class="form-card-body">
                <form action="{{ route('equipes.update', $equipe) }}" method="POST" id="formEquipe">
                    @csrf @method('PUT')

                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <label class="form-label">Nome da Equipe</label>
                            <input type="text" class="form-control @error('nome') is-invalid @enderror"
                                   name="nome" value="{{ old('nome', $equipe->nome) }}" required>
                            @error('nome')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="ativa">
                                <option value="1" {{ $equipe->ativa ? 'selected' : '' }}>Ativa</option>
                                <option value="0" {{ !$equipe->ativa ? 'selected' : '' }}>Inativa</option>
                            </select>
                        </div>
                    </div>

                    <div class="section-divider"></div>

                    <div class="section-header">
                        <div class="section-title">
                            <i class="bi bi-person-plus"></i> Membros
                        </div>
                        <button type="button" class="btn btn-sm btn-light" style="border:1px solid var(--border)" id="btnAddMembro">
                            <i class="bi bi-plus-lg me-1"></i> Adicionar Membro
                        </button>
                    </div>

                    <div id="membrosContainer">
                        @foreach($equipe->membros as $i => $membro)
                        <div class="membro-row">
                            <input type="hidden" name="membros[{{ $i }}][id]" value="{{ $membro->id }}">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-5">
                                    <label class="form-label">Nome</label>
                                    <input type="text" class="form-control" name="membros[{{ $i }}][nome]"
                                           value="{{ $membro->nome }}" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Telefone</label>
                                    <input type="text" class="form-control" name="membros[{{ $i }}][telefone]"
                                           value="{{ $membro->telefone }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Cargo</label>
                                    <select class="form-select" name="membros[{{ $i }}][cargo]">
                                        <option value="tecnico" {{ $membro->cargo === 'tecnico' ? 'selected' : '' }}>Técnico</option>
                                        <option value="lider" {{ $membro->cargo === 'lider' ? 'selected' : '' }}>Líder</option>
                                    </select>
                                </div>
                                <div class="col-md-1 text-end">
                                    <button type="button" class="btn-remove-membro" title="Remover">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="section-divider"></div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('equipes.index') }}" class="btn btn-light px-4" style="border:1px solid var(--border)">Cancelar</a>
                        <button type="submit" class="btn btn-primary px-5 fw-bold">
                            <i class="bi bi-check-lg me-1"></i> Salvar Alterações
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let idx = {{ $equipe->membros->count() }};
    const container = document.getElementById('membrosContainer');
    const btnAdd = document.getElementById('btnAddMembro');

    btnAdd.addEventListener('click', function() {
        const html = `
        <div class="membro-row">
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label">Nome</label>
                    <input type="text" class="form-control" name="membros[${idx}][nome]" placeholder="Nome completo" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Telefone</label>
                    <input type="text" class="form-control" name="membros[${idx}][telefone]" placeholder="(00) 00000-0000">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Cargo</label>
                    <select class="form-select" name="membros[${idx}][cargo]">
                        <option value="tecnico">Técnico</option>
                        <option value="lider">Líder</option>
                    </select>
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn-remove-membro" title="Remover">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
        </div>`;
        container.insertAdjacentHTML('beforeend', html);
        idx++;
    });

    container.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-remove-membro');
        if (!btn) return;
        if (container.querySelectorAll('.membro-row').length <= 1) {
            alert('A equipe precisa ter pelo menos 1 membro.');
            return;
        }
        btn.closest('.membro-row').remove();
    });
});
</script>
@endpush
