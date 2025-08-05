<?php

namespace App\Models;

use CodeIgniter\Model;

class ProgresModel extends Model
{
    protected $table            = 'progres';
    protected $primaryKey       = 'progres_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'umkm_id',
        'pelatihan_id',
        'tanggal_evaluasi',
        'nilai',
        'catatan'
    ];

    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'umkm_id'          => 'required|integer',
        'pelatihan_id'     => 'required|integer',
        'tanggal_evaluasi' => 'required|valid_date',
        'nilai'            => 'permit_empty|integer|greater_than_equal_to[0]|less_than_equal_to[100]'
    ];

    protected $validationMessages = [
        'umkm_id' => [
            'required' => 'UMKM ID harus diisi',
            'integer'  => 'UMKM ID harus berupa angka'
        ],
        'pelatihan_id' => [
            'required' => 'Pelatihan ID harus diisi',
            'integer'  => 'Pelatihan ID harus berupa angka'
        ],
        'tanggal_evaluasi' => [
            'required'   => 'Tanggal evaluasi harus diisi',
            'valid_date' => 'Format tanggal evaluasi tidak valid'
        ],
        'nilai' => [
            'integer'                  => 'Nilai harus berupa angka',
            'greater_than_equal_to'    => 'Nilai minimal 0',
            'less_than_equal_to'       => 'Nilai maksimal 100'
        ]
    ];

    // Get progress by UMKM
    public function getByUmkm($umkmId)
    {
        return $this->where('umkm_id', $umkmId)
                   ->orderBy('tanggal_evaluasi', 'DESC')
                   ->findAll();
    }

    // Get progress by training
    public function getByPelatihan($pelatihanId)
    {
        return $this->where('pelatihan_id', $pelatihanId)
                   ->orderBy('tanggal_evaluasi', 'DESC')
                   ->findAll();
    }

    // Get progress with related info
    public function getWithDetails($progresId = null)
    {
        $builder = $this->db->table($this->table);
        $builder->select('progres.*, umkm.nama_usaha, pelatihan.judul as judul_pelatihan, users.nama as nama_pemilik');
        $builder->join('umkm', 'umkm.umkm_id = progres.umkm_id');
        $builder->join('pelatihan', 'pelatihan.pelatihan_id = progres.pelatihan_id');
        $builder->join('users', 'users.user_id = umkm.pemilik_id');
        
        if ($progresId) {
            $builder->where('progres.progres_id', $progresId);
            return $builder->get()->getRowArray();
        }
        
        $builder->orderBy('progres.tanggal_evaluasi', 'DESC');
        return $builder->get()->getResultArray();
    }

    // Get average score by UMKM
    public function getAverageScoreByUmkm($umkmId)
    {
        $builder = $this->db->table($this->table);
        $builder->selectAvg('nilai', 'rata_rata');
        $builder->where('umkm_id', $umkmId);
        $builder->where('nilai IS NOT NULL');
        
        $result = $builder->get()->getRowArray();
        return $result['rata_rata'] ? round($result['rata_rata'], 2) : 0;
    }

    // Get average score by training
    public function getAverageScoreByPelatihan($pelatihanId)
    {
        $builder = $this->db->table($this->table);
        $builder->selectAvg('nilai', 'rata_rata');
        $builder->where('pelatihan_id', $pelatihanId);
        $builder->where('nilai IS NOT NULL');
        
        $result = $builder->get()->getRowArray();
        return $result['rata_rata'] ? round($result['rata_rata'], 2) : 0;
    }

    // Get progress statistics
    public function getStatistics()
    {
        $stats = [];
        
        // Total evaluations
        $stats['total_evaluasi'] = $this->countAll();
        
        // Average score overall
        $builder = $this->db->table($this->table);
        $builder->selectAvg('nilai', 'rata_rata_keseluruhan');
        $builder->where('nilai IS NOT NULL');
        $result = $builder->get()->getRowArray();
        $stats['rata_rata_keseluruhan'] = $result['rata_rata_keseluruhan'] ? round($result['rata_rata_keseluruhan'], 2) : 0;
        
        // Count by score ranges
        $stats['nilai_a'] = $this->where('nilai >=', 80)->where('nilai <=', 100)->countAllResults();
        $stats['nilai_b'] = $this->where('nilai >=', 70)->where('nilai <', 80)->countAllResults();
        $stats['nilai_c'] = $this->where('nilai >=', 60)->where('nilai <', 70)->countAllResults();
        $stats['nilai_d'] = $this->where('nilai <', 60)->where('nilai IS NOT NULL')->countAllResults();
        
        return $stats;
    }

    // Get latest progress by UMKM
    public function getLatestByUmkm($umkmId, $limit = 5)
    {
        return $this->where('umkm_id', $umkmId)
                   ->orderBy('tanggal_evaluasi', 'DESC')
                   ->limit($limit)
                   ->findAll();
    }
}