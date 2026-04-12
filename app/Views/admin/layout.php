<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Admin') ?> — Homelink IoT</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css" crossorigin="anonymous">
    <?php
    $adminOverrides = ROOTPATH . 'assets/css/admin-overrides.css';
    $adminOverridesV = is_file($adminOverrides) ? (string) filemtime($adminOverrides) : '1';
    ?>
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/admin-overrides.css?v=' . $adminOverridesV), 'attr') ?>">
</head>
<body class="theme-dark">
<div class="page">
    <aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <h1 class="navbar-brand navbar-brand-autodark">
                <a href="<?= url_to('admin.dashboard') ?>">Homelink IoT</a>
            </h1>
            <div class="collapse navbar-collapse" id="sidebar-menu">
                <ul class="navbar-nav pt-lg-3">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url_to('admin.dashboard') ?>">
                            <span class="nav-link-title">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url_to('admin.devices') ?>">
                            <span class="nav-link-title">Devices</span>
                        </a>
                    </li>
                    <li class="nav-item mt-3">
                        <a class="nav-link" href="<?= base_url('/') ?>">
                            <span class="nav-link-title text-secondary">← Site home</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url_to('logout') ?>">
                            <span class="nav-link-title text-secondary">Log out</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </aside>
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title"><?= esc($title ?? '') ?></h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-body">
            <div class="container-xl">
                <?php if (session('message') !== null) : ?>
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <?= esc(session('message')) ?>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                <?php endif ?>
                <?php if (session('error') !== null) : ?>
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <?= esc(session('error')) ?>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                <?php endif ?>
                <?php
                $flashErrors = session('errors');
                if (is_array($flashErrors) && $flashErrors !== []) :
                    ?>
                    <div class="alert alert-danger" role="alert">
                        <div class="d-flex">
                            <div>
                                <h4 class="alert-title">Validation</h4>
                                <ul class="mb-0">
                                    <?php foreach ($flashErrors as $field => $msg) : ?>
                                        <?php if (is_array($msg)) : ?>
                                            <?php foreach ($msg as $m) : ?>
                                                <li><?= esc((string) $m) ?></li>
                                            <?php endforeach ?>
                                        <?php else : ?>
                                            <li><strong><?= esc((string) $field) ?>:</strong> <?= esc((string) $msg) ?></li>
                                        <?php endif ?>
                                    <?php endforeach ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endif ?>

                <?= $this->renderSection('main') ?>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js" crossorigin="anonymous"></script>
</body>
</html>
