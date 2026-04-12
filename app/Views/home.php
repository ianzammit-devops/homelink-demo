<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homelink — IoT hardware</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,600;0,9..40,700;1,9..40,400&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <?php
    $homeCss = ROOTPATH . 'assets/css/home.css';
    $homeCssV = is_file($homeCss) ? (string) filemtime($homeCss) : '1';
    ?>
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/home.css?v=' . $homeCssV), 'attr') ?>">
</head>
<body>
    <div class="wrap">
        <header>
            <div class="logo">Home<span>link</span></div>
            <nav class="nav-links">
                <a href="<?= base_url('/') ?>" class="secondary">Products</a>
                <?php if (auth()->loggedIn()) : ?>
                    <a href="<?= url_to('admin.dashboard') ?>">Admin Home</a>
                <?php else : ?>
                    <a href="<?= url_to('login') ?>">Sign in</a>
                <?php endif ?>
            </nav>
        </header>

        <section aria-labelledby="catalog-heading">
            <h1 id="catalog-heading">Hardware that stays connected In Production</h1>
            <p class="lede">
                Explore our IoT lineup—sensors, gateways, cameras, and actuators built for reliable field deployment.
                Demo catalog uses one product photo for every card.
            </p>

            <div class="grid">
                <?php foreach ($products as $p) : ?>
                    <article class="card">
                        <img src="<?= esc($p['image'], 'attr') ?>" width="480" height="320" alt="" loading="lazy"
                             referrerpolicy="no-referrer">
                        <div class="card-body">
                            <span class="badge"><?= esc($p['badge']) ?></span>
                            <h2><?= esc($p['name']) ?></h2>
                            <p><?= esc($p['tagline']) ?></p>
                        </div>
                    </article>
                <?php endforeach ?>
            </div>
        </section>

        <footer>
            &copy; <?= esc(date('Y')) ?> - Homelink IoT Demo
        </footer>
    </div>
</body>
</html>
