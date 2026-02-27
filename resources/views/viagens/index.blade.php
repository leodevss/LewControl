@extends('layouts.app')

@section('title', 'Viagens & Logística')

@section('content')
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/locales/pt-br.global.min.js'></script>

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
    .view-toggle {
        display: inline-flex;
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: 8px;
        overflow: hidden;
        gap: 0;
    }
    .view-toggle button {
        padding: 6px 14px;
        border: none;
        background: transparent;
        color: var(--text-secondary);
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .view-toggle button:hover {
        background: var(--surface);
        color: var(--text-primary);
    }
    .view-toggle button.active {
        background: var(--accent);
        color: #fff;
    }
    .equipe-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    .equipe-chip.primary { background: var(--accent-subtle); color: var(--accent); }
    .equipe-chip.teal { background: #eff6ff; color: #2563eb; }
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
        text-decoration: none;
    }
    .action-btn:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-subtle); }
    .action-btn.pdf:hover { border-color: #dc2626; color: #dc2626; background: #fef2f2; }

    /* FullCalendar Custom */
    .fc {
        font-family: inherit;
        --fc-border-color: var(--border);
        --fc-today-bg-color: rgba(99, 102, 241, 0.04);
        --fc-neutral-bg-color: var(--bg);
        --fc-page-bg-color: var(--surface);
    }
    .fc .fc-toolbar {
        margin-bottom: 1rem;
    }
    .fc .fc-toolbar-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--text-primary);
    }
    .fc .fc-button {
        background: var(--surface);
        border: 1px solid var(--border);
        color: var(--text-primary);
        font-size: 0.72rem;
        text-transform: none;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 6px;
        box-shadow: none;
    }
    .fc .fc-button:hover {
        background: var(--accent-subtle);
        border-color: var(--accent);
        color: var(--accent);
    }
    .fc .fc-button-active,
    .fc .fc-button:active {
        background: var(--accent) !important;
        border-color: var(--accent) !important;
        color: #fff !important;
        box-shadow: none !important;
    }
    .fc .fc-button:focus {
        box-shadow: none !important;
    }
    .fc .fc-button:disabled {
        opacity: 0.4;
    }
    .fc-col-header-cell {
        background: var(--bg);
        font-weight: 700;
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-tertiary);
        padding: 8px 0;
        border-color: var(--border);
    }
    .fc-daygrid-day-number {
        color: var(--text-primary);
        font-weight: 600;
        font-size: 0.78rem;
        padding: 6px 8px;
    }
    .fc-daygrid-day {
        background: var(--surface);
    }
    .fc-daygrid-day.fc-day-today .fc-daygrid-day-number {
        background: var(--accent);
        color: #fff;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        margin: 4px;
    }
    .fc-daygrid-day-frame {
        min-height: 90px;
    }

    /* Events */
    .fc-event {
        border: none;
        border-radius: 5px;
        margin: 1px 3px;
        cursor: pointer;
        font-weight: 600;
        overflow: hidden;
    }
    .fc-daygrid-event {
        white-space: normal !important;
    }
    .fc-daygrid-event-harness {
        margin-bottom: 2px !important;
    }
    .fc-daygrid-event-dot {
        display: none;
    }
    .fc-event .fc-event-main {
        padding: 0;
    }
    .fc-event-main-frame {
        width: 100%;
    }
    .cal-event {
        display: flex;
        align-items: center;
        gap: 5px;
        padding: 3px 6px;
        line-height: 1.3;
    }
    .cal-event .ev-dot {
        flex-shrink: 0;
        width: 7px;
        height: 7px;
        border-radius: 50%;
    }
    .cal-event .ev-text {
        flex: 1;
        min-width: 0;
    }
    .cal-event .ev-rota {
        font-size: 0.72rem;
        font-weight: 800;
        color: #000 !important;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .cal-event .ev-count {
        font-size: 0.62rem;
        font-weight: 600;
        color: #444 !important;
    }

    /* Status colors */
    .fc-event.event-planejada {
        background: #fef3c7 !important;
        border-left: 3px solid #f59e0b;
    }
    .fc-event.event-planejada .ev-dot { background: #f59e0b; }
    .fc-event.event-em_andamento {
        background: #dbeafe !important;
        border-left: 3px solid #3b82f6;
    }
    .fc-event.event-em_andamento .ev-dot { background: #3b82f6; }
    .fc-event.event-concluida {
        background: #d1fae5 !important;
        border-left: 3px solid #10b981;
    }
    .fc-event.event-concluida .ev-dot { background: #10b981; }
    .fc-event.event-cancelada {
        background: #e5e7eb !important;
        border-left: 3px solid #9ca3af;
    }
    .fc-event.event-cancelada .ev-dot { background: #9ca3af; }

    /* More link */
    .fc-daygrid-more-link {
        font-size: 0.68rem;
        font-weight: 700;
        color: var(--accent);
        padding: 2px 4px;
    }

    /* List view */
    .fc-list-event-title a {
        color: var(--text-primary) !important;
        font-weight: 600;
        font-size: 0.8rem;
    }
    .fc-list-day-cushion {
        background: var(--bg) !important;
        font-size: 0.78rem;
        font-weight: 700;
    }
    #lista-view {
        display: none;
    }
    #lista-view.active {
        display: block;
    }
    #calendario-view {
        display: none;
    }
    #calendario-view.active {
        display: block;
    }
