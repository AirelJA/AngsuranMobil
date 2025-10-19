<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Kontrak extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'KONTRAK_NO' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => false,
            ],
            'CLIENT_NAME' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => false,
            ],
            'OTR' => [
                'type' => 'BIGINT',
                'null' => false,
            ],
        ]);
        $this->forge->addKey('KONTRAK_NO', true); // Primary key
        $this->forge->createTable('KONTRAK');
    }

    public function down()
    {
        $this->forge->dropTable('KONTRAK');
    }
}
