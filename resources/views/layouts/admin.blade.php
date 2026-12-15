<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PPA BIB Interview')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/css/app.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="/images/logo-ppa-sidebar.jpeg" alt="Logo PT Putra Perkasa Abadi">
            <div class="brand-text"><strong>PT PUTRA PERKASA ABADI</strong><span>Site BIB</span></div>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-grid-fill"></i><span class="nav-label">Dashboard</span></a>
            <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-text-fill"></i><span class="nav-label">Laporan Hasil Interview</span></a>
            <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}"><i class="bi bi-gear-fill"></i><span class="nav-label">Pengaturan Akun</span></a>
            <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal"><i class="bi bi-box-arrow-right"></i><span class="nav-label">Logout</span></a>
        </nav>
    </aside>
    <main class="main-panel" id="mainPanel">
        <header class="topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-light mobile-toggle" id="sidebarToggle" type="button"><i class="bi bi-list fs-4"></i></button>
                <button class="btn btn-light d-none d-lg-inline" id="collapseSidebar" type="button"><i class="bi bi-list fs-5"></i></button>
                <span class="topbar-title d-none d-sm-inline">HC - RECRUITMENT</span>
            </div>
            <div class="dropdown">
                <button class="btn d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                    @if(auth()->user()->avatar)
                        <img src="{{ asset('storage/'.auth()->user()->avatar) }}" class="rounded-circle" width="38" height="38" style="object-fit:cover">
                    @else
                        <span class="rounded-circle bg-danger text-white d-grid place-items-center" style="width:38px;height:38px">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span>
                    @endif
                    <span class="d-none d-md-inline text-start"><strong class="d-block">{{ auth()->user()->name }}</strong><small class="text-muted">Administrator</small></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('admin.settings') }}">Pengaturan Akun</a></li>
                    <li><button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#logoutModal">Logout</button></li>
                </ul>
            </div>
        </header>
        <div class="content @yield('content-class')">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @yield('content')
        </div>
    </main>
</div>
<div class="modal fade" id="logoutModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Konfirmasi Logout</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">Apakah Anda yakin ingin keluar dari aplikasi?</div>
            <div class="modal-footer"><button class="btn btn-light" data-bs-dismiss="modal">Batal</button><form action="{{ route('logout') }}" method="POST">@csrf<button class="btn btn-primary-ppa">Ya, Logout</button></form></div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('collapseSidebar')?.addEventListener('click',()=>{document.getElementById('sidebar').classList.toggle('collapsed');document.getElementById('mainPanel').classList.toggle('expanded')});
document.getElementById('sidebarToggle')?.addEventListener('click',()=>document.getElementById('sidebar').classList.toggle('open'));
</script>
@yield('scripts')
</body>
</html>
