<?php

namespace App\Models;

use CodeIgniter\Model;

class ProgramBinaanModel extends Model
{
    protected $table            = 'program_binaan';
    protected $primaryKey       = 'program_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_program',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'dosen_id'
    ];

    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'nama_program'    => 'required|max_length[200]',
        'dosen_id'        => 'required|integer',
        'tanggal_mulai'   => 'permit_empty|valid_date',
        'tanggal_selesai' => 'permit_empty|valid_date',
        'status'          => 'in_list[persiapan,berlangsung,selesai]'
    ];

    protected $validationMessages = [
        'nama_program' => [
            'required'   => 'Nama program harus diisi',
            'max_length' => 'Nama program maksimal 200 karakter'
        ],
        'dosen_id' => [
            'required' => 'Dosen penanggung jawab harus dipilih',
            'integer'  => 'Dosen ID harus berupa angka'
        ],
        'tanggal_mulai' => [
            'valid_date' => 'Format tanggal mulai tidak valid'
        ],
        'tanggal_selesai' => [
            'valid_date' => 'Format tanggal selesai tidak valid'
        ],
        'status' => [
            'in_list' => 'Status harus: persiapan, berlangsung, atau selesai'
        ]
    ];


    // Get programs by status
    public function getByStatus($status)
    {
        return $this->where('status', $status)->findAll();
    }

    // Get programs with lecturer info
    public function getWithDosen($programId = null)
    {
        $builder = $this->db->table($this->table);
        $builder->select('program_binaan.*, users.nama as nama_dosen, users.email');
        $builder->join('users', 'users.user_id = program_binaan.dosen_id');
        $builder->where('users.role', 'dosen');

        if ($programId) {
            $builder->where('program_binaan.program_id', $programId);
            return $builder->get()->getRowArray();
        }

        return $builder->get()->getResultArray();
    }

    // Get active programs
    public function getActivePrograms()
    {
        return $this->whereIn('status', ['persiapan', 'berlangsung'])
            ->orderBy('tanggal_mulai', 'ASC')
            ->findAll();
    }

    // Get program statistics
    public function getStatistics()
    {
        $stats = [];

        // Count by status
        $stats['persiapan'] = $this->where('status', 'persiapan')->countAllResults();
        $stats['berlangsung'] = $this->where('status', 'berlangsung')->countAllResults();
        $stats['selesai'] = $this->where('status', 'selesai')->countAllResults();
        $stats['total'] = $this->countAll();

        return $stats;
    }

    // Update program status
    public function updateStatus($programId, $status)
    {
        if (!in_array($status, ['persiapan', 'berlangsung', 'selesai'])) {
            return false;
        }

        return $this->update($programId, ['status' => $status]);
    }

    // Get programs by dosen
    public function getByDosen($dosenId)
    {
        return $this->where('dosen_id', $dosenId)
            ->orderBy('tanggal_mulai', 'DESC')
            ->findAll();
    }

    // Get program by dosen and ID
    public function getByDosenAndId($dosenId, $programId)
    {
        return $this->where('dosen_id', $dosenId)
            ->where('program_id', $programId)
            ->first();
    }

    // Get programs by UMKM (simplified - return all programs for now)
    public function getProgramsByUmkm($umkmId)
    {
        try {
            $builder = $this->db->table($this->table);
            $builder->select('program_binaan.*, users.nama as nama_dosen, umkm_program.tanggal_bergabung, umkm_program.status as status_umkm_program');
            $builder->join('umkm_program', 'umkm_program.program_id = program_binaan.program_id');
            $builder->join('users', 'users.user_id = program_binaan.dosen_id');
            $builder->where('umkm_program.umkm_id', $umkmId);
            $builder->orderBy('program_binaan.tanggal_mulai', 'DESC');
            return $builder->get()->getResultArray();
        } catch (\Exception $e) {
            log_message('error', 'ProgramBinaanModel::getProgramsByUmkm error: ' . $e->getMessage());
            return [];
        }
    }

    // Get program by UMKM and ID (simplified)
    public function getProgramByUmkmAndId($umkmId, $programId)
    {
        // For now, just get the program by ID
        try {
            $builder = $this->db->table($this->table);
            $builder->select('program_binaan.*, users.nama as nama_dosen');
            $builder->join('users', 'users.user_id = program_binaan.dosen_id');
            $builder->where('program_binaan.program_id', $programId);

            return $builder->get()->getRowArray();
        } catch (\Exception $e) {
            log_message('error', 'ProgramBinaanModel::getProgramByUmkmAndId error: ' . $e->getMessage());
            return null;
        }
    }
}
