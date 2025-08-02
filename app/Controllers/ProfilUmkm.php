<?php

namespace App\Controllers;

use App\Models\UmkmModel;

class ProfilUmkm extends BaseController
{
    protected $umkmModel;

    public function __construct()
    {
        $this->umkmModel = new UmkmModel();
    }

    public function index()
    {
        // Check if user is UMKM
        $authCheck = $this->requireRole('umkm');
        if ($authCheck) return $authCheck;

        // Get current user's UMKM profile
        $userId = session()->get('user_id');
        $umkmProfile = $this->umkmModel->getByPemilik($userId);
        
        // If no UMKM profile exists, show form to create one
        if (empty($umkmProfile)) {
            $umkmProfile = null;
        } else {
            $umkmProfile = $umkmProfile[0]; // Get first result
        }

        $data = [
            "header" => "Profil UMKM",
            "active" => "profil-umkm",
            "umkm_profile" => $umkmProfile,
            "validation" => \Config\Services::validation()
        ];

        return view("umkm/profil/index", $data);
    }

    public function store()
    {
        // Check if user is UMKM
        $authCheck = $this->requireRole('umkm');
        if ($authCheck) return $authCheck;

        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'nama_usaha' => 'required|max_length[200]',
            'jenis_usaha' => 'permit_empty|max_length[100]',
            'alamat' => 'permit_empty',
            'tahun_berdiri' => 'permit_empty|integer|greater_than[1900]|less_than_equal_to[2030]',
            'jumlah_karyawan' => 'permit_empty|integer|greater_than_equal_to[0]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $userId = session()->get('user_id');
        
        $umkmData = [
            'pemilik_id' => $userId,
            'nama_usaha' => $this->request->getPost('nama_usaha'),
            'jenis_usaha' => $this->request->getPost('jenis_usaha'),
            'alamat' => $this->request->getPost('alamat'),
            'tahun_berdiri' => $this->request->getPost('tahun_berdiri'),
            'jumlah_karyawan' => $this->request->getPost('jumlah_karyawan') ?: 0,
            'status_binaan' => 'pending',
            'tanggal_daftar' => date('Y-m-d')
        ];

        if ($this->umkmModel->insert($umkmData)) {
            return redirect()->to('umkm/profil-umkm')->with('success', 'Profil UMKM berhasil dibuat');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal membuat profil UMKM');
        }
    }

    public function update($id)
    {
        // Check if user is UMKM
        $authCheck = $this->requireRole('umkm');
        if ($authCheck) return $authCheck;

        $userId = session()->get('user_id');
        $umkm = $this->umkmModel->find($id);
        
        if (!$umkm || $umkm['pemilik_id'] != $userId) {
            return redirect()->to('umkm/profil-umkm')->with('error', 'UMKM tidak ditemukan atau bukan milik Anda');
        }

        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'nama_usaha' => 'required|max_length[200]',
            'jenis_usaha' => 'permit_empty|max_length[100]',
            'alamat' => 'permit_empty',
            'tahun_berdiri' => 'permit_empty|integer|greater_than[1900]|less_than_equal_to[2030]',
            'jumlah_karyawan' => 'permit_empty|integer|greater_than_equal_to[0]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $umkmData = [
            'nama_usaha' => $this->request->getPost('nama_usaha'),
            'jenis_usaha' => $this->request->getPost('jenis_usaha'),
            'alamat' => $this->request->getPost('alamat'),
            'tahun_berdiri' => $this->request->getPost('tahun_berdiri'),
            'jumlah_karyawan' => $this->request->getPost('jumlah_karyawan') ?: 0
        ];

        if ($this->umkmModel->update($id, $umkmData)) {
            return redirect()->to('umkm/profil-umkm')->with('success', 'Profil UMKM berhasil diupdate');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate profil UMKM');
        }
    }
}
