<?php

declare(strict_types=1);

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * @property int|null    $id
 * @property string      $name
 * @property string      $hardware_id
 * @property string      $device_type
 * @property string      $status
 * @property string      $firmware_version
 * @property string      $location_label
 * @property string|null $last_seen_at
 * @property string|null $notes
 * @property string|null $created_at
 * @property string|null $updated_at
 */
class Device extends Entity
{
    protected $casts = [
        'id'         => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'last_seen_at' => 'datetime',
    ];
}
