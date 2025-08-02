<?php

namespace App\Models;

use CodeIgniter\Model;

class KehadiranModel extends Model
{
    protected $table            = 'kehadiran';
    protected $primaryKey       = ['pelatihan_id', 'umkm_id'];
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'pelatihan_id',
        'umkm_id',
        'status_hadir'
    ];

    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'pelatihan_id' => 'required|integer',
        'umkm_id'      => 'required|integer',
        'status_hadir' => 'in_list[0,1]'
    ];

    protected $validationMessages = [
        'pelatihan_id' => [
            'required' => 'Pelatihan ID harus diisi',
            'integer'  => 'Pelatihan ID harus berupa angka'
        ],
        'umkm_id' => [
            'required' => 'UMKM ID harus diisi',
            'integer'  => 'UMKM ID harus berupa angka'
        ],
        'status_hadir' => [
            'in_list' => 'Status hadir harus 0 (tidak hadir) atau 1 (hadir)'
        ]
    ];

    // Get attendance by training ID
    public function getByPelatihan($pelatihanId)
    {
        return $this->where('pelatihan_id', $pelatihanId)->findAll();
    }

    // Get attendance by UMKM ID
    public function getByUmkm($umkmId)
    {
        return $this->where('umkm_id', $umkmId)->findAll();
    }

    // Mark attendance
    public function markAttendance($pelatihanId, $umkmId, $status)
    {
        $data = [
            'pelatihan_id' => $pelatihanId,
            'umkm_id'      => $umkmId,
            'status_hadir' => $status
        ];

        // Check if record exists
        $existing = $this->where([
            'pelatihan_id' => $pelatihanId,
            'umkm_id'      => $umkmId
        ])->first();

        if ($existing) {
            return $this->where([
                'pelatihan_id' => $pelatihanId,
                'umkm_id'      => $umkmId
            ])->set('status_hadir', $status)->update();
        } else {
            return $this->insert($data);
        }
    }
}