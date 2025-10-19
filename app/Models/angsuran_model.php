<?php namespace App\Models;

use CodeIgniter\Model;

class angsuran_model extends Model
{
    protected $table = 'JADWAL_ANGSURAN';
    protected $primaryKey = 'id';
    protected $allowedFields = ['KONTRAK_NO','ANGSURAN_KE','ANGSURAN_PER_BULAN','TANGGAL_JATUH_TEMPO'];
    public $returnType = 'array';
    public $useTimestamps = false;
}
