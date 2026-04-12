<?= $this->extend('admin/layout') ?>

<?= $this->section('main') ?>

<?php
/** @var string $sortBy */
/** @var string $sortDir */
$sortBy  = $sortBy ?? 'name';
$sortDir = $sortDir ?? 'asc';
$devicesIndex = url_to('admin.devices');
$sortUrl = static function (string $column) use ($devicesIndex, $sortBy, $sortDir): string {
    $nextDir = ($sortBy === $column && $sortDir === 'asc') ? 'desc' : 'asc';

    return $devicesIndex . '?' . http_build_query(['sort' => $column, 'dir' => $nextDir]);
};
$sortIndicator = static function (string $column) use ($sortBy, $sortDir): string {
    if ($sortBy !== $column) {
        return '';
    }

    return $sortDir === 'asc' ? ' ↑' : ' ↓';
};
?>

<div class="d-flex align-items-center mb-3">
    <a href="<?= url_to('admin.devices.new') ?>" class="btn btn-primary ms-auto">Add device</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table table-striped">
            <thead>
            <tr>
                <th>
                    <a href="<?= esc($sortUrl('name'), 'attr') ?>" class="text-reset text-decoration-none table-sort">Name<?= esc($sortIndicator('name')) ?></a>
                </th>
                <th>
                    <a href="<?= esc($sortUrl('hardware_id'), 'attr') ?>" class="text-reset text-decoration-none table-sort">Hardware ID<?= esc($sortIndicator('hardware_id')) ?></a>
                </th>
                <th>
                    <a href="<?= esc($sortUrl('device_type'), 'attr') ?>" class="text-reset text-decoration-none table-sort">Type<?= esc($sortIndicator('device_type')) ?></a>
                </th>
                <th>
                    <a href="<?= esc($sortUrl('status'), 'attr') ?>" class="text-reset text-decoration-none table-sort">Status<?= esc($sortIndicator('status')) ?></a>
                </th>
                <th>
                    <a href="<?= esc($sortUrl('firmware_version'), 'attr') ?>" class="text-reset text-decoration-none table-sort">Firmware<?= esc($sortIndicator('firmware_version')) ?></a>
                </th>
                <th>
                    <a href="<?= esc($sortUrl('location_label'), 'attr') ?>" class="text-reset text-decoration-none table-sort">Location<?= esc($sortIndicator('location_label')) ?></a>
                </th>
                <th class="w-1"></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($devices as $d) : ?>
                <?php
                $statusClass = match ($d->status) {
                    'online'          => 'device-status-badge device-status-online',
                    'offline'         => 'device-status-badge device-status-offline',
                    'maintenance'     => 'device-status-badge device-status-maintenance',
                    'decommissioned'  => 'device-status-badge device-status-decommissioned',
                    default           => 'device-status-badge device-status-default',
                };
                ?>
                <tr>
                    <td><?= esc($d->name) ?></td>
                    <td class="font-mono-tight"><?= esc($d->hardware_id) ?></td>
                    <td><?= esc($d->device_type) ?></td>
                    <td>
                        <span class="<?= esc($statusClass) ?>"><?= esc($d->status) ?></span>
                    </td>
                    <td class="font-mono-tight"><?= esc($d->firmware_version) ?></td>
                    <td><?= esc($d->location_label) ?></td>
                    <td class="text-end td-device-actions">
                        <div class="device-actions">
                            <a class="btn btn-sm btn-outline-primary btn-device-action" href="<?= url_to('admin.devices.edit', $d->id) ?>">Edit</a>
                            <form action="<?= url_to('admin.devices.delete', $d->id) ?>" method="post" class="d-inline m-0" onsubmit="return confirm('Delete this device?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger btn-device-action">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
