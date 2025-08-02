<?php

namespace App\Models;

use CodeIgniter\Model;

class UmkmModel extends Model
{
    protected $table            = 'umkm';
    protected $primaryKey       = 'umkm_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'pemilik_id',
        'nama_usaha',
        'jenis_usaha',
        'alamat',
        'tahun_berdiri',
        'jumlah_karyawan',
        'status_binaan',
        'tanggal_daftar'
    ];

    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'pemilik_id'     => 'required|integer',
        'nama_usaha'     => 'required|max_length[200]',
        'jenis_usaha'    => 'permit_empty|max_length[100]',
        'tahun_berdiri'  => 'permit_empty|integer|greater_than[1900]|less_than_equal_to[2030]',
        'jumlah_karyawan'=> 'permit_empty|integer|greater_than_equal_to[0]',
        'status_binaan'  => 'in_list[perbaikan,pending,aktif]',
        'tanggal_daftar' => 'permit_empty|valid_date'
    ];

    protected $validationMessages = [
        'pemilik_id' => [
            'required' => 'Pemilik harus dipilih',
            'integer'  => 'Pemilik ID harus berupa angka'
        ],
        'nama_usaha' => [
            'required'   => 'Nama usaha harus diisi',
            'max_length' => 'Nama usaha maksimal 200 karakter'
        ],
        'jenis_usaha' => [
            'max_length' => 'Jenis usaha maksimal 100 karakter'
        ],
        'tahun_berdiri' => [
            'integer'               => 'Tahun berdiri harus berupa angka',
            'greater_than'          => 'Tahun berdiri harus lebih dari 1900',
            'less_than_equal_to'    => 'Tahun berdiri tidak boleh lebih dari 2030'
        ],
        'jumlah_karyawan' => [
            'integer'               => 'Jumlah karyawan harus berupa angka',
            'greater_than_equal_to' => 'Jumlah karyawan minimal 0'
        ],
        'status_binaan' => [
            'in_list' => 'Status binaan harus: perbaikan, pending, atau aktif'
        ],
        'tanggal_daftar' => [
            'valid_date' => 'Format tanggal daftar tidak valid'
        ]
    ];

    // Get UMKM by owner
    public function getByPemilik($pemilikId)
    {
        return $this->where('pemilik_id', $pemilikId)->findAll();
    }

    // Get UMKM by status
    public function getByStatus($status)
    {
        return $this->where('status_binaan', $status)->findAll();
    }

    // Get UMKM with owner info
    public function getWithPemilik($umkmId = null)
    {
        $builder = $this->db->table($this->table);
        $builder->select('umkm.*, users.nama as nama_pemilik, users.email, users.no_telepon');
        $builder->join('users', 'users.user_id = umkm.pemilik_id');
        $builder->where('users.role', 'umkm');
        
        if ($umkmId) {
            $builder->where('umkm.umkm_id', $umkmId);
            return $builder->get()->getRowArray();
        }
        
        return $builder->get()->getResultArray();
    }

    // Get UMKM by business type
    public function getByJenisUsaha($jenisUsaha)
    {
        return $this->where('jenis_usaha', $jenisUsaha)->findAll();
    }

    // Get UMKM statistics
    public function getStatistics()
    {
        $stats = [];
        
        // Count by status
        $stats['perbaikan'] = $this->where('status_binaan', 'perbaikan')->countAllResults();
        $stats['pending'] = $this->where('status_binaan', 'pending')->countAllResults();
        $stats['aktif'] = $this->where('status_binaan', 'aktif')->countAllResults();
        $stats['total'] = $this->countAll();
        
        // Count by business type
        $builder = $this->db->table($this->table);
        $builder->select('jenis_usaha, COUNT(*) as jumlah');
        $builder->where('jenis_usaha IS NOT NULL');
        $builder->groupBy('jenis_usaha');
        $builder->orderBy('jumlah', 'DESC');
        $stats['by_jenis_usaha'] = $builder->get()->getResultArray();
        
        // Average employees
        $builder = $this->db->table($this->table);
        $builder->selectAvg('jumlah_karyawan', 'rata_rata_karyawan');
        $builder->where('jumlah_karyawan IS NOT NULL');
        $result = $builder->get()->getRowArray();
        $stats['rata_rata_karyawan'] = $result['rata_rata_karyawan'] ? round($result['rata_rata_karyawan'], 2) : 0;
        
        return $stats;
    }

    // Update UMKM status
    public function updateStatus($umkmId, $status)
    {
        if (!in_array($status, ['perbaikan', 'pending', 'aktif'])) {
            return false;
        }
        
        return $this->update($umkmId, ['status_binaan' => $status]);
    }

    // Search UMKM
    public function search($keyword)
    {
        return $this->groupStart()
                       ->like('nama_usaha', $keyword)
                       ->orLike('jenis_usaha', $keyword)
                       ->orLike('alamat', $keyword)
                   ->groupEnd()
                   ->findAll();
    }

    // Get active UMKM
    public function getActiveUmkm()
    {
        return $this->where('status_binaan', 'aktif')->findAll();
    }

    // Get newest registrations
    public function getNewestRegistrations($limit = 10)
    {
        return $this->orderBy('tanggal_daftar', 'DESC')
                   ->limit($limit)
                   ->findAll();
    }

    // Get UMKM by year range
    public function getByYearRange($startYear, $endYear)
    {
        return $this->where('tahun_berdiri >=', $startYear)
                   ->where('tahun_berdiri <=', $endYear)
                   ->orderBy('tahun_berdiri', 'ASC')
                   ->findAll();
    }

    // Get UMKM by dosen (simplified - return all active UMKM for now)
    public function getUmkmByDosen($dosenId)
    {
        // For now, return all UMKM with active status
        // Later we can implement proper program-based filtering when umkm_program table exists
        try {
            $builder = $this->db->table($this->table);
            $builder->select('umkm.*, users.nama as nama_pemilik, users.email, users.no_telepon');
            $builder->join('users', 'users.user_id = umkm.pemilik_id');
            $builder->where('users.role', 'umkm');
            $builder->where('umkm.status_binaan', 'aktif');
            $builder->orderBy('umkm.tanggal_daftar', 'DESC');
            
            return $builder->get()->getResultArray();
        } catch (\Exception $e) {
            log_message('error', 'UmkmModel::getUmkmByDosen error: ' . $e->getMessage());
            return [];
        }
    }
}