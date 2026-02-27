<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Painel') — LewControl</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --accent: #6366f1;
            --accent-light: #818cf8;
            --accent-subtle: rgba(99,102,241,0.08);
            --sidebar-w: 260px;
            --topbar-h: 64px;
            --bg: #f8fafc;
            --surface: #ffffff;
            --border: #e2e8f0;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --text-tertiary: #94a3b8;
            --radius: 12px;
            --radius-sm: 8px;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.04);
            --shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.07), 0 2px 4px -2px rgba(0,0,0,0.05);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.08), 0 4px 6px -4px rgba(0,0,0,0.04);
            --transition: all 0.2s cubic-bezier(0.4,0,0.2,1);
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text-primary);
            overflow-x: hidden;
            font-size: 0.875rem;
            -webkit-font-smoothing: antialiased;
        }

        ::selection { background: var(--accent); color: white; }

        /* ═══════ SIDEBAR ═══════ */
        #sidebar {
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--surface);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--border);
            transition: var(--transition);
        }

        .sidebar-brand {
            height: var(--topbar-h);
            display: flex;
            align-items: center;
            padding: 0 1.25rem;
            gap: 10px;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-brand .brand-icon {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
            flex-shrink: 0;
        }
        .sidebar-brand span {
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--text-primary);
            letter-spacing: -0.5px;
        }

        .sidebar-nav { flex: 1; overflow-y: auto; padding: 1rem 0.75rem; }

        .sidebar-section {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--text-tertiary);
            padding: 0 0.75rem;
            margin: 1.25rem 0 0.5rem;
        }
        .sidebar-section:first-child { margin-top: 0; }

        .s-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.55rem 0.75rem;
            border-radius: var(--radius-sm);
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.8rem;
            margin-bottom: 2px;
            transition: var(--transition);
            position: relative;
        }
        .s-link i { font-size: 1.05rem; width: 20px; text-align: center; flex-shrink: 0; }
        .s-link:hover { color: var(--text-primary); background: var(--bg); }
        .s-link.active {
            color: var(--accent);
            background: var(--accent-subtle);
            font-weight: 600;
        }
        .s-link.active::before {
            content: '';
            position: absolute;
            left: -0.75rem; top: 50%;
            transform: translateY(-50%);
            width: 3px; height: 20px;
            background: var(--accent);
            border-radius: 0 3px 3px 0;
        }

        .sidebar-footer {
            padding: 0.75rem;
            border-top: 1px solid var(--border);
        }

        /* ═══════ MAIN ═══════ */
        #main-wrapper {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            transition: var(--transition);
        }

        .topbar {
            height: var(--topbar-h);
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .topbar-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.3px;
        }

        .topbar-actions { display: flex; align-items: center; gap: 0.5rem; }

        .topbar-btn {
            width: 36px; height: 36px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border);
            background: var(--surface);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            transition: var(--transition);
            cursor: pointer;
            position: relative;
        }
        .topbar-btn:hover { border-color: var(--accent); color: var(--accent); }
        .topbar-btn .dot {
            position: absolute; top: 6px; right: 6px;
            width: 7px; height: 7px;
            background: #ef4444;
            border-radius: 50%;
            border: 2px solid var(--surface);
        }
        .notif-wrapper { position: relative; }
        .notif-count {
            position: absolute; top: 2px; right: 2px;
            min-width: 16px; height: 16px;
            border-radius: 8px;
            background: #ef4444;
            color: #fff;
            font-size: 0.6rem;
            font-weight: 700;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            border: 2px solid var(--surface);
            line-height: 1;
        }
        .notif-count.show { display: flex; }
        .notif-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 380px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            z-index: 999;
            display: none;
            overflow: hidden;
        }
        .notif-dropdown.open { display: block; }
        .notif-header {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .notif-header h6 {
            font-size: 0.82rem;
            font-weight: 700;
            margin: 0;
            color: var(--text-primary);
        }
        .notif-list {
            max-height: 400px;
            overflow-y: auto;
        }
        .notif-item {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid rgba(0,0,0,0.03);
            transition: var(--transition);
            text-decoration: none;
            color: inherit;
        }
        .notif-item:hover { background: var(--bg); color: inherit; text-decoration: none; }
        .notif-icon {
            width: 32px; height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .notif-icon.danger { background: #fef2f2; color: #dc2626; }
        .notif-icon.warning { background: #fffbeb; color: #d97706; }
        .notif-icon.info { background: #eff6ff; color: #2563eb; }
        .notif-title {
            font-size: 0.76rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 2px;
        }
        .notif-detail {
            font-size: 0.68rem;
            color: var(--text-tertiary);
        }
        .notif-valor {
            font-size: 0.72rem;
            font-weight: 700;
            color: #10b981;
        }
        .notif-empty {
            padding: 2rem 1rem;
            text-align: center;
            font-size: 0.8rem;
            color: var(--text-tertiary);
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.3rem 0.6rem 0.3rem 0.8rem;
            border-radius: 50px;
            border: 1px solid var(--border);
            background: var(--surface);
            cursor: default;
        }
        .user-pill .user-name { font-weight: 600; font-size: 0.8rem; color: var(--text-primary); }
        .user-pill .user-role { font-size: 0.65rem; color: var(--text-tertiary); }
        .user-avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.75rem;
        }
        .user-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 200px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            box-shadow: 0 12px 40px rgba(0,0,0,0.12);
            z-index: 999;
            display: none;
            overflow: hidden;
            padding: 4px;
        }
        .user-dropdown.open { display: block; }
        .user-dropdown-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0.5rem 0.75rem;
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 6px;
            border: none;
            background: none;
            width: 100%;
            cursor: pointer;
            transition: var(--transition);
        }
        .user-dropdown-item:hover { background: var(--bg); color: var(--text-primary); }
        .user-dropdown-item i { font-size: 0.9rem; width: 18px; text-align: center; }
        .user-dropdown-item.logout-item { color: #ef4444; }
        .user-dropdown-item.logout-item:hover { background: #fef2f2; color: #dc2626; }

        /* ═══════ CONTENT ═══════ */
        .main-content { padding: 1.5rem; }

        /* ═══════ CARDS ═══════ */
        .card {
            border: 1px solid var(--border);
            border-radius: var(--radius);
            background: var(--surface);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }
        .card:hover { box-shadow: var(--shadow); }
        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border);
            padding: 1rem 1.25rem;
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--text-primary);
        }
        .card-body { padding: 1.25rem; }

        /* ═══════ TABLES ═══════ */
        .table { font-size: 0.8rem; margin-bottom: 0; }
        .table thead th {
            background: var(--bg);
            border-bottom: 1px solid var(--border);
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--text-tertiary);
            padding: 0.7rem 1rem;
            white-space: nowrap;
        }
        .table tbody td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            color: var(--text-primary);
        }
        .table tbody tr:hover { background: rgba(99,102,241,0.02); }
        .table tbody tr:last-child td { border-bottom: none; }

        /* ═══════ BADGES ═══════ */
        .badge {
            font-weight: 600;
            font-size: 0.68rem;
            letter-spacing: 0.3px;
            padding: 0.3em 0.7em;
            border-radius: 6px;
        }
        .badge-soft-danger { background: #fef2f2; color: #dc2626; }
        .badge-soft-warning { background: #fffbeb; color: #d97706; }
        .badge-soft-success { background: #f0fdf4; color: #16a34a; }
        .badge-soft-primary { background: var(--accent-subtle); color: var(--accent); }
        .badge-soft-info { background: #eff6ff; color: #2563eb; }
        .badge-soft-secondary { background: #f1f5f9; color: #64748b; }

        /* ═══════ BUTTONS ═══════ */
        .btn { font-weight: 600; font-size: 0.8rem; border-radius: var(--radius-sm); transition: var(--transition); }
        .btn-primary { background: var(--accent); border-color: var(--accent); }
        .btn-primary:hover { background: #4f46e5; border-color: #4f46e5; transform: translateY(-1px); box-shadow: var(--shadow-md); }
        .btn-outline-primary { color: var(--accent); border-color: var(--accent); }
        .btn-outline-primary:hover { background: var(--accent); border-color: var(--accent); }
        .btn-light { background: var(--bg); border: 1px solid var(--border); color: var(--text-primary); }
        .btn-light:hover { background: #e2e8f0; }

        /* ═══════ FORMS ═══════ */
        .form-control, .form-select {
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: 0.8rem;
            padding: 0.55rem 0.85rem;
            transition: var(--transition);
            color: var(--text-primary);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
        }
        .form-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-tertiary);
            margin-bottom: 0.35rem;
        }
        .input-group-text {
            background: var(--bg);
            border: 1px solid var(--border);
            color: var(--text-tertiary);
            font-size: 0.8rem;
        }

        /* ═══════ ALERTS ═══════ */
        .alert-float {
            position: fixed;
            top: calc(var(--topbar-h) + 12px);
            right: 1.5rem;
            z-index: 1100;
            min-width: 320px;
            max-width: 440px;
            border: none;
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            padding: 0.85rem 1.1rem;
            font-size: 0.8rem;
            font-weight: 500;
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* ═══════ PAGINATION ═══════ */
        .pagination { gap: 4px; }
        .page-link {
            border-radius: var(--radius-sm) !important;
            border: 1px solid var(--border);
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--text-secondary);
            padding: 0.4rem 0.7rem;
        }
        .page-item.active .page-link { background: var(--accent); border-color: var(--accent); }

        /* ═══════ SCROLLBAR ═══════ */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* ═══════ MOBILE ═══════ */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.active { transform: translateX(0); box-shadow: var(--shadow-lg); }
            #main-wrapper { margin-left: 0; }
            .sidebar-overlay {
                display: none; position: fixed; inset: 0;
                background: rgba(0,0,0,0.3);
                backdrop-filter: blur(2px);
                z-index: 999;
            }
            .sidebar-overlay.active { display: block; }
            .main-content { padding: 1rem; }
            .topbar-title { font-size: 0.85rem; }
            .kanban-board { grid-template-columns: 1fr !important; }
            .kpi-grid { grid-template-columns: repeat(2, 1fr) !important; }
            .stats-grid { grid-template-columns: repeat(2, 1fr) !important; }
            .resumo-grid { grid-template-columns: repeat(2, 1fr) !important; }
            .page-header { flex-direction: column; align-items: flex-start; gap: 0.75rem; }
            .page-header .d-flex { flex-wrap: wrap; }
            .notif-dropdown { width: 320px; right: -60px; }
        }

        @media (max-width: 480px) {
            .kpi-grid { grid-template-columns: 1fr !important; }
            .stats-grid { grid-template-columns: 1fr !important; }
            .resumo-grid { grid-template-columns: 1fr !important; }
            .filters-bar { gap: 0.35rem; }
            .filter-pill { padding: 4px 8px; font-size: 0.65rem; }
            .notif-dropdown { width: 290px; right: -80px; }
        }

        /* ═══════ UTILS ═══════ */
        .text-xs { font-size: 0.7rem !important; }
        .text-2xs { font-size: 0.65rem !important; }
        .fw-800 { font-weight: 800 !important; }
        .tracking-tight { letter-spacing: -0.3px; }
        .gap-1\.5 { gap: 0.375rem; }
    </style>
    @stack('styles')
</head>
<body>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <nav id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="bi bi-snow2"></i></div>
            <span>LewControl</span>
        </div>

        <div class="sidebar-nav">
            <div class="sidebar-section">Visão Geral</div>
            <a href="{{ route('dashboard') }}" class="s-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Painel
            </a>

            <div class="sidebar-section">Operacional</div>
            <a href="{{ route('os.create') }}" class="s-link {{ request()->routeIs('os.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle-fill"></i> Nova OS
            </a>
            <a href="{{ route('os.index') }}" class="s-link {{ request()->routeIs('os.index') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check-fill"></i> Ordens de Serviço
            </a>
            <a href="{{ route('viagens.index') }}" class="s-link {{ request()->routeIs('viagens.*') ? 'active' : '' }}">
                <i class="bi bi-truck"></i> Viagens
            </a>

            <div class="sidebar-section">Financeiro</div>
            <a href="{{ route('faturamento.index') }}" class="s-link {{ request()->routeIs('faturamento.*') ? 'active' : '' }}">
                <i class="bi bi-cash-coin"></i> Faturamento
            </a>
            <a href="{{ route('relatorios.index') }}" class="s-link {{ request()->routeIs('relatorios.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line-fill"></i> Relatórios
            </a>

            <div class="sidebar-section">Serviços</div>
            <a href="{{ route('tipo-servicos.index') }}" class="s-link {{ request()->routeIs('tipo-servicos.*') ? 'active' : '' }}">
                <i class="bi bi-layers-fill"></i> Tipos de Serviço
            </a>
            <a href="{{ route('materiais.index') }}" class="s-link {{ request()->routeIs('materiais.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam-fill"></i> Materiais
            </a>

            <div class="sidebar-section">Cadastros</div>
            <a href="{{ route('clientes.index') }}" class="s-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Clientes
            </a>
            <a href="{{ route('empenhos.index') }}" class="s-link {{ request()->routeIs('empenhos.*') ? 'active' : '' }}">
                <i class="bi bi-wallet2"></i> Empenhos
            </a>
            <a href="{{ route('rotas.index') }}" class="s-link {{ request()->routeIs('rotas.*') ? 'active' : '' }}">
                <i class="bi bi-signpost-split-fill"></i> Regiões
            </a>
            <a href="{{ route('equipes.index') }}" class="s-link {{ request()->routeIs('equipes.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Equipes
            </a>

            <div class="sidebar-section">Sistema</div>
            <a href="{{ route('configuracoes.index') }}" class="s-link {{ request()->routeIs('configuracoes.*') ? 'active' : '' }}">
                <i class="bi bi-sliders"></i> Configurações
            </a>
            <a href="{{ route('ajuda') }}" class="s-link {{ request()->routeIs('ajuda') ? 'active' : '' }}">
                <i class="bi bi-question-circle"></i> Ajuda
            </a>
        </div>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="s-link w-100 border-0 bg-transparent text-start" style="color:#ef4444;">
                    <i class="bi bi-box-arrow-left"></i> Sair
                </button>
            </form>
        </div>
    </nav>

    <div id="main-wrapper">
        <header class="topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="topbar-btn d-md-none" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <span class="topbar-title">@yield('title', 'Painel')</span>
            </div>

            <div class="topbar-actions">
                {{-- Busca Global --}}
                <div class="global-search-wrapper d-none d-md-block" style="position:relative;">
                    <div style="position:relative;">
                        <i class="bi bi-search" style="position:absolute;left:0.75rem;top:50%;transform:translateY(-50%);color:var(--text-tertiary);font-size:0.8rem;"></i>
                        <input type="text" id="globalSearch" class="form-control" placeholder="Buscar OS, cliente, NF..."
                               style="padding-left:2.2rem;height:36px;width:240px;font-size:0.78rem;border-radius:var(--radius-sm);"
                               autocomplete="off">
                    </div>
                    <div id="searchResults" style="position:absolute;top:calc(100% + 6px);right:0;width:360px;background:var(--surface);border:1px solid var(--border);border-radius:12px;box-shadow:0 20px 60px rgba(0,0,0,0.15);z-index:999;display:none;overflow:hidden;">
                        <div id="searchList" style="max-height:350px;overflow-y:auto;"></div>
                    </div>
                </div>

                <div class="notif-wrapper">
                    <div class="topbar-btn" id="notifBell" onclick="toggleNotif()">
                        <i class="bi bi-bell"></i>
                        <span class="notif-count" id="notifCount">0</span>
                    </div>
                    <div class="notif-dropdown" id="notifDropdown">
                        <div class="notif-header">
                            <h6><i class="bi bi-bell me-1"></i> Notificações</h6>
                            <span id="notifTotal" style="font-size:0.68rem;color:var(--text-tertiary);font-weight:600;"></span>
                        </div>
                        <div class="notif-list" id="notifList">
                            <div class="notif-empty">Carregando...</div>
                        </div>
                    </div>
                </div>
                <div class="user-menu-wrapper d-none d-sm-block" style="position:relative;">
                    <div class="user-pill" onclick="toggleUserMenu()" style="cursor:pointer;">
                        <div>
                            <div class="user-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                            <div class="user-role">Gestor</div>
                        </div>
                        <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</div>
                        <i class="bi bi-chevron-down" style="font-size:0.6rem;color:var(--text-tertiary);margin-left:2px;"></i>
                    </div>
                    <div class="user-dropdown" id="userDropdown">
                        <a href="{{ route('ajuda') }}" class="user-dropdown-item">
                            <i class="bi bi-question-circle"></i> Ajuda
                        </a>
                        <a href="{{ route('configuracoes.index') }}" class="user-dropdown-item">
                            <i class="bi bi-sliders"></i> Configurações
                        </a>
                        <div style="border-top:1px solid var(--border);margin:4px 0;"></div>
                        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="user-dropdown-item logout-item">
                                <i class="bi bi-box-arrow-left"></i> Sair do Sistema
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="main-content">
            @if(session('success'))
                <div class="alert alert-success alert-float d-flex align-items-center" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <div class="flex-grow-1">{{ session('success') }}</div>
                    <button type="button" class="btn-close btn-close-sm ms-2" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-float d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    <div class="flex-grow-1">{{ session('error') }}</div>
                    <button type="button" class="btn-close btn-close-sm ms-2" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- Modal de Confirmação --}}
    <div class="modal fade" id="modalConfirm" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0" style="border-radius:var(--radius);box-shadow:var(--shadow-lg)">
                <div class="modal-body text-center p-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" id="modalConfirmIcon" style="width:48px;height:48px;background:#fef2f2">
                        <i class="bi bi-exclamation-triangle-fill text-danger"></i>
                    </div>
                    <h6 class="fw-700 mb-1" id="modalConfirmTitle">Confirmar ação?</h6>
                    <p class="text-muted text-xs mb-0" id="modalConfirmMsg">Você tem certeza?</p>
                </div>
                <div class="modal-footer border-0 justify-content-center pb-4 pt-0 gap-2">
                    <button type="button" class="btn btn-light px-4 btn-sm" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary px-4 btn-sm" id="modalConfirmBtn">Confirmar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (() => {
        // Sidebar toggle
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggle = document.getElementById('sidebarToggle');
        const toggleSidebar = () => { sidebar.classList.toggle('active'); overlay.classList.toggle('active'); };
        if (toggle) toggle.addEventListener('click', toggleSidebar);
        if (overlay) overlay.addEventListener('click', toggleSidebar);

        // Auto-dismiss alerts
        document.querySelectorAll('.alert-float').forEach(el => {
            setTimeout(() => {
                el.style.transition = 'opacity 0.4s, transform 0.4s';
                el.style.opacity = '0';
                el.style.transform = 'translateX(30px)';
                setTimeout(() => el.remove(), 400);
            }, 4000);
        });

        // Modal confirm
        const modalEl = document.getElementById('modalConfirm');
        if (modalEl) {
            const modal = new bootstrap.Modal(modalEl);
            let form = null;
            document.addEventListener('click', e => {
                const btn = e.target.closest('[data-confirm]');
                if (!btn) return;
                e.preventDefault();
                form = btn.closest('form');

                // Título e mensagem
                document.getElementById('modalConfirmTitle').textContent = btn.dataset.confirmTitle || 'Confirmar ação?';
                document.getElementById('modalConfirmMsg').textContent = btn.dataset.confirm;

                // Texto e estilo do botão (customizável)
                const confirmBtn = document.getElementById('modalConfirmBtn');
                const btnText = btn.dataset.confirmBtn || 'Confirmar';
                const btnClass = btn.dataset.confirmBtnClass || 'btn-primary';

                confirmBtn.textContent = btnText;
                confirmBtn.className = `btn ${btnClass} px-4 btn-sm`;

                // Ícone (danger para exclusão, primary para ações normais)
                const iconEl = document.getElementById('modalConfirmIcon');
                if (btnClass.includes('danger')) {
                    iconEl.style.background = '#fef2f2';
                    iconEl.querySelector('i').className = 'bi bi-exclamation-triangle-fill text-danger';
                } else if (btnClass.includes('success')) {
                    iconEl.style.background = '#f0fdf4';
                    iconEl.querySelector('i').className = 'bi bi-check-circle-fill text-success';
                } else {
                    iconEl.style.background = '#eff6ff';
                    iconEl.querySelector('i').className = 'bi bi-info-circle-fill text-primary';
                }

                modal.show();
            });
            document.getElementById('modalConfirmBtn').addEventListener('click', () => { if (form) form.submit(); modal.hide(); });
        }

        // CNPJ Mask
        document.querySelectorAll('[data-mask="cnpj"], .mask-cnpj').forEach(input => {
            input.addEventListener('input', function() {
                let v = this.value.replace(/\D/g, '').substring(0, 14);
                if (v.length > 12) v = v.replace(/^(\d{2})(\d{3})(\d{3})(\d{4})(\d{0,2})/, '$1.$2.$3/$4-$5');
                else if (v.length > 8) v = v.replace(/^(\d{2})(\d{3})(\d{3})(\d{0,4})/, '$1.$2.$3/$4');
                else if (v.length > 5) v = v.replace(/^(\d{2})(\d{3})(\d{0,3})/, '$1.$2.$3');
                else if (v.length > 2) v = v.replace(/^(\d{2})(\d{0,3})/, '$1.$2');
                this.value = v;
            });
        });

        // Money Mask (data-mask="money")
        document.querySelectorAll('[data-mask="money"]').forEach(input => {
            const hidden = document.getElementById(input.dataset.target);
            const fmt = n => n.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const parse = s => { let c = s.replace(/[^\d,.-]/g, ''); if (c.includes(',')) c = c.replace(/\./g, '').replace(',', '.'); return parseFloat(c) || 0; };
            input.addEventListener('input', function() {
                let v = this.value.replace(/[^\d,]/g, ''); const p = v.split(',');
                if (p.length > 2) v = p[0] + ',' + p.slice(1).join('');
                if (p.length === 2 && p[1].length > 2) v = p[0] + ',' + p[1].substring(0, 2);
                this.value = v; if (hidden) hidden.value = parse(v).toFixed(2);
            });
            input.addEventListener('blur', function() { const n = parse(this.value); if (n > 0) { this.value = fmt(n); if (hidden) hidden.value = n.toFixed(2); } });
            input.addEventListener('focus', function() { const n = parse(this.value); if (n > 0) this.value = n.toFixed(2).replace('.', ','); });
            if (hidden && hidden.value && parseFloat(hidden.value) > 0) input.value = fmt(parseFloat(hidden.value));
        });

        // Money Mask (.mask-money)
        document.querySelectorAll('.mask-money').forEach(input => {
            if (input.dataset.mask === 'money') return;
            const hidden = input.closest('.input-group')?.querySelector('input[type="hidden"]') || document.getElementById('valor');
            input.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, ''); let f = (parseFloat(value) / 100); if (isNaN(f)) f = 0;
                e.target.value = f.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                if (hidden) hidden.value = f.toFixed(2);
            });
        });

        // Table Search
        document.querySelectorAll('[data-search-table]').forEach(input => {
            const tbl = input.dataset.searchTable;
            input.addEventListener('input', function() {
                const t = this.value.toLowerCase(); let count = 0;
                document.querySelectorAll('#' + tbl + ' tbody tr').forEach(row => {
                    if (row.querySelector('td[colspan]')) return;
                    const match = row.textContent.toLowerCase().includes(t);
                    row.style.display = match ? '' : 'none'; if (match) count++;
                });
                const c = document.getElementById(tbl + '-count'); if (c) c.textContent = count;
            });
        });
    })();
    </script>
    {{-- Busca Global --}}
    <script>
    (function() {
        const input = document.getElementById('globalSearch');
        const results = document.getElementById('searchResults');
        const list = document.getElementById('searchList');
        if (!input) return;

        let timeout;
        input.addEventListener('input', function() {
            clearTimeout(timeout);
            const q = this.value.trim();
            if (q.length < 2) { results.style.display = 'none'; return; }

            timeout = setTimeout(() => {
                fetch('{{ route("api.busca_global") }}?q=' + encodeURIComponent(q))
                    .then(r => r.json())
                    .then(data => {
                        if (data.length === 0) {
                            list.innerHTML = '<div style="padding:1.5rem;text-align:center;font-size:0.78rem;color:var(--text-tertiary);">Nenhum resultado</div>';
                        } else {
                            list.innerHTML = data.map(r => `
                                <a href="${r.url}" style="display:flex;align-items:center;gap:0.75rem;padding:0.65rem 1rem;border-bottom:1px solid rgba(0,0,0,0.03);text-decoration:none;color:inherit;transition:background 0.15s;">
                                    <div style="width:32px;height:32px;border-radius:8px;background:var(--bg);display:flex;align-items:center;justify-content:center;color:var(--accent);font-size:0.85rem;flex-shrink:0;">
                                        <i class="bi bi-${r.icone}"></i>
                                    </div>
                                    <div style="flex:1;min-width:0;">
                                        <div style="font-size:0.78rem;font-weight:600;color:var(--text-primary);">${r.titulo}</div>
                                        <div style="font-size:0.68rem;color:var(--text-tertiary);">${r.detalhe}</div>
                                    </div>
                                    <span style="font-size:0.62rem;font-weight:700;padding:2px 8px;border-radius:4px;background:var(--bg);color:var(--text-tertiary);">${r.tipo}</span>
                                </a>
                            `).join('');
                        }
                        results.style.display = 'block';
                    });
            }, 300);
        });

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.global-search-wrapper')) {
                results.style.display = 'none';
            }
        });

        input.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') { results.style.display = 'none'; this.blur(); }
        });
    })();
    </script>

    {{-- Notificacoes --}}
    <script>
    function toggleUserMenu() {
        document.getElementById('userDropdown').classList.toggle('open');
    }
    document.addEventListener('click', function(e) {
        const w = document.querySelector('.user-menu-wrapper');
        if (w && !w.contains(e.target)) {
            document.getElementById('userDropdown').classList.remove('open');
        }
    });

    function toggleNotif() {
        const dd = document.getElementById('notifDropdown');
        dd.classList.toggle('open');
    }

    // Fechar ao clicar fora
    document.addEventListener('click', function(e) {
        const wrapper = document.querySelector('.notif-wrapper');
        if (wrapper && !wrapper.contains(e.target)) {
            document.getElementById('notifDropdown').classList.remove('open');
        }
    });

    function carregarNotificacoes() {
        fetch('{{ route("notificacoes.listar") }}')
            .then(r => r.json())
            .then(data => {
                const countEl = document.getElementById('notifCount');
                const totalEl = document.getElementById('notifTotal');
                const listEl = document.getElementById('notifList');

                // Atualiza contador
                if (data.total > 0) {
                    countEl.textContent = data.total > 99 ? '99+' : data.total;
                    countEl.classList.add('show');
                } else {
                    countEl.classList.remove('show');
                }
                totalEl.textContent = data.total + ' alertas';

                // Renderiza lista
                if (data.notificacoes.length === 0) {
                    listEl.innerHTML = `
                        <div class="notif-empty">
                            <i class="bi bi-check-circle" style="font-size:1.5rem;color:#10b981;display:block;margin-bottom:0.5rem;"></i>
                            Tudo em dia! Nenhum alerta.
                        </div>`;
                    return;
                }

                let html = '';
                data.notificacoes.forEach(n => {
                    html += `
                        <a href="${n.link}" class="notif-item">
                            <div class="notif-icon ${n.tipo}">
                                <i class="bi bi-${n.icone}"></i>
                            </div>
                            <div style="flex:1;min-width:0;">
                                <div class="notif-title">${n.titulo}</div>
                                <div class="notif-detail">${n.detalhe} &middot; ${n.tempo}</div>
                            </div>
                            ${n.valor ? `<div class="notif-valor">${n.valor}</div>` : ''}
                        </a>`;
                });
                listEl.innerHTML = html;
            })
            .catch(() => {
                document.getElementById('notifList').innerHTML =
                    '<div class="notif-empty">Erro ao carregar notificações</div>';
            });
    }

    // Carrega ao abrir a página e a cada 5 minutos
    document.addEventListener('DOMContentLoaded', carregarNotificacoes);
    setInterval(carregarNotificacoes, 300000);
    </script>

    @stack('scripts')
</body>
</html>
