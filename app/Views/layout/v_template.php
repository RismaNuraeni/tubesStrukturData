<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $title ?? 'TeaChain' ?></title>

    <link href="<?= base_url('sb-admin/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('sb-admin/css/sb-admin-2.min.css') ?>" rel="stylesheet">

    <style>
        .bg-gradient-primary {
            background: linear-gradient(180deg, #2d6a4f 10%, #1b4332 100%) !important;
        }
        .btn-primary    { background-color: #2d6a4f !important; border-color: #2d6a4f !important; }
        .btn-primary:hover { background-color: #1b4332 !important; }
        .text-primary   { color: #2d6a4f !important; }
        .border-left-primary { border-left-color: #2d6a4f !important; }
        .border-left-success { border-left-color: #40916c !important; }
        .border-left-warning { border-left-color: #b7791f !important; }
        .border-left-danger  { border-left-color: #dc3545 !important; }

        /* Badge role */
        .badge-petani      { background-color: #2d6a4f; color: #fff; padding: .3rem .6rem; border-radius: 4px; font-size:.75rem; }
        .badge-pabrik      { background-color: #1d4ed8; color: #fff; padding: .3rem .6rem; border-radius: 4px; font-size:.75rem; }
        .badge-distributor { background-color: #b45309; color: #fff; padding: .3rem .6rem; border-radius: 4px; font-size:.75rem; }
        .badge-retailer    { background-color: #7c3aed; color: #fff; padding: .3rem .6rem; border-radius: 4px; font-size:.75rem; }

        /* Hash */
        .hash-text {
            font-family: 'Courier New', monospace;
            font-size: .72rem;
            word-break: break-all;
            cursor: pointer;
            color: #495057;
        }
        .hash-text:hover { opacity: .7; }

        /* Merkle tree */
        .merkle-node { display: flex; flex-direction: column; align-items: center; gap: .3rem; }
        .merkle-hash {
            background: #dbeafe; color: #1e40af;
            font-family: monospace; font-size: .7rem;
            padding: .2rem .45rem; border-radius: 4px;
            white-space: nowrap; cursor: default;
        }
        .merkle-root-node > .merkle-hash { background: #d8f3dc; color: #1b4332; font-weight: 700; }
        .merkle-leaf-node > .merkle-hash { background: #f3f4f6; color: #374151; }
        .merkle-children { display: flex; gap: 1.5rem; margin-top: .3rem; }
        .merkle-canvas   { overflow-x: auto; padding: 1rem 0; }

        /* Timeline */
        .timeline { position: relative; padding-left: 2rem; }
        .timeline::before {
            content: ''; position: absolute;
            left: .6rem; top: 0; bottom: 0;
            width: 2px; background: #e5e7eb;
        }
        .timeline-item { position: relative; padding: .75rem 0 .75rem 1rem; border-bottom: 1px solid #f3f4f6; }
        .timeline-dot {
            position: absolute; left: -1.65rem; top: 1rem;
            width: .9rem; height: .9rem;
            border-radius: 50%; border: 2px solid #fff;
        }
        .dot-petani      { background: #2d6a4f; }
        .dot-pabrik      { background: #1d4ed8; }
        .dot-distributor { background: #b45309; }
        .dot-retailer    { background: #7c3aed; }

        /* Block states */
        .block-invalid { border-left: 4px solid #dc3545 !important; background: #fff5f5; }
        .block-genesis { border-left: 4px solid #b7791f !important; background: #fffbeb; }
        .block-valid   { border-left: 4px solid #2d6a4f !important; }
    </style>
</head>

<body id="page-top">
<div id="wrapper">

    <?= $this->include('layout/v_sidebar') ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <?= $this->include('layout/v_topbar') ?>

            <div class="container-fluid">

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="fas fa-check-circle mr-2"></i>
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('warning')): ?>
                    <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <?= session()->getFlashdata('warning') ?>
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <ul class="mb-0">
                            <?php foreach (session()->getFlashdata('errors') as $err): ?>
                                <li><?= esc($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>

            </div>
        </div>

        <?= $this->include('layout/v_footer') ?>
    </div>
</div>

<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<script src="<?= base_url('sb-admin/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('sb-admin/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('sb-admin/js/sb-admin-2.min.js') ?>"></script>

<script>
    // Auto dismiss alert
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => {
            $(el).fadeOut(400, () => el.remove());
        });
    }, 4000);

    // Klik hash untuk copy
    document.querySelectorAll('.hash-text').forEach(el => {
        el.title = 'Klik untuk copy';
        el.addEventListener('click', () => {
            navigator.clipboard?.writeText(el.textContent.trim()).then(() => {
                const orig = el.textContent;
                el.textContent = '✓ Disalin!';
                setTimeout(() => el.textContent = orig, 1200);
            });
        });
    });
</script>

<?= $this->renderSection('scripts') ?>

</body>
</html>