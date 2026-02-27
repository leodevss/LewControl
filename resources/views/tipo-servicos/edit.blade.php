@extends('layouts.app')

@section('title', 'Editar Tipo de Serviço')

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

    .section-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--text-tertiary);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .section-label::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--border);
    }

    .mat-row {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.6rem 0.75rem;
        border-radius: var(--radius-sm);
        background: var(--bg);
        margin-bottom: 0.5rem;
        transition: var(--transition);
    }
    .mat-row:hover { background: var(--accent-subtle); }
    .mat-row .mat-name {
        flex: 1;
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--text-primary);
    }
    .mat-row .mat-cat {
        font-size: 0.65rem;
        color: var(--text-tertiary);
    }
    .mat-row .mat-unit {
        font-size: 0.68rem;
        font-weight: 600;
        color: var(--text-secondary);
        background: var(--surface);
        border: 1px solid var(--border);
        padding: 0.15em 0.5em;
        border-radius: 4px;
    }
    .mat-qty-input {
        width: 80px;
        text-align: center;
        font-weight: 700;
        font-size: 0.78rem;
    }
    .mat-remove {
        width: 26px; height: 26px;
        border-radius: 6px;
        border: none;
        background: transparent;
        color: var(--text-tertiary);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition);
    }
    .mat-remove:hover { background: #fef2f2; color: #ef4444; }

    .mat-search-box {
        position: relative;
        margin-bottom: 1rem;
    }
    .mat-search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-tertiary);
        font-size: 0.8rem;
    }
    .mat-search-box input { padding-left: 36px; }
    .mat-catalog {
        max-height: 250px;
        overflow-y: auto;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0.5rem;
    }
    .mat-catalog-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.45rem 0.6rem;
        border-radius: 6px;
        cursor: pointer;
        transition: var(--transition);
        font-size: 0.78rem;
        color: var(--text-primary);
    }
    .mat-catalog-item:hover { background: var(--accent-subtle); }
    .mat-catalog-item.added { opacity: 0.4; pointer-events: none; }
    .mat-catalog-item .add-icon { color: var(--accent); font-size: 0.85rem; }

    .divider { height: 1px; background: var(--border); margin: 1.5rem 0; }

    .info-hint {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        padding: 0.75rem 1rem;
        background: var(--bg);
        border-radius: var(--radius-sm);
        font-size: 0.72rem;
        color: var(--text-tertiary);
    }
    .info-hint i { margin-top: 1px; flex-shrink: 0; }
