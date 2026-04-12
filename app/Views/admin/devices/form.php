<?= $this->extend('admin/layout') ?>

<?= $this->section('main') ?>

<?php
use App\Models\DeviceModel;
use CodeIgniter\I18n\Time;

$isEdit = $device !== null;
$lastSeenValue = '';
if ($isEdit && $device->last_seen_at !== null) {
    $ls = $device->last_seen_at;
    $lastSeenValue = $ls instanceof Time ? $ls->format('Y-m-d H:i:s') : (string) $ls;
}
?>

<div class="card">
    <div class="card-body">
        <form action="<?= esc($action) ?>" method="post" novalidate>
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label required" for="name">Name</label>
                <input type="text" class="form-control" id="name" name="name" maxlength="120" required
                       value="<?= esc(old('name', $isEdit ? $device->name : '')) ?>"
                       pattern="[A-Za-z0-9 \-'\.,]+"
                       title="Letters, digits, space, hyphen, apostrophe, period, comma only">
            </div>

            <div class="mb-3">
                <label class="form-label required" for="hardware_id">Hardware ID (EUI-48 MAC)</label>
                <input type="text" class="form-control font-mono-tight" id="hardware_id" name="hardware_id" maxlength="64" required
                       value="<?= esc(old('hardware_id', $isEdit ? $device->hardware_id : '')) ?>"
                    <?= $isEdit ? 'readonly' : '' ?>
                       pattern="[0-9A-Fa-f]{2}(:[0-9A-Fa-f]{2}){5}"
                       title="Format AA:BB:CC:DD:EE:FF (hex pairs)">
                <?php if ($isEdit) : ?>
                    <small class="form-hint">Hardware ID cannot be changed after creation.</small>
                <?php endif ?>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label required" for="device_type">Device type</label>
                    <select class="form-select" id="device_type" name="device_type" required>
                        <?php foreach (DeviceModel::DEVICE_TYPES as $t) : ?>
                            <option value="<?= esc($t) ?>" <?= old('device_type', $isEdit ? $device->device_type : '') === $t ? 'selected' : '' ?>><?= esc($t) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label required" for="status">Status</label>
                    <select class="form-select" id="status" name="status" required>
                        <?php foreach (DeviceModel::STATUSES as $s) : ?>
                            <option value="<?= esc($s) ?>" <?= old('status', $isEdit ? $device->status : 'online') === $s ? 'selected' : '' ?>><?= esc($s) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label required" for="firmware_version">Firmware version</label>
                <input type="text" class="form-control font-mono-tight" id="firmware_version" name="firmware_version" maxlength="32" required
                       value="<?= esc(old('firmware_version', $isEdit ? $device->firmware_version : '1.0.0')) ?>"
                       pattern="(0|[1-9]\d*)\.(0|[1-9]\d*)\.(0|[1-9]\d*)"
                       title="Semantic version e.g. 1.0.0 (digits only)">
            </div>

            <div class="mb-3">
                <label class="form-label required" for="location_label">Location</label>
                <input type="text" class="form-control" id="location_label" name="location_label" maxlength="255" required
                       value="<?= esc(old('location_label', $isEdit ? $device->location_label : '')) ?>"
                       pattern="[A-Za-z0-9 \/,\.-]+"
                       title="Letters, digits, space, slash, hyphen, comma, period only">
            </div>

            <div class="mb-3">
                <label class="form-label" for="last_seen_at">Last seen (optional)</label>
                <input type="text" class="form-control font-mono-tight" id="last_seen_at" name="last_seen_at" placeholder="YYYY-MM-DD HH:MM:SS"
                       value="<?= esc(old('last_seen_at', $lastSeenValue)) ?>"
                       title="YYYY-MM-DD HH:MM:SS or leave empty">
            </div>

            <div class="mb-3">
                <label class="form-label" for="notes">Notes</label>
                <textarea class="form-control" id="notes" name="notes" rows="3" maxlength="4000"><?= esc(old('notes', $isEdit ? (string) $device->notes : '')) ?></textarea>
            </div>

            <div class="form-footer d-flex flex-wrap align-items-center gap-2">
                <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save' : 'Create' ?></button>
                <a href="<?= url_to('admin.devices') ?>" class="btn btn-outline-secondary">Back to devices</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
