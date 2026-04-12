<?= $this->extend('admin/layout') ?>

<?= $this->section('main') ?>

<div class="row row-deck row-cards">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">Total devices</div>
                <div class="h1 mb-0"><?= esc((string) $totalDevices) ?></div>
            </div>
        </div>
    </div>
    <?php foreach ($statusCounts as $status => $count) : ?>
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="subheader"><?= esc(ucfirst(str_replace('_', ' ', $status))) ?></div>
                    <div class="h1 mb-0"><?= esc((string) $count) ?></div>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</div>

<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">Quick actions</h3>
    </div>
    <div class="card-body">
        <a href="<?= url_to('admin.devices') ?>" class="btn btn-primary">Manage devices</a>
        <a href="<?= url_to('admin.devices.new') ?>" class="btn btn-outline-primary">Add device</a>
    </div>
</div>

<?= $this->endSection() ?>