</style>

<div class="page-header">
    <div>
        <h2>Viagens & Logística</h2>
        <p>Organize deslocamentos, equipes e gere relatórios PDF.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <div class="view-toggle">
            <button type="button" id="btn-calendario" class="active" onclick="toggleView('calendario')">
                <i class="bi bi-calendar3"></i> Calendário
            </button>
            <button type="button" id="btn-lista" onclick="toggleView('lista')">
                <i class="bi bi-list-ul"></i> Lista
            </button>
        </div>
        <a href="{{ route('viagens.create') }}" class="btn btn-primary btn-sm px-3">
            <i class="bi bi-plus-lg me-1"></i> Nova Viagem
        </a>
    </div>
</div>

{{-- CALENDÁRIO VIEW --}}
<div id="calendario-view" class="active">
    <div class="card">
        <div class="card-body" style="padding: 1.5rem;">
            <div id="calendar"></div>
        </div>
    </div>
</div>

{{-- LISTA VIEW --}}
<div id="lista-view">
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width:50px">#</th>
                            <th>Rota</th>
                            <th>Data</th>
                            <th>Equipe(s)</th>
                            <th class="text-center">OS</th>
                            <th>Status</th>
                            <th class="text-end pe-4" style="width:100px">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($viagens as $viagem)
                            <tr>
                                <td class="ps-4">
                                    <span style="font-size:0.72rem;color:var(--text-tertiary);font-weight:600;">{{ $viagem->id }}</span>
                                </td>
                                <td>
                                    <span style="font-weight:600;font-size:0.82rem;">{{ $viagem->rota->nome ?? '—' }}</span>
                                </td>
                                <td>
                                    <span style="font-size:0.78rem;color:var(--text-secondary);">
                                        {{ \Carbon\Carbon::parse($viagem->data_viagem)->format('d/m/Y') }}
                                    </span>
                                    @if(\Carbon\Carbon::parse($viagem->data_viagem)->isToday())
                                        <span class="badge badge-soft-primary ms-1">Hoje</span>
                                    @elseif(\Carbon\Carbon::parse($viagem->data_viagem)->isFuture())
                                        <span class="badge badge-soft-info ms-1">Futura</span>
                                    @endif
                                </td>
                                <td>
                                    @if($viagem->equipe)
                                        <span class="equipe-chip primary">
                                            <i class="bi bi-people-fill"></i> {{ $viagem->equipe->nome }}
                                        </span>
                                    @endif
                                    @if($viagem->equipe2)
                                        <span class="equipe-chip teal">
                                            <i class="bi bi-people-fill"></i> {{ $viagem->equipe2->nome }}
                                        </span>
                                    @endif
                                    @if(!$viagem->equipe && !$viagem->equipe2)
                                        <span style="color:var(--text-tertiary);">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-soft-secondary" style="min-width:28px;">{{ $viagem->ordens_servico_count }}</span>
                                </td>
                                <td>
                                    @if($viagem->status === 'planejada')
                                        <span class="badge badge-soft-warning">Planejada</span>
                                    @elseif($viagem->status === 'em_andamento')
                                        <span class="badge badge-soft-info">Em Andamento</span>
                                    @elseif($viagem->status === 'concluida')
                                        <span class="badge badge-soft-success">Concluída</span>
                                    @else
                                        <span class="badge badge-soft-secondary">{{ ucfirst($viagem->status) }}</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex align-items-center justify-content-end gap-1">
                                        <a href="{{ route('viagens.planejar', $viagem) }}" class="action-btn" title="Planejar">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        @if($viagem->ordens_servico_count > 0)
                                            <a href="{{ route('viagens.pdf', $viagem) }}" class="action-btn pdf" title="PDF">
                                                <i class="bi bi-file-pdf"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div style="padding:3rem 1.5rem;text-align:center;">
                                        <div style="width:56px;height:56px;border-radius:16px;display:inline-flex;align-items:center;justify-content:center;font-size:1.4rem;background:var(--bg);color:var(--text-tertiary);margin-bottom:1rem;">
                                            <i class="bi bi-map"></i>
                                        </div>
                                        <h6 style="font-weight:700;font-size:0.85rem;margin-bottom:4px;">Nenhuma viagem planejada</h6>
                                        <p style="font-size:0.75rem;color:var(--text-tertiary);margin-bottom:1rem;">Comece planejando a primeira viagem.</p>
                                        <a href="{{ route('viagens.create') }}" class="btn btn-primary btn-sm px-3">
                                            <i class="bi bi-plus-lg me-1"></i> Planejar primeira viagem
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($viagens->hasPages())
            <div style="padding: 0.75rem 1.25rem; border-top: 1px solid var(--border);">
                {{ $viagens->links() }}
            </div>
        @endif
    </div>
</div>

