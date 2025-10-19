<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class JadwalAngsuran extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'KONTRAK_NO' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => false,
            ],
            'ANGSURAN_KE' => [
                'type' => 'INT',
                'null' => false,
            ],
            'ANGSURAN_PER_BULAN' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'null'       => false,
            ],
            'TANGGAL_JATUH_TEMPO' => [
                'type' => 'DATE',
                'null' => false,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('KONTRAK_NO', 'KONTRAK', 'KONTRAK_NO', 'CASCADE', 'CASCADE');
        $this->forge->createTable('JADWAL_ANGSURAN');
    }

    public function down()
    {
        $this->forge->dropTable('JADWAL_ANGSURAN');
    }
}
