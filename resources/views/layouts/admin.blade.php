<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Sleepy Panda' }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="{{ asset('assets/css/sleepypanda.css') }}" rel="stylesheet">
</head>
<body>
    <div class="container-fluid py-3">
        <div class="app-shell">
            <!-- Topbar -->
            <div class="topbar d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-sm text-white" type="button" id="btnSidebar">

                        <i class="bi bi-list fs-5"></i>
                    </button>

                    <div class="brand">
                        <img src="{{ asset('assets/images/logo.png') }}" alt="Sleepy Panda">
                        <span>Sleepy Panda</span>
                    </div>
                </div>

                <div class="search d-none d-md-block">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text sp-addon"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" placeholder="Search">
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="avatar"></span>
                    <div class="small">
                        Halo, <span class="fw-semibold">Anthony</span>
                    </div>

                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-light border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Body -->
            <div class="d-flex">
                <aside class="sidebar" id="sidebar">
                    <div class="title">Admin Site</div>
                    <nav class="nav-sp">
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2"></i>
                            <span class="nav-text">Dashboard</span>
                        </a>

                        <a href="{{ route('admin.journal') }}" class="{{ request()->routeIs('admin.journal') ? 'active' : '' }}">
                            <i class="bi bi-journal-text"></i>
                            <span class="nav-text">Jurnal</span>
                        </a>

                        <a href="{{ route('admin.insomnia') }}" class="{{ request()->routeIs('admin.insomnia') ? 'active' : '' }}">
                            <i class="bi bi-bar-chart"></i>
                            <span class="nav-text">Report</span>
                        </a>

                        <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">
                            <i class="bi bi-database"></i>
                            <span class="nav-text">Database User</span>
                        </a>

                        <a href="#" class="disabled">
                            <i class="bi bi-arrow-repeat"></i>
                            <span class="nav-text">Update Data</span>
                        </a>

                        <a href="#" class="disabled">
                            <i class="bi bi-key"></i>
                            <span class="nav-text">Reset Password</span>
                        </a>
                    </nav>

                </aside>

                <main class="content flex-fill">
                    @yield('content')
                </main>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
        const btn = document.getElementById('btnSidebar');
        const sidebar = document.getElementById('sidebar');
        const KEY = 'spSidebarCollapsed';

        if (!btn || !sidebar) return;

        // restore state (desktop)
        if (localStorage.getItem(KEY) === '1') {
            document.body.classList.add('sp-sidebar-collapsed');
        }

        btn.addEventListener('click', () => {
            // Desktop: collapse jadi icon-only
            if (window.innerWidth >= 992) {
            document.body.classList.toggle('sp-sidebar-collapsed');
            localStorage.setItem(KEY, document.body.classList.contains('sp-sidebar-collapsed') ? '1' : '0');
            return;
            }

            // Mobile: show/hide
            document.body.classList.toggle('sp-sidebar-open');
        });

        // tutup sidebar mobile kalau klik di luar
        document.addEventListener('click', (e) => {
            if (window.innerWidth >= 992) return;
            if (!document.body.classList.contains('sp-sidebar-open')) return;
            if (sidebar.contains(e.target) || btn.contains(e.target)) return;
            document.body.classList.remove('sp-sidebar-open');
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 992) document.body.classList.remove('sp-sidebar-open');
        });
        })();
    </script>

    @stack('scripts')
</body>
</html>
