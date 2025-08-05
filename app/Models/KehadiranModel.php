<?php

namespace App\Models;

use CodeIgniter\Model;

class KehadiranModel extends Model
{
    protected $table = 'kehadiran';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'pelatihan_id',
        'umkm_id',
        'status_hadir'
    ];

    protected $validationRules = [
        'pelatihan_id' => 'required|integer',
        'umkm_id' => 'required|integer',
        'status_hadir' => 'in_list[0,1,2]'
    ];

    // Get kehadiran by pelatihan & umkm
    public function getByPelatihanUmkm($pelatihanId, $umkmId)
    {
        return $this->where('pelatihan_id', $pelatihanId)
            ->where('umkm_id', $umkmId)
            ->first();
    }
}
