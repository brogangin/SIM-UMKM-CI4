<?php

namespace App\Models;

use CodeIgniter\Model;

class UmkmProgramModel extends Model
{
    protected $table            = 'umkm_program';
    protected $primaryKey       = ['umkm_id', 'program_id'];
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'umkm_id',
        'program_id',
        'dosen_id',
        'tanggal_bergabung',
        'status'
    ];

    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'umkm_id'           => 'required|integer',
        'program_id'        => 'required|integer',
        'dosen_id'          => 'required|integer',
        'tanggal_bergabung' => 'permit_empty|valid_date',
        'status'            => 'in_list[terdaftar,aktif,selesai]'
    ];

    protected $validationMessages = [
        'umkm_id' => [
            'required' => 'UMKM ID harus diisi',
            'integer'  => 'UMKM ID harus berupa angka'
        ],
        'program_id' => [
            'required' => 'Program ID harus diisi',
            'integer'  => 'Program ID harus berupa angka'
        ],
        'dosen_id' => [
            'required' => 'Dosen ID harus diisi',
            'integer'  => 'Dosen ID harus berupa angka'
        ],
        'tanggal_bergabung' => [
            'valid_date' => 'Format tanggal bergabung tidak valid'
        ],
        'status' => [
            'in_list' => 'Status harus: terdaftar, aktif, atau selesai'
        ]
    ];

    // Get programs by UMKM
    public function getProgramsByUmkm($umkmId)
    {
        return $this->where('umkm_id', $umkmId)->findAll();
    }

    // Get UMKMs by program
    public function getUmkmsByProgram($programId)
    {
        return $this->where('program_id', $programId)->findAll();
    }

    // Get relationships by lecturer
    public function getByDosen($dosenId)
    {
        return $this->where('dosen_id', $dosenId)->findAll();
    }

    // Get relationships by status
    public function getByStatus($status)
    {
        return $this->where('status', $status)->findAll();
    }

    // Get detailed relationship info
    public function getWithDetails($umkmId = null, $programId = null)
    {
        $builder = $this->db->table($this->table);
        $builder->select('umkm_program.*, umkm.nama_usaha, program_binaan.nama_program, users.nama as nama_dosen, pemilik.nama as nama_pemilik');
        $builder->join('umkm', 'umkm.umkm_id = umkm_program.umkm_id');
        $builder->join('program_binaan', 'program_binaan.program_id = umkm_program.program_id');
        $builder->join('users', 'users.user_id = umkm_program.dosen_id');
        $builder->join('users as pemilik', 'pemilik.user_id = umkm.pemilik_id');
        
        if ($umkmId) {
            $builder->where('umkm_program.umkm_id', $umkmId);
        }
        
        if ($programId) {
            $builder->where('umkm_program.program_id', $programId);
        }
        
        return $builder->get()->getResultArray();
    }

    // Register UMKM to program
    public function registerUmkmToProgram($umkmId, $programId, $dosenId, $tanggalBergabung = null)
    {
        // Check if already registered
        $existing = $this->where([
            'umkm_id'    => $umkmId,
            'program_id' => $programId
        ])->first();

        if ($existing) {
            return false; // Already registered
        }

        $data = [
            'umkm_id'           => $umkmId,
            'program_id'        => $programId,
            'dosen_id'          => $dosenId,
            'tanggal_bergabung' => $tanggalBergabung ?: date('Y-m-d'),
            'status'            => 'terdaftar'
        ];

        return $this->insert($data);
    }

    // Update status
    public function updateStatus($umkmId, $programId, $status)
    {
        if (!in_array($status, ['terdaftar', 'aktif', 'selesai'])) {
            return false;
        }

        return $this->where([
            'umkm_id'    => $umkmId,
            'program_id' => $programId
        ])->set('status', $status)->update();
    }

    // Get statistics
    public function getStatistics()
    {
        $stats = [];
        
        // Count by status
        $stats['terdaftar'] = $this->where('status', 'terdaftar')->countAllResults();
        $stats['aktif'] = $this->where('status', 'aktif')->countAllResults();
        $stats['selesai'] = $this->where('status', 'selesai')->countAllResults();
        $stats['total'] = $this->countAll();
        
        return $stats;
    }

    // Get active relationships by UMKM
    public function getActiveByUmkm($umkmId)
    {
        return $this->where('umkm_id', $umkmId)
                   ->whereIn('status', ['terdaftar', 'aktif'])
                   ->findAll();
    }

    // Get active relationships by program
    public function getActiveByProgram($programId)
    {
        return $this->where('program_id', $programId)
                   ->whereIn('status', ['terdaftar', 'aktif'])
                   ->findAll();
    }

    // Remove UMKM from program
    public function removeUmkmFromProgram($umkmId, $programId)
    {
        return $this->where([
            'umkm_id'    => $umkmId,
            'program_id' => $programId
        ])->delete();
    }

    // Get program completion rate
    public function getCompletionRate($programId)
    {
        $total = $this->where('program_id', $programId)->countAllResults();
        $completed = $this->where('program_id', $programId)
                         ->where('status', 'selesai')
                         ->countAllResults();
        
        if ($total == 0) {
            return 0;
        }
        
        return round(($completed / $total) * 100, 2);
    }

    // Get UMKM program history
    public function getUmkmHistory($umkmId)
    {
        return $this->where('umkm_id', $umkmId)
                   ->orderBy('tanggal_bergabung', 'DESC')
                   ->findAll();
    }
}