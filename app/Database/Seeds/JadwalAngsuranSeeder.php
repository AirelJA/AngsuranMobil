<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class JadwalAngsuranSeeder extends Seeder
{
    public function run()
    {
        $kontrakNo = 'AGR00001';
        $angsuran = 12907000;
        $tanggal = new \DateTime('2024-01-25');

        for ($i = 1; $i <= 12; $i++) {
            $data = [
                'KONTRAK_NO' => $kontrakNo,
                'ANGSURAN_KE' => $i,
                'ANGSURAN_PER_BULAN' => $angsuran,
                'TANGGAL_JATUH_TEMPO' => $tanggal->format('Y-m-d')
            ];

            $this->db->table('JADWAL_ANGSURAN')->insert($data);
            $tanggal->modify('+1 month');
        }
    }
}
