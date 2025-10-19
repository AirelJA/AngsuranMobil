<?php namespace App\Models;

use CodeIgniter\Model;

class kontrak_model extends Model
{
    protected $table = 'KONTRAK';
    protected $primaryKey = 'KONTRAK_NO';
    protected $allowedFields = ['KONTRAK_NO','CLIENT_NAME','OTR'];
    public $returnType = 'array';
    public $useTimestamps = false;
}