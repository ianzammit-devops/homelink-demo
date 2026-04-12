<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->renderSection('title') ?> — Homelink IoT</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css" crossorigin="anonymous">
    <?php
    $adminOverrides = ROOTPATH . 'assets/css/admin-overrides.css';
    $adminOverridesV = is_file($adminOverrides) ? (string) filemtime($adminOverrides) : '1';
    ?>
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/admin-overrides.css?v=' . $adminOverridesV), 'attr') ?>">
</head>
<body class="auth-login">
<div class="page page-center">
    <div class="container container-tight py-4">
        <?= $this->renderSection('main') ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js" crossorigin="anonymous"></script>
</body>
</html>