</style>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="form-card">
            <div class="form-card-header">
                <div class="hicon" style="background:var(--accent-subtle);color:var(--accent);">
                    <i class="bi bi-layers"></i>
                </div>
                <h5>Editar Tipo de Servi&ccedil;o</h5>
            </div>
            <div class="form-card-body">
                <form action="{{ route('tipo-servicos.update', $tipoServico) }}" method="POST" id="formTipo">
                    @csrf @method('PUT')

                    <div class="section-label">Informa&ccedil;&otilde;es B&aacute;sicas</div>

                    <div class="mb-4">
                        <label for="nome" class="form-label">Nome do Tipo</label>
                        <input type="text" class="form-control @error('nome') is-invalid @enderror"
                               id="nome" name="nome"
                               value="{{ old('nome', $tipoServico->nome) }}" required>
                        @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="descricao_padrao" class="form-label">Descri&ccedil;&atilde;o Padr&atilde;o</label>
                        <textarea class="form-control @error('descricao_padrao') is-invalid @enderror"
                                  id="descricao_padrao" name="descricao_padrao" rows="3">{{ old('descricao_padrao', $tipoServico->descricao_padrao) }}</textarea>
                        @error('descricao_padrao') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="complexidade_padrao" class="form-label">Complexidade Padr&atilde;o</label>
                        <select class="form-select @error('complexidade_padrao') is-invalid @enderror"
                                id="complexidade_padrao" name="complexidade_padrao">
                            @php $cx = old('complexidade_padrao', $tipoServico->complexidade_padrao); @endphp
                            <option value="simples" {{ $cx == 'simples' ? 'selected' : '' }}>Simples</option>
                            <option value="medio" {{ $cx == 'medio' ? 'selected' : '' }}>M&eacute;dio</option>
                            <option value="complexo" {{ $cx == 'complexo' ? 'selected' : '' }}>Complexo</option>
                        </select>
                        @error('complexidade_padrao') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="divider"></div>

                    <div class="section-label">Materiais Padr&atilde;o</div>

                    <div class="info-hint mb-3">
                        <i class="bi bi-lightbulb"></i>
                        <span>Ao criar uma OS deste tipo, estes materiais ser&atilde;o sugeridos automaticamente com as quantidades definidas.</span>
                    </div>

                    {{-- Materiais Selecionados --}}
                    <div id="materiaisSelecionados"></div>

                    {{-- Catálogo para selecionar --}}
                    <div class="mat-search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" class="form-control" id="buscarMaterial" placeholder="Buscar material para adicionar...">
                    </div>
                    <div class="mat-catalog" id="catalogoMateriais">
                        @foreach($materiais as $mat)
                        <div class="mat-catalog-item" data-id="{{ $mat->id }}" data-nome="{{ $mat->nome }}"
                             data-unidade="{{ $mat->unidade }}" data-categoria="{{ $mat->categoria }}"
                             onclick="adicionarMaterial(this)">
                            <div>
                                <span>{{ $mat->nome }}</span>
                                @if($mat->categoria)
                                    <span class="text-2xs text-muted ms-1">({{ $mat->categoria }})</span>
                                @endif
                            </div>
                            <span class="add-icon"><i class="bi bi-plus-circle"></i></span>
                        </div>
                        @endforeach
                    </div>

                    <div class="divider"></div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('tipo-servicos.index') }}" class="btn btn-light px-4">Cancelar</a>
                        <button type="submit" class="btn btn-primary px-5 fw-bold">
                            <i class="bi bi-check-lg me-1"></i> Salvar Altera&ccedil;&otilde;es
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
    const container = document.getElementById('materiaisSelecionados');
    const catalogo = document.getElementById('catalogoMateriais');
    const busca = document.getElementById('buscarMaterial');
    let idx = 0;

    // Pré-carregar materiais já vinculados
    @php
        $matExistentes = [];
        foreach ($tipoServico->materiais as $m) {
            $matExistentes[] = [
                'id' => $m->id,
                'nome' => $m->nome,
                'unidade' => $m->unidade,
                'categoria' => $m->categoria,
                'quantidade' => $m->pivot->quantidade,
            ];
        }
    @endphp
    const existing = {!! json_encode($matExistentes) !!};

    existing.forEach(mat => {
        const catItem = catalogo.querySelector(`.mat-catalog-item[data-id="${mat.id}"]`);
        if (catItem) catItem.classList.add('added');
        addRow(mat.id, mat.nome, mat.unidade, mat.categoria, mat.quantidade);
    });

    function addRow(id, nome, unidade, categoria, qtd) {
        const row = document.createElement('div');
        row.className = 'mat-row';
        row.dataset.matId = id;
        row.innerHTML = `
            <div class="mat-name">
                ${nome}
                ${categoria ? `<span class="mat-cat ms-1">(${categoria})</span>` : ''}
            </div>
            <span class="mat-unit">${unidade}</span>
            <input type="hidden" name="materiais[${idx}][id]" value="${id}">
            <input type="number" name="materiais[${idx}][qtd]" class="form-control form-control-sm mat-qty-input"
                   value="${qtd}" min="0.01" step="0.01" required>
            <button type="button" class="mat-remove" onclick="removerMaterial(this, '${id}')">
                <i class="bi bi-x-lg"></i>
            </button>
        `;
        container.appendChild(row);
        idx++;
    }

    window.adicionarMaterial = function(el) {
        el.classList.add('added');
        addRow(el.dataset.id, el.dataset.nome, el.dataset.unidade, el.dataset.categoria, 1);
    };

    window.removerMaterial = function(btn, matId) {
        btn.closest('.mat-row').remove();
        const catItem = catalogo.querySelector(`.mat-catalog-item[data-id="${matId}"]`);
        if (catItem) catItem.classList.remove('added');
    };

    busca.addEventListener('input', function() {
        const term = this.value.toLowerCase();
        catalogo.querySelectorAll('.mat-catalog-item').forEach(item => {
            item.style.display = item.textContent.toLowerCase().includes(term) ? '' : 'none';
        });
    });
});
</script>
@endpush
