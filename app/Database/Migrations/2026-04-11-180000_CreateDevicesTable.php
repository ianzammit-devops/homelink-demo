<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDevicesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'constraint'     => 20,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
            ],
            'hardware_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 64,
            ],
            'device_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 32,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 24,
            ],
            'firmware_version' => [
                'type'       => 'VARCHAR',
                'constraint' => 32,
            ],
            'location_label' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'last_seen_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('hardware_id');
        $this->forge->createTable('devices');
    }

    public function down(): void
    {
        $this->forge->dropTable('devices');
    }
}
