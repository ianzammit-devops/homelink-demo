<?php

declare(strict_types=1);

namespace App\Models;

use App\Entities\Device;
use CodeIgniter\Model;

/**
 * Device persistence and validation.
 *
 * Character whitelists (regex_match) are intentional for security hardening.
 */
class DeviceModel extends Model
{
    protected $table            = 'devices';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = Device::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name',
        'hardware_id',
        'device_type',
        'status',
        'firmware_version',
        'location_label',
        'last_seen_at',
        'notes',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /** @var list<string> */
    public const DEVICE_TYPES = ['sensor', 'gateway', 'actuator', 'camera'];

    /** @var list<string> */
    public const STATUSES = ['online', 'offline', 'maintenance', 'decommissioned'];

    /**
     * @return array<string, array<string, list<string>|string>|string>
     */
    protected function rulesForInsert(): array
    {
        $types  = implode(',', self::DEVICE_TYPES);
        $status = implode(',', self::STATUSES);

        return [
            'name' => [
                'label' => 'Device name',
                'rules' => [
                    'required',
                    'max_length[120]',
                    'regex_match[/\A[A-Za-z0-9 \-\'\.,]+\z/]',
                ],
            ],
            'hardware_id' => [
                'label' => 'Hardware ID',
                'rules' => [
                    'required',
                    'regex_match[/\A[0-9A-Fa-f]{2}(:[0-9A-Fa-f]{2}){5}\z/]',
                    'is_unique[devices.hardware_id]',
                ],
            ],
            'device_type' => [
                'label' => 'Device type',
                'rules' => [
                    'required',
                    'regex_match[/\A[a-z_]+\z/]',
                    "in_list[{$types}]",
                ],
            ],
            'status' => [
                'label' => 'Status',
                'rules' => [
                    'required',
                    'regex_match[/\A[a-z_]+\z/]',
                    "in_list[{$status}]",
                ],
            ],
            'firmware_version' => [
                'label' => 'Firmware version',
                'rules' => [
                    'required',
                    'max_length[32]',
                    'regex_match[/\A(0|[1-9]\d*)\.(0|[1-9]\d*)\.(0|[1-9]\d*)\z/]',
                ],
            ],
            'location_label' => [
                'label' => 'Location',
                'rules' => [
                    'required',
                    'max_length[255]',
                    'regex_match[/\A[A-Za-z0-9 \/,\.-]+\z/]',
                ],
            ],
            'last_seen_at' => [
                'label' => 'Last seen',
                'rules' => [
                    'permit_empty',
                    'regex_match[/\A\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}\z/]',
                    'valid_date[Y-m-d H:i:s]',
                ],
            ],
            'notes' => [
                'label' => 'Notes',
                'rules' => [
                    'permit_empty',
                    'max_length[4000]',
                    'regex_match[/\A[\x20-\x7E\r\n]*\z/]',
                ],
            ],
        ];
    }

