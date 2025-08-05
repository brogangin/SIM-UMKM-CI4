<?php

namespace App\Models;

use CodeIgniter\Model;

class PelatihanModel extends Model
{
    protected $table            = 'pelatihan';
    protected $primaryKey       = 'pelatihan_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'program_id',
        'judul',
        'tanggal',
        'lokasi',
        'materi'
    ];

    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'program_id' => 'required|integer',
        'judul'      => 'required|max_length[200]',
        'tanggal'    => 'permit_empty|valid_date',
        'lokasi'     => 'permit_empty|max_length[200]'
    ];

    protected $validationMessages = [
        'program_id' => [
            'required' => 'Program ID harus diisi',
            'integer'  => 'Program ID harus berupa angka'
        ],
        'judul' => [
            'required'   => 'Judul pelatihan harus diisi',
            'max_length' => 'Judul pelatihan maksimal 200 karakter'
        ],
        'tanggal' => [
            'valid_date' => 'Format tanggal tidak valid'
        ],
        'lokasi' => [
            'max_length' => 'Lokasi maksimal 200 karakter'
        ]
    ];

    // Get training by program ID
    public function getByProgram($programId)
    {
        return $this->where('program_id', $programId)->findAll();
    }

    // Get training with program info
    public function getWithProgram($pelatihanId = null)
    {
        $builder = $this->db->table($this->table);
        $builder->select('pelatihan.*, program_binaan.nama_program');
        $builder->join('program_binaan', 'program_binaan.program_id = pelatihan.program_id');
        
        if ($pelatihanId) {
            $builder->where('pelatihan.pelatihan_id', $pelatihanId);
            return $builder->get()->getRowArray();
        }
        
        return $builder->get()->getResultArray();
    }

    // Get upcoming trainings
    public function getUpcoming($limit = null)
    {
        $builder = $this->where('tanggal >=', date('Y-m-d'))
                       ->orderBy('tanggal', 'ASC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    // Get trainings by date range
    public function getByDateRange($startDate, $endDate)
    {
        return $this->where('tanggal >=', $startDate)
                   ->where('tanggal <=', $endDate)
                   ->orderBy('tanggal', 'ASC')
                   ->findAll();
    }
}