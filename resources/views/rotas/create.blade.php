@extends('layouts.app')

@section('title', 'Nova Rota')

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

    /* ── Form Card ── */
    .form-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
    }
    .form-card-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--border);
    }
    .form-card-header .hicon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: var(--accent-subtle);
        color: var(--accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .form-card-header h6 {
        font-weight: 700;
        font-size: 0.88rem;
        color: var(--text-primary);
        margin: 0;
    }
    .form-card-body {
        padding: 1.5rem 1.25rem;
    }

    /* ── Client List ── */
    .client-list-container {
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        max-height: 320px;
        overflow-y: auto;
        padding: 0.35rem;
    }
    .cliente-item {
        display: flex;
        align-items: center;
        padding: 0.55rem 0.75rem;
        border-radius: 8px;
        margin-bottom: 2px;
        transition: var(--transition);
        cursor: pointer;
    }
    .cliente-item:last-child {
        margin-bottom: 0;
    }
    .cliente-item:hover {
        background: var(--bg);
    }
    .cliente-item.has-rota {
        background: var(--bg);
    }
    .cliente-item .form-check-input {
        margin-top: 0;
        margin-right: 0.65rem;
        flex-shrink: 0;
    }
    .cliente-item .form-check-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        cursor: pointer;
    }
    .cliente-item .client-name {
        font-weight: 600;
        font-size: 0.8rem;
        color: var(--text-primary);
    }
    .cliente-item .client-city {
        font-size: 0.72rem;
        color: var(--text-tertiary);
        margin-left: 0.35rem;
    }

    /* ── Search ── */
    .search-input-wrap {
        position: relative;
        margin-bottom: 0.5rem;
    }
    .search-input-wrap i {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-tertiary);
        font-size: 0.85rem;
    }
    .search-input-wrap input {
        padding-left: 2.2rem;
        height: 36px;
        font-size: 0.78rem;
    }

    /* ── Counter ── */
    .selection-info {
        font-size: 0.72rem;
        color: var(--text-tertiary);
        margin-top: 0.5rem;
    }
    .selection-info .count-num {
        font-weight: 700;
        color: var(--accent);
    }
    .selection-warning {
        color: #d97706;
        font-size: 0.72rem;
    }
    .selection-warning i {
        font-size: 0.7rem;
    }
</style>

<div class="page-header">
    <div>
        <h2>Nova Rota</h2>
        <div class="page-header-sub">Cadastre uma nova região de atendimento.</div>
    </div>
    <a href="{{ route('rotas.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left me-1"></i> Voltar
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="form-card">
            <div class="form-card-header">
                <div class="hicon">
                    <i class="bi bi-signpost-split-fill"></i>
                </div>
                <h6>Cadastrar Rota</h6>
            </div>
            <div class="form-card-body">
                <form action="{{ route('rotas.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nome" class="form-label">
                                <i class="bi bi-tag me-1"></i> Nome da Rota
                            </label>
                            <input type="text" class="form-control @error('nome') is-invalid @enderror"
                                   id="nome" name="nome" value="{{ old('nome') }}"
                                   placeholder="Ex: Litoral Norte" required autofocus>
                            @error('nome')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="descricao" class="form-label">
                                <i class="bi bi-text-left me-1"></i> Descrição
                                <span style="text-transform:none; font-weight:500; color:var(--text-tertiary)">(opcional)</span>
                            </label>
                            <input type="text" class="form-control @error('descricao') is-invalid @enderror"
                                   id="descricao" name="descricao" value="{{ old('descricao') }}"
                                   placeholder="Observações sobre esta rota...">
                            @error('descricao')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Seleção de Clientes --}}
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="bi bi-building me-1"></i> Clientes desta Rota
                        </label>

                        <div class="search-input-wrap">
                            <i class="bi bi-search"></i>
                            <input type="text" class="form-control" id="buscaCliente" placeholder="Buscar por nome ou cidade...">
                        </div>

                        <div class="client-list-container">
                            @forelse($clientes as $cliente)
                                @php
                                    $rotaAtual = $cliente->rota;
                                    $jaTemRota = $rotaAtual !== null;
                                @endphp
                                <div class="form-check cliente-item {{ $jaTemRota ? 'has-rota' : '' }}"
                                     data-nome="{{ strtolower($cliente->nome_orgao) }}"
                                     data-cidade="{{ strtolower($cliente->cidade) }}">
                                    <input class="form-check-input" type="checkbox" name="clientes[]"
                                           value="{{ $cliente->id }}" id="cli{{ $cliente->id }}"
                                           {{ in_array($cliente->id, old('clientes', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="cli{{ $cliente->id }}">
                                        <span>
                                            <span class="client-name">{{ $cliente->nome_orgao }}</span>
                                            <span class="client-city">— {{ $cliente->cidade }}</span>
                                        </span>
                                        @if($jaTemRota)
                                            <span class="badge badge-soft-warning">
                                                <i class="bi bi-signpost-split me-1"></i>{{ $rotaAtual->nome }}
                                            </span>
                                        @else
                                            <span class="badge badge-soft-secondary">Sem rota</span>
                                        @endif
                                    </label>
                                </div>
                            @empty
                                <div class="text-center py-3" style="color:var(--text-tertiary); font-size:0.78rem;">
                                    <i class="bi bi-info-circle me-1"></i> Nenhum cliente cadastrado. Cadastre clientes primeiro.
                                </div>
                            @endforelse
                        </div>
                        <div class="selection-info">
                            <span class="count-num" id="contadorSelecionados">0</span> cliente(s) selecionado(s).
                            <span class="selection-warning" id="avisoRota" style="display:none">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>Clientes com rota serão movidos para esta nova rota.
                            </span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('rotas.index') }}" class="btn btn-light">
                            <i class="bi bi-arrow-left me-1"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-1"></i> Salvar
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
    const busca = document.getElementById('buscaCliente');
    const items = document.querySelectorAll('.cliente-item');
    const contador = document.getElementById('contadorSelecionados');
    const aviso = document.getElementById('avisoRota');

    // Busca
    busca.addEventListener('input', function() {
        const termo = this.value.toLowerCase();
        items.forEach(item => {
            const nome = item.dataset.nome;
            const cidade = item.dataset.cidade;
            item.style.display = (nome.includes(termo) || cidade.includes(termo)) ? '' : 'none';
        });
    });

    // Contador
    function atualizarContador() {
        const checks = document.querySelectorAll('input[name="clientes[]"]:checked');
        contador.textContent = checks.length;

        // Verifica se algum selecionado já tem rota
        let temRota = false;
        checks.forEach(c => {
            const badge = c.closest('.cliente-item').querySelector('.badge.badge-soft-warning');
            if (badge) temRota = true;
        });
        aviso.style.display = temRota ? '' : 'none';
    }

    document.querySelectorAll('input[name="clientes[]"]').forEach(cb => {
        cb.addEventListener('change', atualizarContador);
    });

    atualizarContador();
});
</script>
@endpush
