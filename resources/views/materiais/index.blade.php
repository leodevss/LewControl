@extends('layouts.app')

@section('title', 'Materiais')

@section('content')
<style>
    .cat-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 0.2em 0.6em;
        border-radius: 6px;
        font-size: 0.68rem;
        font-weight: 600;
        background: var(--bg);
        color: var(--text-secondary);
        border: 1px solid var(--border);
    }
    .action-btn {
        width: 30px; height: 30px;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
        background: var(--surface);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--text-tertiary);
        transition: var(--transition);
        cursor: pointer;
        font-size: 0.78rem;
    }
    .action-btn:hover { border-color: var(--accent); color: var(--accent); }
    .action-btn.danger:hover { border-color: #ef4444; color: #ef4444; }
    .inline-form {
        background: var(--accent-subtle);
        border: 1px solid rgba(99,102,241,0.15);
        border-radius: var(--radius);
        padding: 1.25rem;
        margin-bottom: 1rem;
    }
    .edit-row td { background: rgba(99,102,241,0.03) !important; }
</style>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="fw-800 tracking-tight mb-1" style="font-size:1.5rem;">Materiais</h2>
        <p class="text-muted text-xs mb-0">Cat&aacute;logo de materiais e equipamentos utilizados nos servi&ccedil;os</p>
    </div>
    <button class="btn btn-primary px-4" onclick="document.getElementById('formNovo').classList.toggle('d-none')">
        <i class="bi bi-plus-lg me-1"></i> Novo Material
    </button>
</div>

{{-- Form Inline para Novo Material --}}
<div id="formNovo" class="inline-form d-none">
    <form action="{{ route('materiais.store') }}" method="POST">
        @csrf
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Nome</label>
                <input type="text" name="nome" class="form-control" placeholder="Ex: Tubo PVC 25mm" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Categoria</label>
                <input type="text" name="categoria" class="form-control" list="catList" placeholder="Ex: Tubula&ccedil;&atilde;o">
                <datalist id="catList">
                    @foreach($categorias as $cat)
                        <option value="{{ $cat }}">
                    @endforeach
                </datalist>
            </div>
            <div class="col-md-2">
                <label class="form-label">Unidade</label>
                <select name="unidade" class="form-select">
                    <option value="un">un</option>
                    <option value="m">m</option>
                    <option value="kg">kg</option>
                    <option value="l">l</option>
                    <option value="pç">p&ccedil;</option>
                    <option value="cx">cx</option>
                    <option value="par">par</option>
                    <option value="rolo">rolo</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="bi bi-check-lg me-1"></i> Salvar
                </button>
                <button type="button" class="btn btn-light" onclick="document.getElementById('formNovo').classList.add('d-none')">
                    Cancelar
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Filtros --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-box-seam me-2" style="color:var(--accent);"></i> <span id="tblMateriais-count">{{ $materiais->total() }}</span> materiais cadastrados</span>
        <div class="d-flex gap-2">
            <div class="position-relative">
                <i class="bi bi-search position-absolute" style="left:10px;top:50%;transform:translateY(-50%);color:var(--text-tertiary);font-size:0.75rem;"></i>
                <input type="text" class="form-control form-control-sm" data-search-table="tblMateriais"
                       placeholder="Buscar..." style="padding-left:30px;width:220px;">
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table" id="tblMateriais">
            <thead>
                <tr>
                    <th>Material</th>
                    <th>Categoria</th>
                    <th>Unidade</th>
                    <th>V&iacute;nculos</th>
                    <th style="width:100px;" class="text-end">A&ccedil;&otilde;es</th>
                </tr>
            </thead>
            <tbody>
                @forelse($materiais as $mat)
                <tr id="row-{{ $mat->id }}">
                    <td>
                        <span class="fw-600" id="nome-{{ $mat->id }}">{{ $mat->nome }}</span>
                    </td>
                    <td>
                        @if($mat->categoria)
                            <span class="cat-chip">{{ $mat->categoria }}</span>
                        @else
                            <span class="text-muted text-xs">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge-soft-secondary badge">{{ $mat->unidade }}</span>
                    </td>
                    <td>
                        <span class="text-xs text-muted">{{ $mat->tipo_servicos_count ?? 0 }} tipos</span>
                    </td>
                    <td class="text-end">
                        <button class="action-btn" onclick="editarMaterial({{ $mat->id }}, '{{ addslashes($mat->nome) }}', '{{ addslashes($mat->categoria) }}', '{{ $mat->unidade }}')" title="Editar">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('materiais.destroy', $mat) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="action-btn danger" title="Excluir"
                                    data-confirm="Este material ser&aacute; exclu&iacute;do permanentemente."
                                    data-confirm-title="Excluir {{ $mat->nome }}?">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <i class="bi bi-box-seam d-block mb-2" style="font-size:1.5rem;color:var(--border);"></i>
                        <span class="text-muted text-xs">Nenhum material cadastrado ainda.</span>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($materiais->hasPages())
    <div class="d-flex justify-content-center mt-3">
        {{ $materiais->links() }}
    </div>
@endif

{{-- Modal Editar --}}
<div class="modal fade" id="modalEditar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius:var(--radius);box-shadow:var(--shadow-lg);">
            <div class="modal-header border-0 pb-0">
                <h6 class="fw-700">Editar Material</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditar" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" name="nome" id="editNome" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categoria</label>
                        <input type="text" name="categoria" id="editCategoria" class="form-control" list="catListEdit">
                        <datalist id="catListEdit">
                            @foreach($categorias as $cat)
                                <option value="{{ $cat }}">
                            @endforeach
                        </datalist>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Unidade</label>
                        <select name="unidade" id="editUnidade" class="form-select">
                            <option value="un">un</option>
                            <option value="m">m</option>
                            <option value="kg">kg</option>
                            <option value="l">l</option>
                            <option value="pç">p&ccedil;</option>
                            <option value="cx">cx</option>
                            <option value="par">par</option>
                            <option value="rolo">rolo</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Salvar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function editarMaterial(id, nome, categoria, unidade) {
    document.getElementById('formEditar').action = `/materiais/${id}`;
    document.getElementById('editNome').value = nome;
    document.getElementById('editCategoria').value = categoria || '';
    document.getElementById('editUnidade').value = unidade;
    new bootstrap.Modal(document.getElementById('modalEditar')).show();
}
</script>
@endpush
