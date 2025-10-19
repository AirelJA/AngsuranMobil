<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KontrakSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'KONTRAK_NO'   => 'AGR00001',
            'CLIENT_NAME'  => 'SUGUS',
            'OTR'          => 240000000
        ];

        $this->db->table('KONTRAK')->insert($data);
    }
}