<script>
let currentView = 'calendario';

function toggleView(view) {
    currentView = view;

    if (view === 'calendario') {
        document.getElementById('calendario-view').classList.add('active');
        document.getElementById('lista-view').classList.remove('active');
        document.getElementById('btn-calendario').classList.add('active');
        document.getElementById('btn-lista').classList.remove('active');
    } else {
        document.getElementById('lista-view').classList.add('active');
        document.getElementById('calendario-view').classList.remove('active');
        document.getElementById('btn-lista').classList.add('active');
        document.getElementById('btn-calendario').classList.remove('active');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');

    const events = [
        @foreach($viagens as $viagem)
        {
            id: '{{ $viagem->id }}',
            title: '{{ $viagem->rota->nome ?? "Sem rota" }} ({{ $viagem->ordens_servico_count }} OS)',
            start: '{{ $viagem->data_viagem }}',
            allDay: true,
            className: 'event-{{ $viagem->status }}',
            extendedProps: {
                rota: '{{ $viagem->rota->nome ?? "—" }}',
                equipe: '{{ $viagem->equipe->nome ?? "" }}',
                equipe2: '{{ $viagem->equipe2->nome ?? "" }}',
                osCount: {{ $viagem->ordens_servico_count }},
                status: '{{ $viagem->status }}',
                planejamentoUrl: '{{ route("viagens.planejar", $viagem) }}',
                pdfUrl: '{{ $viagem->ordens_servico_count > 0 ? route("viagens.pdf", $viagem) : "" }}'
            }
        },
        @endforeach
    ];

    const calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'pt-br',
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,dayGridWeek,listWeek'
        },
        buttonText: {
            today: 'Hoje',
            month: 'Mês',
            week: 'Semana',
            list: 'Agenda'
        },
        events: events,
        height: 'auto',
        dayMaxEvents: 3,
        eventClick: function(info) {
            const props = info.event.extendedProps;
            const statusLabels = {
                'planejada': 'Planejada',
                'em_andamento': 'Em Andamento',
                'concluida': 'Concluída',
                'cancelada': 'Cancelada'
            };

            let html = `
                <div style="padding:1rem;">
                    <h6 style="font-weight:700;font-size:0.9rem;margin-bottom:0.75rem;color:var(--text-primary);">
                        <i class="bi bi-map" style="color:var(--accent);"></i> ${props.rota}
                    </h6>
                    <div style="font-size:0.75rem;color:var(--text-secondary);margin-bottom:0.5rem;">
                        <strong>Data:</strong> ${new Date(info.event.start).toLocaleDateString('pt-BR')}
                    </div>
                    <div style="font-size:0.75rem;color:var(--text-secondary);margin-bottom:0.5rem;">
                        <strong>Equipes:</strong> ${props.equipe}${props.equipe2 ? ', ' + props.equipe2 : ''}
                    </div>
                    <div style="font-size:0.75rem;color:var(--text-secondary);margin-bottom:0.5rem;">
                        <strong>OS:</strong> ${props.osCount}
                    </div>
                    <div style="font-size:0.75rem;color:var(--text-secondary);margin-bottom:1rem;">
                        <strong>Status:</strong> <span class="badge badge-soft-${props.status === 'planejada' ? 'warning' : props.status === 'em_andamento' ? 'info' : props.status === 'concluida' ? 'success' : 'secondary'}">${statusLabels[props.status]}</span>
                    </div>
                    <div style="display:flex;gap:0.5rem;">
                        <a href="${props.planejamentoUrl}" class="btn btn-primary btn-sm">
                            <i class="bi bi-pencil-square"></i> Planejar
                        </a>
                        ${props.pdfUrl ? `<a href="${props.pdfUrl}" class="btn btn-outline-danger btn-sm"><i class="bi bi-file-pdf"></i> PDF</a>` : ''}
                    </div>
                </div>
            `;

            // Simple alert (you can replace with a modal)
            const modal = document.createElement('div');
            modal.style.cssText = 'position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:var(--surface);border:1px solid var(--border);border-radius:12px;box-shadow:var(--shadow-lg);z-index:9999;max-width:400px;width:90%;';
            modal.innerHTML = html + '<button onclick="this.parentElement.remove()" style="position:absolute;top:0.75rem;right:0.75rem;border:none;background:transparent;color:var(--text-tertiary);font-size:1.2rem;cursor:pointer;"><i class="bi bi-x-lg"></i></button>';

            const overlay = document.createElement('div');
            overlay.style.cssText = 'position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.3);z-index:9998;';
            overlay.onclick = () => { modal.remove(); overlay.remove(); };

            document.body.appendChild(overlay);
            document.body.appendChild(modal);
        },
        eventContent: function(arg) {
            const props = arg.event.extendedProps;
            let html = `
                <div class="cal-event">
                    <div class="ev-dot"></div>
                    <div class="ev-text">
                        <div class="ev-rota">${props.rota}</div>
                        <div class="ev-count">${props.osCount} OS</div>
                    </div>
                </div>
            `;
            return { html: html };
        }
    });

    calendar.render();
});
</script>
@endsection
