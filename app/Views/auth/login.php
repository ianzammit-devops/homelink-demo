<?= $this->extend(config('Auth')->views['layout']) ?>

<?= $this->section('title') ?><?= lang('Auth.login') ?><?= $this->endSection() ?>

<?= $this->section('main') ?>

<div class="text-center mb-4">
    <a href="<?= base_url('/') ?>" class="auth-login-brand h2 mb-0 text-decoration-none">Homelink IoT</a>
</div>

<div class="card card-md border-0 shadow-lg auth-login-card">
    <div class="card-header">
        <h2 class="card-title"><?= lang('Auth.login') ?></h2>
    </div>
    <div class="card-body">
        <?php if (session('error') !== null) : ?>
            <div class="alert alert-danger alert-dismissible" role="alert">
                <?= esc(session('error')) ?>
                <a class="btn-close" data-bs-dismiss="alert" aria-label="Close"></a>
            </div>
        <?php elseif (session('errors') !== null) : ?>
            <div class="alert alert-danger alert-dismissible" role="alert">
                <?php if (is_array(session('errors'))) : ?>
                    <?php foreach (session('errors') as $error) : ?>
                        <?= esc($error) ?><br>
                    <?php endforeach ?>
                <?php else : ?>
                    <?= esc(session('errors')) ?>
                <?php endif ?>
                <a class="btn-close" data-bs-dismiss="alert" aria-label="Close"></a>
            </div>
        <?php endif ?>

        <?php if (session('message') !== null) : ?>
            <div class="alert alert-success alert-dismissible" role="alert">
                <?= esc(session('message')) ?>
                <a class="btn-close" data-bs-dismiss="alert" aria-label="Close"></a>
            </div>
        <?php endif ?>

        <form action="<?= url_to('login') ?>" method="post" autocomplete="off">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label required" for="login-email"><?= lang('Auth.email') ?></label>
                <input type="email" class="form-control" id="login-email" name="email" inputmode="email" autocomplete="email"
                       placeholder="<?= esc(lang('Auth.email')) ?>" value="<?= old('email') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label required" for="login-password"><?= lang('Auth.password') ?></label>
                <input type="password" class="form-control" id="login-password" name="password" inputmode="text" autocomplete="current-password"
                       placeholder="<?= esc(lang('Auth.password')) ?>" required>
            </div>

            <?php if (setting('Auth.sessionConfig')['allowRemembering']) : ?>
                <div class="mb-3">
                    <label class="form-check">
                        <input type="checkbox" name="remember" class="form-check-input"<?= old('remember') ? ' checked' : '' ?>>
                        <span class="form-check-label"><?= lang('Auth.rememberMe') ?></span>
                    </label>
                </div>
            <?php endif ?>

            <div class="form-footer">
                <button type="submit" class="btn btn-primary w-100"><?= lang('Auth.login') ?></button>
            </div>

            <?php if (setting('Auth.allowMagicLinkLogins')) : ?>
                <p class="text-center text-secondary mt-3 mb-0"><?= lang('Auth.forgotPassword') ?>
                    <a href="<?= url_to('magic-link') ?>"><?= lang('Auth.useMagicLink') ?></a></p>
            <?php endif ?>

            <?php if (setting('Auth.allowRegistration')) : ?>
                <p class="text-center text-secondary mt-2 mb-0"><?= lang('Auth.needAccount') ?>
                    <a href="<?= url_to('register') ?>"><?= lang('Auth.register') ?></a></p>
            <?php endif ?>
        </form>
    </div>
    <div class="card-footer">
        <div class="row g-2 align-items-center">
            <div class="col text-center">
                <a href="<?= base_url('/') ?>" class="btn btn-link link-secondary px-0">← Site home</a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
