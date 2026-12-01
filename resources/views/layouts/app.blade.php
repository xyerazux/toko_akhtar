<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f7f4">
    <title>@yield('title', 'Toko Produk') — Toko Kecil</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('products.index') }}" class="brand-lockup"><span class="brand-emoji">🧺</span><span class="brand-name">toko kecil<span>.</span></span></a>
        <div class="sidebar-label">MENU</div>
        <nav class="sidebar-nav">
            <a href="{{ route('products.index') }}" class="nav-link-custom {{ request()->routeIs('products.index', 'home') ? 'active' : '' }}"><i class="bi bi-grid"></i><span>Ringkasan</span></a>
            <a href="{{ route('products.index') }}" class="nav-link-custom"><i class="bi bi-list-ul"></i><span>Daftar produk</span><span class="nav-count">{{ \App\Models\Product::count() }}</span></a>
            <a href="{{ route('products.create') }}" class="nav-link-custom {{ request()->routeIs('products.create') ? 'active' : '' }}"><i class="bi bi-plus-lg"></i><span>Tambah produk</span></a>
        </nav>
        <div class="sidebar-bottom">
            <div class="profile-mini"><div class="avatar">A</div><div><strong>Administrator</strong><small>Pengelola toko</small></div></div>
        </div>
    </aside>

    <main class="main-area">
        <header class="topbar">
            <button class="sidebar-toggle d-lg-none" id="sidebarToggle" aria-label="Buka navigasi"><i class="bi bi-list"></i></button>
            <div class="breadcrumb-line"><span>Ruang kerja</span><span class="crumb-slash">/</span><strong>@yield('eyebrow', 'Ringkasan')</strong></div>
            <div class="topbar-right"><span class="today-label">{{ now()->translatedFormat('l, d F Y') }}</span><span class="top-avatar">A</span></div>
        </header>

        <div class="page-content">
            @if (session('success'))
                <div class="success-message" role="status"><i class="bi bi-check-circle"></i><span>{{ session('success') }}</span><button type="button" data-bs-dismiss="alert" aria-label="Tutup" onclick="this.parentElement.remove()">×</button></div>
            @endif
            @yield('content')
            <footer class="page-footer"><span>© {{ date('Y') }} Toko Kecil</span><span>Pengelolaan produk</span></footer>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebar');
    document.getElementById('sidebarToggle')?.addEventListener('click', () => sidebar.classList.toggle('show'));
    document.addEventListener('click', (event) => {
        if (window.innerWidth < 992 && sidebar.classList.contains('show') && !sidebar.contains(event.target) && !event.target.closest('#sidebarToggle')) sidebar.classList.remove('show');
    });
</script>
@stack('scripts')
</body>
</html>
