<?php

namespace App\Controllers;

use App\Models\UmkmModel;
use App\Models\User;

class Umkm extends BaseController
{
    protected $umkmModel;
    protected $userModel;

    public function __construct()
    {
        $this->umkmModel = new UmkmModel();
        $this->userModel = new User();
    }

    public function index()
    {
        // Admin and Dosen can access UMKM data
        $authCheck = $this->requireAnyRole(['admin', 'dosen']);
        if ($authCheck) return $authCheck;

        $umkmList = $this->umkmModel->getWithPemilik();
        
        $data = [
            "header" => "Data UMKM",
            "active" => "data-umkm",
            "umkm_list" => $umkmList
        ];

        return view("admin/umkm/index", $data);
    }

    public function create()
    {
        $umkmUsers = $this->userModel->where('role', 'umkm')->findAll();
        
        $data = [
            "header" => "Tambah UMKM",
            "active" => "data-umkm",
            "umkm_users" => $umkmUsers
        ];

        return view("admin/umkm/create", $data);
    }

    public function store()
    {
        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'pemilik_id' => 'required|integer',
            'nama_usaha' => 'required|max_length[200]',
            'jenis_usaha' => 'permit_empty|max_length[100]',
            'alamat' => 'permit_empty',
            'tahun_berdiri' => 'permit_empty|integer|greater_than[1900]|less_than_equal_to[2030]',
            'jumlah_karyawan' => 'permit_empty|integer|greater_than_equal_to[0]',
            'status_binaan' => 'in_list[perbaikan,pending,aktif]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $umkmData = [
            'pemilik_id' => $this->request->getPost('pemilik_id'),
            'nama_usaha' => $this->request->getPost('nama_usaha'),
            'jenis_usaha' => $this->request->getPost('jenis_usaha'),
            'alamat' => $this->request->getPost('alamat'),
            'tahun_berdiri' => $this->request->getPost('tahun_berdiri'),
            'jumlah_karyawan' => $this->request->getPost('jumlah_karyawan') ?: 0,
            'status_binaan' => $this->request->getPost('status_binaan') ?: 'pending',
            'tanggal_daftar' => date('Y-m-d')
        ];

        if ($this->umkmModel->insert($umkmData)) {
            return redirect()->to('admin/umkm')->with('success', 'UMKM berhasil ditambahkan');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan UMKM');
        }
    }

    public function edit($id)
    {
        $umkm = $this->umkmModel->getWithPemilik($id);
        $umkmUsers = $this->userModel->where('role', 'umkm')->findAll();
        
        if (!$umkm) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('UMKM tidak ditemukan');
        }

        $data = [
            "header" => "Edit UMKM",
            "active" => "data-umkm",
            "umkm" => $umkm,
            "umkm_users" => $umkmUsers
        ];

        return view("admin/umkm/edit", $data);
    }

    public function update($id)
    {
        $umkm = $this->umkmModel->find($id);
        
        if (!$umkm) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('UMKM tidak ditemukan');
        }

        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'pemilik_id' => 'required|integer',
            'nama_usaha' => 'required|max_length[200]',
            'jenis_usaha' => 'permit_empty|max_length[100]',
            'alamat' => 'permit_empty',
            'tahun_berdiri' => 'permit_empty|integer|greater_than[1900]|less_than_equal_to[2030]',
            'jumlah_karyawan' => 'permit_empty|integer|greater_than_equal_to[0]',
            'status_binaan' => 'in_list[perbaikan,pending,aktif]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $umkmData = [
            'pemilik_id' => $this->request->getPost('pemilik_id'),
            'nama_usaha' => $this->request->getPost('nama_usaha'),
            'jenis_usaha' => $this->request->getPost('jenis_usaha'),
            'alamat' => $this->request->getPost('alamat'),
            'tahun_berdiri' => $this->request->getPost('tahun_berdiri'),
            'jumlah_karyawan' => $this->request->getPost('jumlah_karyawan') ?: 0,
            'status_binaan' => $this->request->getPost('status_binaan')
        ];

        if ($this->umkmModel->update($id, $umkmData)) {
            return redirect()->to('admin/umkm')->with('success', 'UMKM berhasil diupdate');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate UMKM');
        }
    }

    public function delete($id)
    {
        $umkm = $this->umkmModel->find($id);
        
        if (!$umkm) {
            return redirect()->to('admin/umkm')->with('error', 'UMKM tidak ditemukan');
        }

        if ($this->umkmModel->delete($id)) {
            return redirect()->to('admin/umkm')->with('success', 'UMKM berhasil dihapus');
        } else {
            return redirect()->to('admin/umkm')->with('error', 'Gagal menghapus UMKM');
        }
    }

    public function updateStatus($id)
    {
        $status = $this->request->getPost('status');
        
        if ($this->umkmModel->updateStatus($id, $status)) {
            return redirect()->to('admin/umkm')->with('success', 'Status UMKM berhasil diupdate');
        } else {
            return redirect()->to('admin/umkm')->with('error', 'Gagal mengupdate status UMKM');
        }
    }
}
