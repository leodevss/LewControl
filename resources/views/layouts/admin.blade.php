<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LewControl - Sistema de Gestão</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <link href="{{ asset('css/modern.css') }}" rel="stylesheet">

    <style>
        /* CSS de Emergência (caso o modern.css falhe) */
        body { background-color: #f4f6f9; font-family: 'Inter', sans-serif; }
        .sidebar { position: fixed; top: 0; bottom: 0; left: 0; width: 260px; background: #fff; border-right: 1px solid #e9ecef; padding: 20px; z-index: 1000; }
        .sidebar-brand { font-size: 1.25rem; font-weight: 700; color: #0d6efd; margin-bottom: 2rem; display: flex; align-items: center; gap: 10px; }
        .nav-link { color: #6c757d; font-weight: 500; padding: 10px 15px; border-radius: 8px; margin-bottom: 5px; display: flex; align-items: center; gap: 10px; }
        .nav-link:hover, .nav-link.active { background-color: #e9f2ff; color: #0d6efd; }
        .main-content { margin-left: 260px; padding: 30px; }
        @media (max-width: 768px) { .sidebar { transform: translateX(-100%); } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-grid-1x2-fill text-primary"></i>
            <span>LewControl</span>
        </div>

        <div class="nav flex-column">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="text-muted small fw-bold px-4 mt-3 mb-2 text-uppercase" style="font-size: 0.7rem;">Operacional</div>

            <a href="{{ route('os.index') }}" class="nav-link {{ request()->routeIs('os.*') ? 'active' : '' }}">
                <i class="bi bi-tools"></i> Ordens de Serviço
            </a>

            <a href="#" class="nav-link">
                <i class="bi bi-truck"></i> Logística (Rotas)
            </a>

            <div class="text-muted small fw-bold px-4 mt-3 mb-2 text-uppercase" style="font-size: 0.7rem;">Cadastros</div>

            <a href="#" class="nav-link"><i class="bi bi-buildings"></i> Clientes</a>
            <a href="#" class="nav-link"><i class="bi bi-wallet2"></i> Empenhos</a>
        </div>
    </nav>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0 fw-bold text-dark">@yield('title', 'Painel')</h4>
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                    <i class="bi bi-person-fill"></i>
                </div>
            </div>
        </div>

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
