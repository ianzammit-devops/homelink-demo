<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DeviceModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class Devices extends BaseController
{
    /** @var list<string> */
    private const POST_FIELDS = [
        'name',
        'hardware_id',
        'device_type',
        'status',
        'firmware_version',
        'location_label',
        'last_seen_at',
        'notes',
    ];

    public function index(): string
    {
        $deviceModel = model(DeviceModel::class);

        $sort = (string) $this->request->getGet('sort');
        $dir  = strtolower((string) $this->request->getGet('dir'));
        if (! array_key_exists($sort, DeviceModel::ADMIN_SORT_COLUMNS)) {
            $sort = 'name';
        }
        $dir = $dir === 'desc' ? 'DESC' : 'ASC';

        return view('admin/devices/index', [
            'title'   => 'Devices',
            'devices' => $deviceModel->getDevicesForAdmin($sort, $dir),
            'sortBy'  => $sort,
            'sortDir' => strtolower($dir),
        ]);
    }

    public function newForm(): string
    {
        return view('admin/devices/form', [
            'title'  => 'Add device',
            'device' => null,
            'action' => url_to('admin.devices.create'),
        ]);
    }

    public function create(): RedirectResponse
    {
        $deviceModel = model(DeviceModel::class);
        $data        = $this->request->getPost(self::POST_FIELDS);

        if (! $deviceModel->createDevice($data)) {
            return redirect()->back()->withInput()->with('errors', $deviceModel->errors());
        }

        return redirect()->route('admin.devices')->with('message', 'Device created.');
    }

    public function edit(int $id): string|ResponseInterface
    {
        if ($id <= 0) {
            return $this->response->setStatusCode(404);
        }

        $deviceModel = model(DeviceModel::class);
        $device      = $deviceModel->findDevice($id);

        if ($device === null) {
            return $this->response->setStatusCode(404);
        }

        return view('admin/devices/form', [
            'title'  => 'Edit device',
            'device' => $device,
            'action' => url_to('admin.devices.update', $id),
        ]);
    }

    public function update(int $id): RedirectResponse|ResponseInterface
    {
        if ($id <= 0) {
            return $this->response->setStatusCode(404);
        }

        $deviceModel = model(DeviceModel::class);

        if ($deviceModel->findDevice($id) === null) {
            return $this->response->setStatusCode(404);
        }

        $data = $this->request->getPost(self::POST_FIELDS);

        if (! $deviceModel->updateDevice($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $deviceModel->errors());
        }

        return redirect()->route('admin.devices.edit', [$id])->with('message', 'Device updated.');
    }

    public function delete(int $id): RedirectResponse|ResponseInterface
    {
        if ($id <= 0) {
            return $this->response->setStatusCode(404);
        }

        $deviceModel = model(DeviceModel::class);

        if ($deviceModel->findDevice($id) === null) {
            return $this->response->setStatusCode(404);
        }

        if (! $deviceModel->deleteDevice($id)) {
            return redirect()->route('admin.devices')->with('error', 'Could not delete device.');
        }

        return redirect()->route('admin.devices')->with('message', 'Device deleted.');
    }
}