    /**
     * @return array<string, array<string, list<string>|string>|string>
     */
    protected function rulesForUpdate(int $id): array
    {
        $types  = implode(',', self::DEVICE_TYPES);
        $status = implode(',', self::STATUSES);

        return [
            'id' => [
                'label' => 'ID',
                'rules' => ['required', 'is_natural_no_zero'],
            ],
            'name' => [
                'label' => 'Device name',
                'rules' => [
                    'required',
                    'max_length[120]',
                    'regex_match[/\A[A-Za-z0-9 \-\'\.,]+\z/]',
                ],
            ],
            'hardware_id' => [
                'label' => 'Hardware ID',
                'rules' => [
                    'required',
                    'regex_match[/\A[0-9A-Fa-f]{2}(:[0-9A-Fa-f]{2}){5}\z/]',
                    "is_unique[devices.hardware_id,id,{$id}]",
                ],
            ],
            'device_type' => [
                'label' => 'Device type',
                'rules' => [
                    'required',
                    'regex_match[/\A[a-z_]+\z/]',
                    "in_list[{$types}]",
                ],
            ],
            'status' => [
                'label' => 'Status',
                'rules' => [
                    'required',
                    'regex_match[/\A[a-z_]+\z/]',
                    "in_list[{$status}]",
                ],
            ],
            'firmware_version' => [
                'label' => 'Firmware version',
                'rules' => [
                    'required',
                    'max_length[32]',
                    'regex_match[/\A(0|[1-9]\d*)\.(0|[1-9]\d*)\.(0|[1-9]\d*)\z/]',
                ],
            ],
            'location_label' => [
                'label' => 'Location',
                'rules' => [
                    'required',
                    'max_length[255]',
                    'regex_match[/\A[A-Za-z0-9 \/,\.-]+\z/]',
                ],
            ],
            'last_seen_at' => [
                'label' => 'Last seen',
                'rules' => [
                    'permit_empty',
                    'regex_match[/\A\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}\z/]',
                    'valid_date[Y-m-d H:i:s]',
                ],
            ],
            'notes' => [
                'label' => 'Notes',
                'rules' => [
                    'permit_empty',
                    'max_length[4000]',
                    'regex_match[/\A[\x20-\x7E\r\n]*\z/]',
                ],
            ],
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    protected function validationMessages(): array
    {
        return [
            'name' => [
                'regex_match' => 'Name may only contain letters, digits, spaces, hyphen, apostrophe, period, and comma.',
            ],
            'hardware_id' => [
                'regex_match' => 'Hardware ID must be a MAC address (EUI-48) like AA:BB:CC:DD:EE:FF.',
                'is_unique'   => 'This hardware ID is already registered.',
            ],
            'device_type' => [
                'regex_match' => 'Device type must be lowercase letters and underscores only.',
                'in_list'     => 'Device type must be one of the allowed values.',
            ],
            'status' => [
                'regex_match' => 'Status must be lowercase letters and underscores only.',
                'in_list'     => 'Status must be one of the allowed values.',
            ],
            'firmware_version' => [
                'regex_match' => 'Firmware must be semantic version major.minor.patch using digits only (e.g. 1.0.0).',
            ],
            'location_label' => [
                'regex_match' => 'Location may only contain letters, digits, space, slash, hyphen, comma, and period.',
            ],
            'last_seen_at' => [
                'regex_match' => 'Last seen must be empty or exactly YYYY-MM-DD HH:MM:SS.',
                'valid_date'  => 'Last seen is not a valid date/time.',
            ],
            'notes' => [
                'regex_match' => 'Notes may only contain printable ASCII characters and newlines.',
            ],
        ];
    }

    /** @var array<string, string> map request ?sort= key → DB column */
    public const ADMIN_SORT_COLUMNS = [
        'name'             => 'name',
        'hardware_id'      => 'hardware_id',
        'device_type'      => 'device_type',
        'status'           => 'status',
        'firmware_version' => 'firmware_version',
        'location_label'   => 'location_label',
    ];

    /**
     * @return list<Device>
     */
    public function getDevicesForAdmin(string $sortBy = 'name', string $direction = 'ASC'): array
    {
        $column = self::ADMIN_SORT_COLUMNS[$sortBy] ?? 'name';
        $dir    = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';

        return $this->orderBy($column, $dir)->findAll();
    }

    public function findDevice(int $id): ?Device
    {
        $row = $this->find($id);

        return $row instanceof Device ? $row : null;
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    protected function normalizeDeviceInput(array $data): array
    {
        foreach (['last_seen_at', 'notes'] as $key) {
            if (array_key_exists($key, $data) && $data[$key] === '') {
                $data[$key] = null;
            }
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function createDevice(array $data): bool
    {
        $data = $this->normalizeDeviceInput($data);

        $this->setValidationRules($this->rulesForInsert());
        $this->setValidationMessages($this->validationMessages());

        return $this->insert($data) !== false;
    }

    /**
     * @param array<string, mixed> $data Must not include id; id is passed separately for rules.
     */
    public function updateDevice(int $id, array $data): bool
    {
        $data         = $this->normalizeDeviceInput($data);
        $payload      = $data;
        $payload['id'] = $id;

        $this->setValidationRules($this->rulesForUpdate($id));
        $this->setValidationMessages($this->validationMessages());

        return $this->update($id, $payload);
    }

    public function deleteDevice(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }

        return $this->delete($id);
    }

    /**
     * @return array<string, int> status => count
     */
    public function countDevicesByStatus(): array
    {
        $out = array_fill_keys(self::STATUSES, 0);

        $rows = $this->db->table($this->table)
            ->select('status, COUNT(*) AS c', false)
            ->groupBy('status')
            ->get()
            ->getResultArray();

        foreach ($rows as $row) {
            $status = (string) $row['status'];
            if (isset($out[$status])) {
                $out[$status] = (int) $row['c'];
            }
        }

        return $out;
    }

    public function countAllDevices(): int
    {
        return (int) $this->db->table($this->table)->countAllResults();
    }
}
