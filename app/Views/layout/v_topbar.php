<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

    <!-- Sidebar Toggle (Mobile) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Page Title -->
    <span class="font-weight-bold text-gray-800 d-none d-sm-inline">
        <?= esc($title ?? 'TeaChain') ?>
    </span>

    <ul class="navbar-nav ml-auto">

        <li class="nav-item mx-1">
            <a class="btn btn-sm btn-outline-success mt-2" href="<?= base_url('queue') ?>">
                <i class="fas fa-plus mr-1"></i> Tambah Transaksi
            </a>
        </li>

        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- Reset Button -->
        <li class="nav-item">
            <form method="post" action="<?= base_url('chain/reset') ?>"
                onsubmit="return confirm('Reset semua data? Tindakan ini tidak dapat dibatalkan.')">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-danger mt-2">
                    <i class="fas fa-redo-alt mr-1"></i> Reset
                </button>
            </form>
        </li>

    </ul>
</nav>