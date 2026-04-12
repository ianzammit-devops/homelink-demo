<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DeviceModel;
class Dashboard extends BaseController
{
    public function index(): string
    {
        $deviceModel = model(DeviceModel::class);

        $data = [
            'title'        => 'Admin dashboard',
            'totalDevices' => $deviceModel->countAllDevices(),
            'statusCounts' => $deviceModel->countDevicesByStatus(),
        ];

        return view('admin/dashboard', $data);
    }
}
