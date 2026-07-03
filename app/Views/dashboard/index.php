<?= $this->extend('layout/v_template') ?>
<?= $this->section('content') ?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-leaf text-success mr-2"></i> Dashboard TeaChain
    </h1>
    <div>
        <a href="<?= base_url('queue') ?>" class="btn btn-sm btn-primary shadow-sm mr-2">
            <i class="fas fa-plus fa-sm mr-1"></i> Tambah Transaksi
        </a>
        <a href="<?= base_url('verify') ?>" class="btn btn-sm btn-outline-secondary shadow-sm">
            <i class="fas fa-shield-alt fa-sm mr-1"></i> Verifikasi Rantai
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="row">

    <!-- Total Blok -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Blok
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $chain_length ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-link fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaksi di Queue -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Transaksi di Queue
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $queue_size ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-inbox fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Transaksi -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Transaksi
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= array_sum(array_map(fn($b) => count($b['transactions']), $chain)) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exchange-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Rantai -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-<?= $validation['valid'] ? 'success' : 'danger' ?> shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-<?= $validation['valid'] ? 'success' : 'danger' ?> text-uppercase mb-1">
                            Status Rantai
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?= $validation['valid'] ? '✅ VALID' : '⚠️ RUSAK' ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shield-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Content Row -->
<div class="row">

    <!-- 3 Blok Terakhir -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-link mr-2"></i> 3 Blok Terakhir
                </h6>
                <a href="<?= base_url('chain') ?>" class="btn btn-sm btn-outline-primary">
                    Lihat Semua →
                </a>
            </div>
            <div class="card-body p-0">
                <?php $recent = array_slice(array_reverse($chain), 0, 3); ?>
                <?php if (count($recent) === 0): ?>
                    <div class="text-center py-5 text-gray-400">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <p>Belum ada blok. Tambah transaksi dan commit ke blok.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Blok</th>
                                    <th>Timestamp</th>
                                    <th>Hash</th>
                                    <th>Tx</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent as $block): ?>
                                    <tr>
                                        <td>
                                            <?php if ($block['index'] === 0): ?>
                                                <span class="badge badge-warning">GENESIS</span>
                                            <?php else: ?>
                                                <span class="font-weight-bold">#<?= $block['index'] ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><small><?= $block['timestamp'] ?></small></td>
                                        <td>
                                            <span class="hash-text text-primary">
                                                <?= substr($block['hash'], 0, 20) ?>...
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-success">
                                                <?= count($block['transactions']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="<?= base_url('chain/block/' . $block['index']) ?>"
                                               class="btn btn-xs btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Panel Kanan -->
    <div class="col-lg-4 mb-4">

        <!-- Status Validasi -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-shield-alt mr-2"></i> Status Integritas
                </h6>
            </div>
            <div class="card-body">
                <?php if ($validation['valid']): ?>
                    <div class="text-center py-2">
                        <i class="fas fa-check-circle fa-3x text-success mb-2"></i>
                        <p class="font-weight-bold text-success mb-1">Rantai Valid</p>
                        <small class="text-muted">Semua blok tidak termodifikasi</small>
                    </div>
                <?php else: ?>
                    <div class="text-center py-2">
                        <i class="fas fa-exclamation-triangle fa-3x text-danger mb-2"></i>
                        <p class="font-weight-bold text-danger mb-1">Rantai Rusak!</p>
                        <small class="text-muted">
                            Terdeteksi pada Blok #<?= $validation['broken_at'] ?>
                        </small>
                        <div class="mt-2">
                            <a href="<?= base_url('verify') ?>" class="btn btn-sm btn-danger">
                                <i class="fas fa-search mr-1"></i> Periksa
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-bolt mr-2"></i> Aksi Cepat
                </h6>
            </div>
            <div class="card-body">
                <a href="<?= base_url('queue') ?>" class="btn btn-primary btn-block mb-2">
                    <i class="fas fa-plus mr-2"></i> Tambah Transaksi
                </a>
                <form method="post" action="<?= base_url('queue/commit') ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-success btn-block mb-2"
                        <?= $queue_size === 0 ? 'disabled' : '' ?>>
                        <i class="fas fa-cube mr-2"></i>
                        Commit Queue ke Blok
                        <?php if ($queue_size > 0): ?>
                            <span class="badge badge-light ml-1"><?= $queue_size ?></span>
                        <?php endif; ?>
                    </button>
                </form>
                <a href="<?= base_url('search') ?>" class="btn btn-outline-primary btn-block">
                    <i class="fas fa-search mr-2"></i> Lacak Produk Teh
                </a>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>