@extends('layouts.app')

@section('title', 'Planejar Viagem')

@section('content')
<style>
    .page-header {
        display: flex;
        align-items: flex-start;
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
    .page-header p {
        font-size: 0.75rem;
        color: var(--text-tertiary);
        margin: 2px 0 0;
    }
    .route-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 8px;
        font-size: 0.72rem;
        font-weight: 700;
        background: var(--accent-subtle);
        color: var(--accent);
    }
    .date-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 12px;
        border-radius: 8px;
        font-size: 0.72rem;
        font-weight: 600;
        background: #f1f5f9;
        color: var(--text-secondary);
    }
    .back-btn {
        width: 36px;
        height: 36px;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
        background: var(--surface);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--text-secondary);
        transition: var(--transition);
        text-decoration: none;
        flex-shrink: 0;
    }
    .back-btn:hover {
        border-color: var(--accent);
        color: var(--accent);
        background: var(--accent-subtle);
    }

    /* Team cards */
    .team-card {
        border: 1px solid var(--border);
        border-radius: var(--radius);
        background: var(--surface);
        padding: 1rem 1.25rem;
        transition: var(--transition);
    }
    .team-card:hover {
        box-shadow: var(--shadow);
    }
    .team-card.primary {
        border-color: rgba(99, 102, 241, 0.2);
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.04), rgba(99, 102, 241, 0.01));
    }
    .team-card.secondary {
        border-color: rgba(37, 99, 235, 0.15);
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.04), rgba(37, 99, 235, 0.01));
    }
    .team-avatar {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .team-avatar.primary {
        background: linear-gradient(135deg, var(--accent), var(--accent-light));
        color: #fff;
    }
    .team-avatar.secondary {
        background: linear-gradient(135deg, #2563eb, #60a5fa);
        color: #fff;
    }
    .team-name {
        font-weight: 700;
        font-size: 0.82rem;
        color: var(--text-primary);
        margin: 0;
    }
    .team-members {
        font-size: 0.72rem;
        color: var(--text-tertiary);
        margin: 2px 0 0;
    }
    .team-label {
        font-size: 0.6rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 2px;
    }
    .team-label.primary { color: var(--accent); }
    .team-label.secondary { color: #2563eb; }

    /* Stats bar */
    .stats-bar {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .stat-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 0.72rem;
        font-weight: 600;
    }
    .stat-pill.count {
        background: var(--accent-subtle);
        color: var(--accent);
    }
    .stat-pill.time {
        background: #f0fdf4;
        color: #16a34a;
    }
    .stat-pill i {
        font-size: 0.78rem;
    }

    /* Table enhancements */
    .os-table tbody tr.is-selected {
        background: rgba(99, 102, 241, 0.04);
    }
    .os-table tbody tr.is-selected td:first-child {
        box-shadow: inset 3px 0 0 var(--accent);
    }
    .os-valor {
        font-weight: 700;
        font-size: 0.8rem;
        color: var(--text-primary);
        font-variant-numeric: tabular-nums;
    }
    .os-cliente {
        font-weight: 600;
        font-size: 0.8rem;
        color: var(--text-primary);
    }
    .os-cidade {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 0.78rem;
        color: var(--text-secondary);
    }
    .os-desc {
        font-size: 0.76rem;
        color: var(--text-secondary);
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .os-tempo {
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--text-tertiary);
        font-variant-numeric: tabular-nums;
    }

    /* Empty state */
    .empty-state {
        padding: 4rem 1.5rem;
        text-align: center;
    }
    .empty-state-icon {
        width: 64px;
        height: 64px;
        border-radius: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        background: #f0fdf4;
        color: #16a34a;
        margin-bottom: 1rem;
    }
    .empty-state h6 {
        font-weight: 700;
        font-size: 0.88rem;
        color: var(--text-primary);
        margin-bottom: 4px;
    }
    .empty-state p {
        font-size: 0.75rem;
        color: var(--text-tertiary);
        margin: 0;
    }

    /* Submit area */
    .submit-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.25rem;
        border-top: 1px solid var(--border);
        background: var(--bg);
        border-radius: 0 0 var(--radius) var(--radius);
    }

    /* Checkbox styling */
    .form-check-input:checked {
        background-color: var(--accent);
        border-color: var(--accent);
    }
    .form-check-input:focus {
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        border-color: var(--accent);
    }

    /* Check all label */
    .check-all-label {
        font-size: 0.68rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-tertiary);
        cursor: pointer;
        user-select: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* Materials sidebar */
    .mat-sidebar {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
        position: sticky;
        top: calc(var(--topbar-h) + 1rem);
    }
    .mat-sidebar-header {
        padding: 0.85rem 1.25rem;
        border-bottom: 1px solid var(--border);
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .mat-sidebar-body { padding: 1rem 1.25rem; }
    .mat-section-label {
        font-size: 0.62rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--text-tertiary);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }
    .mat-section-label i { font-size: 0.6rem; }
    .mat-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.35rem 0;
        font-size: 0.72rem;
        color: var(--text-secondary);
    }
    .mat-item + .mat-item { border-top: 1px solid #f1f5f9; }
    .mat-item .qty {
        font-weight: 700;
        font-size: 0.65rem;
        color: var(--accent);
        background: var(--accent-subtle);
        padding: 0.1em 0.5em;
        border-radius: 4px;
        white-space: nowrap;
    }
    .mat-empty {
        text-align: center;
        padding: 1.5rem 0;
        font-size: 0.72rem;
        color: var(--text-tertiary);
    }
    .mat-divider {
        height: 1px;
        background: var(--border);
        margin: 0.85rem 0;
    }
    .mat-extra-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.35rem 0;
        font-size: 0.72rem;
        color: var(--text-secondary);
    }
    .mat-extra-item + .mat-extra-item { border-top: 1px solid #f1f5f9; }
    .mat-extra-item .mat-remove {
        background: none;
        border: none;
        color: var(--text-tertiary);
        cursor: pointer;
        padding: 0 2px;
        font-size: 0.7rem;
        transition: var(--transition);
        line-height: 1;
    }
    .mat-extra-item .mat-remove:hover { color: #ef4444; }
    .mat-add-row {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        margin-top: 0.5rem;
    }
    .mat-add-row input {
        flex: 1;
        height: 30px;
        font-size: 0.72rem;
        padding: 0 0.6rem;
        border: 1px solid var(--border);
        border-radius: 6px;
        background: var(--bg);
        color: var(--text-primary);
        outline: none;
        transition: var(--transition);
    }
    .mat-add-row input:focus { border-color: var(--accent); }
    .mat-add-row input::placeholder { color: var(--text-tertiary); }
    .mat-add-btn {
        width: 30px;
        height: 30px;
        border-radius: 6px;
        border: 1px solid var(--accent);
        background: var(--accent-subtle);
        color: var(--accent);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 0.8rem;
        transition: var(--transition);
        flex-shrink: 0;
    }
    .mat-add-btn:hover { background: var(--accent); color: #fff; }
    .tipo-chip {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 0.15em 0.5em;
        border-radius: 4px;
        font-size: 0.62rem;
        font-weight: 600;
        background: var(--accent-subtle);
        color: var(--accent);
    }
</style>

{{-- Page Header --}}
<div class="page-header">
    <div>
        <div class="d-flex align-items-center gap-2 mb-2">
            <a href="{{ route('viagens.index') }}" class="back-btn" title="Voltar">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h2>Planejar Viagem</h2>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap" style="padding-left: 44px;">
            <span class="route-chip">
                <i class="bi bi-signpost-split-fill"></i>
                {{ $viagem->rota->nome }}
            </span>
            <span class="date-chip">
                <i class="bi bi-calendar3"></i>
                {{ \Carbon\Carbon::parse($viagem->data_viagem)->format('d/m/Y') }}
            </span>
        </div>
        <p style="padding-left: 44px; margin-top: 6px;">Selecione as OS pendentes e salve. O sistema distribui automaticamente entre as equipes.</p>
    </div>
</div>

{{-- Team Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-{{ $viagem->equipe2 ? '6' : '12' }}">
        <div class="team-card primary">
            <div class="d-flex align-items-center gap-3">
                <div class="team-avatar primary">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div style="min-width: 0;">
                    <div class="team-label primary">Equipe Principal</div>
                    <div class="team-name">{{ $viagem->equipe->nome ?? 'Sem equipe' }}</div>
                    <div class="team-members">
                        @if($viagem->equipe && $viagem->equipe->membros)
                            {{ $viagem->equipe->membros->pluck('nome')->join(', ') }}
                        @else
                            Nenhum membro atribuido
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if($viagem->equipe2)
    <div class="col-md-6">
        <div class="team-card secondary">
            <div class="d-flex align-items-center gap-3">
                <div class="team-avatar secondary">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div style="min-width: 0;">
                    <div class="team-label secondary">Equipe Auxiliar</div>
                    <div class="team-name">{{ $viagem->equipe2->nome }}</div>
                    <div class="team-members">
                        {{ $viagem->equipe2->membros->pluck('nome')->join(', ') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

{{-- OS Table + Materiais --}}
<form action="{{ route('viagens.updatePlanejamento', $viagem) }}" method="POST">
    @csrf

<div class="row g-4">
<div class="col-lg-9">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-list-check" style="color: var(--accent); font-size: 1rem;"></i>
                <span>OS Disponiveis nesta Rota</span>
            </div>
            <div class="stats-bar">
                <div class="stat-pill count" id="contadorOS">
                    <i class="bi bi-check2-square"></i>
                    <span>0 selecionada(s)</span>
                </div>
                <div class="stat-pill time" id="tempoTotal">
                    <i class="bi bi-clock"></i>
                    <span>0h 0min</span>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            @if($osDisponiveis->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <h6>Nenhuma OS pendente</h6>
                    <p>Todas as ordens de servico desta rota ja foram atribuidas.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0 os-table">
                        <thead>
                            <tr>
                                <th class="ps-4" style="width: 50px;">
                                    <label class="check-all-label">
                                        <input type="checkbox" class="form-check-input" id="checkAll" style="margin: 0;">
                                        Todos
                                    </label>
                                </th>
                                <th>Cliente</th>
                                <th>Cidade</th>
                                <th>Descricao</th>
                                <th>Valor</th>
                                <th class="text-center">Prioridade</th>
                                <th class="text-center">Complexidade</th>
                                <th class="text-center">Tempo Est.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($osDisponiveis as $os)
                                @php
                                    $jaNaViagem = $os->viagem_id === $viagem->id;
                                    $tempoMin = $tempos[$os->complexidade ?? 'simples'] ?? 60;
                                    $matData = [];
                                    if ($os->tipoServico) {
                                        foreach ($os->tipoServico->materiais as $m) {
                                            $matData[] = ['id' => $m->id, 'nome' => $m->nome, 'unidade' => $m->unidade, 'qtd' => $m->pivot->quantidade];
                                        }
                                    }
                                @endphp
                                <tr class="{{ $jaNaViagem ? 'is-selected' : '' }}" data-row>
                                    <td class="ps-4">
                                        <input type="checkbox" class="form-check-input os-check"
                                               name="os_ids[]" value="{{ $os->id }}"
                                               data-tempo="{{ $tempoMin }}"
                                               data-materiais="{{ e(json_encode($matData)) }}"
                                               {{ $jaNaViagem ? 'checked' : '' }}>
                                    </td>
                                    <td>
                                        <span class="os-cliente">{{ $os->empenho->cliente->nome_orgao ?? '—' }}</span>
                                    </td>
                                    <td>
                                        <span class="os-cidade">
                                            <i class="bi bi-geo-alt" style="color: var(--text-tertiary);"></i>
                                            {{ $os->empenho->cliente->cidade ?? '' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="os-desc" title="{{ $os->descricao_servico }}">{{ \Illuminate\Support\Str::limit($os->descricao_servico, 35) }}</span>
                                        @if($os->tipoServico)
                                            <br><span class="tipo-chip"><i class="bi bi-layers"></i> {{ $os->tipoServico->nome }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="os-valor">R$ {{ number_format($os->valor, 2, ',', '.') }}</span>
                                    </td>
                                    <td class="text-center">
                                        @if($os->prioridade === 'alta')
                                            <span class="badge badge-soft-danger">Alta</span>
                                        @elseif($os->prioridade === 'normal')
                                            <span class="badge badge-soft-warning">Normal</span>
                                        @else
                                            <span class="badge badge-soft-secondary">Baixa</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($os->complexidade === 'complexo')
                                            <span class="badge badge-soft-danger">Complexo</span>
                                        @elseif($os->complexidade === 'medio')
                                            <span class="badge badge-soft-warning">Medio</span>
                                        @else
                                            <span class="badge badge-soft-success">Simples</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="os-tempo">
                                            {{ intdiv($tempoMin, 60) }}h{{ ($tempoMin % 60) > 0 ? ' ' . ($tempoMin % 60) . 'min' : '' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Submit Bar --}}
                <div class="submit-bar">
                    <div style="font-size: 0.72rem; color: var(--text-tertiary); font-weight: 500;">
                        <i class="bi bi-info-circle me-1"></i>
                        {{ $osDisponiveis->count() }} ordem(ns) de servico disponivel(is) nesta rota
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm px-4">
                        <i class="bi bi-check-lg me-1"></i> Salvar Planejamento
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Materiais Sidebar --}}
<div class="col-lg-3">
    <div class="mat-sidebar">
        <div class="mat-sidebar-header">
            <i class="bi bi-box-seam" style="color:var(--accent);"></i>
            Materiais & Equipamentos
        </div>
        <div class="mat-sidebar-body">
            {{-- Auto materials from tipos de servico --}}
            <div class="mat-section-label">
                <i class="bi bi-lightning-fill" style="color:var(--accent);"></i> Dos tipos de servico
            </div>
            <div id="materiaisAuto">
                <div class="mat-empty" style="padding:0.75rem 0;">
                    <span style="font-size:0.68rem;">Selecione OS para ver os materiais</span>
                </div>
            </div>

            <div class="mat-divider"></div>

            {{-- Manual extra items --}}
            <div class="mat-section-label">
                <i class="bi bi-plus-circle" style="color:#10b981;"></i> Itens extras
            </div>
            <div id="materiaisExtras">
                @php
                    $itensExtras = $viagem->materiais
                        ? array_filter(array_map('trim', explode("\n", $viagem->materiais)))
                        : [];
                @endphp
            </div>
            <div class="mat-add-row">
                <input type="text" id="novoItemInput" placeholder="Ex: Escada 6m, Capacitor..." autocomplete="off">
                <button type="button" class="mat-add-btn" id="btnAddItem" title="Adicionar item">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </div>
            <div style="font-size:0.62rem;color:var(--text-tertiary);margin-top:0.4rem;">
                <i class="bi bi-info-circle me-1"></i> Estes itens aparecem no checklist do PDF.
            </div>

            {{-- Hidden container for submitting extras --}}
            <div id="materiaisHiddenInputs">
                @foreach($itensExtras as $i => $item)
                    <input type="hidden" name="materiais_extras[]" value="{{ $item }}">
                @endforeach
            </div>
        </div>
    </div>
</div>
</div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkAll = document.getElementById('checkAll');
    const checks = document.querySelectorAll('.os-check');
    const contadorEl = document.getElementById('contadorOS');
    const tempoEl = document.getElementById('tempoTotal');

    const materiaisAuto = document.getElementById('materiaisAuto');
    const materiaisExtras = document.getElementById('materiaisExtras');
    const materiaisHidden = document.getElementById('materiaisHiddenInputs');
    const novoItemInput = document.getElementById('novoItemInput');
    const btnAddItem = document.getElementById('btnAddItem');

    // === PRE-LOAD EXISTING EXTRAS ===
    @php
        $itensExtras = $viagem->materiais
            ? array_values(array_filter(array_map('trim', explode("\n", $viagem->materiais))))
            : [];
    @endphp
    var extrasIniciais = {!! json_encode($itensExtras) !!};
    extrasIniciais.forEach(function(item) {
        renderExtraItem(item);
    });

    // === ADD EXTRA ITEM ===
    function addExtraItem() {
        var val = novoItemInput.value.trim();
        if (!val) return;
        renderExtraItem(val);
        // Add hidden input
        var hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'materiais_extras[]';
        hidden.value = val;
        materiaisHidden.appendChild(hidden);
        novoItemInput.value = '';
        novoItemInput.focus();
    }

    function renderExtraItem(text) {
        var div = document.createElement('div');
        div.className = 'mat-extra-item';
        div.innerHTML = '<span><i class="bi bi-check2-square me-1" style="font-size:0.6rem;color:#10b981;"></i> ' + escapeHtml(text) + '</span>' +
            '<button type="button" class="mat-remove" title="Remover"><i class="bi bi-x-lg"></i></button>';
        div.querySelector('.mat-remove').addEventListener('click', function() {
            // Remove hidden input with this value
            var hiddens = materiaisHidden.querySelectorAll('input[name="materiais_extras[]"]');
            hiddens.forEach(function(h) {
                if (h.value === text) h.remove();
            });
            div.remove();
        });
        materiaisExtras.appendChild(div);
    }

    function escapeHtml(str) {
        var d = document.createElement('div');
        d.textContent = str;
        return d.innerHTML;
    }

    btnAddItem.addEventListener('click', addExtraItem);
    novoItemInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            addExtraItem();
        }
    });

    // === OS SELECTION ===
    function atualizar() {
        var selecionados = 0;
        var minutos = 0;
        var materiaisMap = {};

        checks.forEach(function(c) {
            var row = c.closest('tr');
            if (c.checked) {
                selecionados++;
                minutos += parseInt(c.dataset.tempo || 0);
                row.classList.add('is-selected');

                // Agregar materiais
                try {
                    var mats = JSON.parse(c.dataset.materiais || '[]');
                    mats.forEach(function(mat) {
                        if (!materiaisMap[mat.id]) {
                            materiaisMap[mat.id] = { nome: mat.nome, unidade: mat.unidade, qtd: 0 };
                        }
                        materiaisMap[mat.id].qtd += parseFloat(mat.qtd);
                    });
                } catch(e) {}
            } else {
                row.classList.remove('is-selected');
            }
        });

        if (contadorEl) {
            contadorEl.querySelector('span').textContent = selecionados + ' selecionada(s)';
        }

        if (tempoEl) {
            var h = Math.floor(minutos / 60);
            var m = minutos % 60;
            tempoEl.querySelector('span').textContent = h + 'h ' + m + 'min';
        }

        // Update checkAll state
        if (checkAll) {
            checkAll.checked = checks.length > 0 && selecionados === checks.length;
            checkAll.indeterminate = selecionados > 0 && selecionados < checks.length;
        }

        // Atualizar preview de materiais automaticos
        var matKeys = Object.keys(materiaisMap);
        if (matKeys.length > 0) {
            var html = '';
            matKeys.forEach(function(key) {
                var mat = materiaisMap[key];
                var q = mat.qtd % 1 === 0 ? mat.qtd.toFixed(0) : mat.qtd.toFixed(2).replace('.', ',');
                html += '<div class="mat-item"><span><i class="bi bi-box-seam me-1" style="font-size:0.6rem;color:var(--text-tertiary);"></i> ' + mat.nome + '</span><span class="qty">' + q + ' ' + mat.unidade + '</span></div>';
            });
            materiaisAuto.innerHTML = html;
        } else {
            materiaisAuto.innerHTML = '<div class="mat-empty" style="padding:0.75rem 0;"><span style="font-size:0.68rem;">' + (selecionados > 0 ? 'Nenhum material vinculado aos tipos' : 'Selecione OS para ver os materiais') + '</span></div>';
        }
    }

    if (checkAll) {
        checkAll.addEventListener('change', function() {
            checks.forEach(function(c) {
                c.checked = checkAll.checked;
            });
            atualizar();
        });
    }

    checks.forEach(function(c) {
        c.addEventListener('change', atualizar);
    });

    atualizar();
});
</script>
@endpush
