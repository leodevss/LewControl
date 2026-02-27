<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LewControl - Logística & Serviços</title>

    <!-- Fonte Inter (Google Fonts) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Custom CSS -->
    <link href="{{ asset('css/modern.css') }}" rel="stylesheet">
</head>
<body>

    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-grid-1x2-fill text-primary"></i>
            <span>LewControl</span>
        </div>

        <div class="nav flex-column">
            <a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="text-muted small fw-bold px-4 mt-3 mb-2 text-uppercase" style="font-size: 0.7rem;">Operacional</div>

            <a href="{{ url('/ordens-servico') }}" class="nav-link {{ request()->is('ordens-servico*') ? 'active' : '' }}">
                <i class="bi bi-tools"></i> Ordens de Serviço
            </a>
            <a href="{{ route('viagens.index') }}" class="nav-link {{ request()->is('viagens*') ? 'active' : '' }}">
                <i class="bi bi-truck"></i> Viagens & Rotas
            </a>

            <div class="text-muted small fw-bold px-4 mt-3 mb-2 text-uppercase" style="font-size: 0.7rem;">Cadastros</div>

            <a href="{{ url('/clientes') }}" class="nav-link {{ request()->is('clientes*') ? 'active' : '' }}">
                <i class="bi bi-buildings"></i> Clientes
            </a>
            <a href="{{ url('/empenhos') }}" class="nav-link {{ request()->is('empenhos*') ? 'active' : '' }}">
                <i class="bi bi-wallet2"></i> Empenhos
            </a>
            <a href="{{ url('/rotas') }}" class="nav-link {{ request()->is('rotas*') ? 'active' : '' }}">
                <i class="bi bi-map"></i> Rotas
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Topbar simples -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0 fw-bold text-dark">@yield('title', 'Dashboard')</h4>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small">Bem-vindo ao sistema</span>
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                    <i class="bi bi-person-fill"></i>
                </div>
            </div>
        </div>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4"><i class="bi bi-check-circle me-2"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm mb-4"><i class="bi bi-exclamation-circle me-2"></i> {{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
