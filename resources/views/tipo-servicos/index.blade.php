@extends('layouts.app')

@section('title', 'Tipos de Serviço')

@section('content')
<style>
    .tipo-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1.25rem;
        transition: var(--transition);
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .tipo-card:hover { box-shadow: var(--shadow-md); border-color: rgba(99,102,241,0.2); }

    .tipo-icon {
        width: 38px; height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .tipo-nome {
        font-weight: 700;
        font-size: 0.88rem;
        color: var(--text-primary);
        letter-spacing: -0.2px;
    }
    .tipo-desc {
        font-size: 0.72rem;
        color: var(--text-tertiary);
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-top: 0.5rem;
    }
    .mat-list {
        list-style: none;
        padding: 0;
        margin: 0.75rem 0 0;
        flex: 1;
    }
    .mat-list li {
        font-size: 0.7rem;
        color: var(--text-secondary);
        padding: 3px 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .mat-list li + li { border-top: 1px solid #f1f5f9; }
    .mat-qty {
        font-weight: 700;
        font-size: 0.65rem;
        color: var(--accent);
        background: var(--accent-subtle);
        padding: 0.1em 0.5em;
        border-radius: 4px;
    }
    .complexity-dot {
        width: 8px; height: 8px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 4px;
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
        text-decoration: none;
    }
    .action-btn:hover { border-color: var(--accent); color: var(--accent); }
    .action-btn.danger:hover { border-color: #ef4444; color: #ef4444; }
    .more-mats {
        font-size: 0.65rem;
        color: var(--text-tertiary);
        font-style: italic;
        padding-top: 4px;
    }
</style>

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="fw-800 tracking-tight mb-1" style="font-size:1.5rem;">Tipos de Servi&ccedil;o</h2>
        <p class="text-muted text-xs mb-0">Modelos pr&eacute;-definidos com descri&ccedil;&atilde;o e materiais padr&atilde;o</p>
    </div>
    <a href="{{ route('tipo-servicos.create') }}" class="btn btn-primary px-4">
        <i class="bi bi-plus-lg me-1"></i> Novo Tipo
    </a>
</div>

@if($tipos->count())
<div class="row g-3">
    @foreach($tipos as $tipo)
    <div class="col-md-6 col-xl-4">
        <div class="tipo-card">
            <div class="d-flex align-items-start justify-content-between mb-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="tipo-icon" style="background:var(--accent-subtle);color:var(--accent);">
                        <i class="bi bi-layers"></i>
                    </div>
                    <div>
                        <div class="tipo-nome">{{ $tipo->nome }}</div>
                        <div class="d-flex align-items-center gap-2 mt-1">
                            @php
                                $cColors = ['simples' => '#10b981', 'medio' => '#f59e0b', 'complexo' => '#ef4444'];
                                $cLabels = ['simples' => 'Simples', 'medio' => 'Médio', 'complexo' => 'Complexo'];
                            @endphp
                            <span class="complexity-dot" style="background:{{ $cColors[$tipo->complexidade_padrao] ?? '#94a3b8' }};"></span>
                            <span class="text-2xs text-muted">{{ $cLabels[$tipo->complexidade_padrao] ?? $tipo->complexidade_padrao }}</span>
                            <span class="text-2xs text-muted">&middot;</span>
                            <span class="text-2xs text-muted">{{ $tipo->materiais_count }} materiais</span>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-1">
                    <a href="{{ route('tipo-servicos.edit', $tipo) }}" class="action-btn" title="Editar">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('tipo-servicos.destroy', $tipo) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="action-btn danger" title="Excluir"
                                data-confirm="O tipo '{{ $tipo->nome }}' ser&aacute; exclu&iacute;do."
                                data-confirm-title="Excluir tipo de servi&ccedil;o?">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </form>
                </div>
            </div>

            @if($tipo->descricao_padrao)
                <div class="tipo-desc">{{ $tipo->descricao_padrao }}</div>
            @endif

            @if($tipo->materiais_count > 0)
                <ul class="mat-list">
                    @foreach($tipo->materiais->take(4) as $mat)
                    <li>
                        <span><i class="bi bi-box-seam me-1" style="font-size:0.6rem;color:var(--text-tertiary);"></i> {{ $mat->nome }}</span>
                        <span class="mat-qty">{{ rtrim(rtrim(number_format($mat->pivot->quantidade, 2, ',', '.'), '0'), ',') }} {{ $mat->unidade }}</span>
                    </li>
                    @endforeach
                    @if($tipo->materiais_count > 4)
                        <li class="more-mats">+{{ $tipo->materiais_count - 4 }} mais...</li>
                    @endif
                </ul>
            @else
                <div class="text-xs text-muted mt-3" style="font-style:italic;">
                    <i class="bi bi-info-circle me-1"></i> Nenhum material vinculado
                </div>
            @endif
        </div>
    </div>
    @endforeach
</div>

@if($tipos->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $tipos->links() }}
    </div>
@endif

@else
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-layers d-block mb-2" style="font-size:2rem;color:var(--border);"></i>
        <h6 class="fw-700 mb-1">Nenhum tipo de servi&ccedil;o</h6>
        <p class="text-muted text-xs mb-3">Crie tipos como &ldquo;Manuten&ccedil;&atilde;o Preventiva&rdquo; para agilizar o lan&ccedil;amento de OS.</p>
        <a href="{{ route('tipo-servicos.create') }}" class="btn btn-primary px-4">
            <i class="bi bi-plus-lg me-1"></i> Criar Primeiro Tipo
        </a>
    </div>
</div>
@endif
@endsection
