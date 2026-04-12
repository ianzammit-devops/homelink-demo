<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use App\Models\DeviceModel;
use CodeIgniter\Database\Seeder;

class DeviceSeeder extends Seeder
{
    public function run(): void
    {
        $model = model(DeviceModel::class);

        $rows = [
            [
                'name'             => 'Lobby Env Sensor',
                'hardware_id'      => 'A0:B1:C2:D3:E4:F5',
                'device_type'      => 'sensor',
                'status'           => 'online',
                'firmware_version' => '2.1.0',
                'location_label'   => 'Building A/Lobby',
                'last_seen_at'     => date('Y-m-d H:i:s'),
                'notes'            => 'Temperature and humidity.',
            ],
            [
                'name'             => 'North Gateway',
                'hardware_id'      => '10:20:30:40:50:60',
                'device_type'      => 'gateway',
                'status'           => 'online',
                'firmware_version' => '1.4.2',
                'location_label'   => 'Building A/Roof',
                'last_seen_at'     => date('Y-m-d H:i:s'),
                'notes'            => '',
            ],
            [
                'name'             => 'Parking Camera',
                'hardware_id'      => 'AA:BB:CC:DD:EE:01',
                'device_type'      => 'camera',
                'status'           => 'maintenance',
                'firmware_version' => '3.0.1',
                'location_label'   => 'Parking/P1',
                'last_seen_at'     => null,
                'notes'            => 'Lens cleaning scheduled.',
            ],
            [
                'name'             => 'HVAC Actuator West',
                'hardware_id'      => 'DE:AD:BE:EF:00:01',
                'device_type'      => 'actuator',
                'status'           => 'offline',
                'firmware_version' => '1.0.3',
                'location_label'   => 'Building B/Wing 2',
                'last_seen_at'     => date('Y-m-d H:i:s', strtotime('-2 days')),
                'notes'            => '',
            ],
            [
                'name'             => 'Lab Multi Sensor',
                'hardware_id'      => '00:11:22:33:44:55',
                'device_type'      => 'sensor',
                'status'           => 'online',
                'firmware_version' => '2.1.0',
                'location_label'   => 'Building C/Lab 3',
                'last_seen_at'     => date('Y-m-d H:i:s'),
                'notes'            => 'CO2 and VOC.',
            ],
            [
                'name'             => 'Perimeter Gateway',
                'hardware_id'      => 'FE:DC:BA:98:76:54',
                'device_type'      => 'gateway',
                'status'           => 'decommissioned',
                'firmware_version' => '1.2.0',
                'location_label'   => 'Fence/North',
                'last_seen_at'     => null,
                'notes'            => 'Replaced Q4.',
            ],
            [
                'name'             => 'Server Room Sensor',
                'hardware_id'      => 'CA:FE:CA:FE:12:34',
                'device_type'      => 'sensor',
                'status'           => 'online',
                'firmware_version' => '2.0.0',
                'location_label'   => 'DC/Rack 4',
                'last_seen_at'     => date('Y-m-d H:i:s'),
                'notes'            => '',
            ],
            [
                'name'             => 'Loading Dock Camera',
                'hardware_id'      => '55:44:33:22:11:00',
                'device_type'      => 'camera',
                'status'           => 'online',
                'firmware_version' => '3.0.1',
                'location_label'   => 'Loading Dock',
                'last_seen_at'     => date('Y-m-d H:i:s'),
                'notes'            => '',
            ],
            [
                'name'             => 'Chiller Actuator',
                'hardware_id'      => '1A:2B:3C:4D:5E:6F',
                'device_type'      => 'actuator',
                'status'           => 'online',
                'firmware_version' => '1.0.3',
                'location_label'   => 'Plant/Chiller 2',
                'last_seen_at'     => date('Y-m-d H:i:s'),
                'notes'            => '',
            ],
            [
                'name'             => 'Reception Gateway',
                'hardware_id'      => 'F0:E1:D2:C3:B4:A5',
                'device_type'      => 'gateway',
                'status'           => 'offline',
                'firmware_version' => '1.4.2',
                'location_label'   => 'Building A/Reception',
                'last_seen_at'     => date('Y-m-d H:i:s', strtotime('-6 hours')),
                'notes'            => 'Power cycle if offline > 24h.',
            ],
        ];

        foreach ($rows as $row) {
            if (! $model->createDevice($row)) {
                log_message('error', 'DeviceSeeder failed: ' . json_encode($model->errors()));

                throw new \RuntimeException('DeviceSeeder validation failed for row: ' . ($row['name'] ?? '?'));
            }
        }
    }
}
