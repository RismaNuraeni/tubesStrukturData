<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/">
        <div class="sidebar-brand-icon mr-2">
            <i class="fas fa-leaf"></i>
        </div>
        <div class="sidebar-brand-text mx-2">TeaChain</div>
    </a>

    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item <?= uri_string() === '' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('/') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Manajemen Data</div>

    <!-- Queue -->
    <li class="nav-item <?= str_starts_with(uri_string(), 'queue') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('queue') ?>">
            <i class="fas fa-fw fa-inbox"></i>
            <span>Antrean Transaksi</span>
        </a>
    </li>

    <!-- Chain -->
    <li class="nav-item <?= str_starts_with(uri_string(), 'chain') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('chain') ?>">
            <i class="fas fa-fw fa-link"></i>
            <span>Rantai Blok</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Utilitas</div>

    <!-- Verifikasi -->
    <li class="nav-item <?= str_starts_with(uri_string(), 'verify') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('verify') ?>">
            <i class="fas fa-fw fa-shield-alt"></i>
            <span>Verifikasi Rantai</span>
        </a>
    </li>

    <!-- Search -->
    <li class="nav-item <?= str_starts_with(uri_string(), 'search') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('search') ?>">
            <i class="fas fa-fw fa-search"></i>
            <span>Lacak Produk Teh</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

    <!-- Info Box -->
    <div class="mx-3 my-3 p-3" style="background:rgba(255,255,255,.1); border-radius:8px;">
        <p class="text-white mb-1" style="font-size:.8rem; font-weight:700;">🍃 TeaChain</p>
        <p class="text-white-50 mb-0" style="font-size:.72rem;">
            Sistem Traceability Rantai Pasok Teh — Tugas Besar Struktur Data 2026
        </p>
    </div>

</ul>