<?php

namespace App\Controllers;

use App\Models\ProgramBinaanModel;
use App\Models\User;

class Program extends BaseController
{
    protected $programModel;
    protected $userModel;

    public function __construct()
    {
        $this->programModel = new ProgramBinaanModel();
        $this->userModel = new User();
    }

    public function index()
    {
        // Admin and Dosen can access Program data
        $authCheck = $this->requireAnyRole(['admin', 'dosen']);
        if ($authCheck) return $authCheck;

        $programs = $this->programModel->getWithDosen();
        
        $data = [
            "header" => "Data Program",
            "active" => "data-program",
            "programs" => $programs
        ];

        return view("admin/program/index", $data);
    }

    public function create()
    {
        $dosenList = $this->userModel->where('role', 'dosen')->findAll();
        
        $data = [
            "header" => "Tambah Program",
            "active" => "data-program",
            "dosen_list" => $dosenList
        ];

        return view("admin/program/create", $data);
    }

    public function store()
    {
        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'nama_program' => 'required|max_length[200]',
            'dosen_id' => 'required|integer',
            'deskripsi' => 'permit_empty',
            'tanggal_mulai' => 'permit_empty|valid_date',
            'tanggal_selesai' => 'permit_empty|valid_date',
            'status' => 'in_list[persiapan,berlangsung,selesai]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $programData = [
            'nama_program' => $this->request->getPost('nama_program'),
            'dosen_id' => $this->request->getPost('dosen_id'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'tanggal_mulai' => $this->request->getPost('tanggal_mulai'),
            'tanggal_selesai' => $this->request->getPost('tanggal_selesai'),
            'status' => $this->request->getPost('status') ?: 'persiapan'
        ];

        if ($this->programModel->insert($programData)) {
            return redirect()->to('admin/program')->with('success', 'Program berhasil ditambahkan');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan program');
        }
    }

    public function edit($id)
    {
        $program = $this->programModel->getWithDosen($id);
        $dosenList = $this->userModel->where('role', 'dosen')->findAll();
        
        if (!$program) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Program tidak ditemukan');
        }

        $data = [
            "header" => "Edit Program",
            "active" => "data-program",
            "program" => $program,
            "dosen_list" => $dosenList
        ];

        return view("admin/program/edit", $data);
    }

    public function update($id)
    {
        $program = $this->programModel->find($id);
        
        if (!$program) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Program tidak ditemukan');
        }

        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'nama_program' => 'required|max_length[200]',
            'dosen_id' => 'required|integer',
            'deskripsi' => 'permit_empty',
            'tanggal_mulai' => 'permit_empty|valid_date',
            'tanggal_selesai' => 'permit_empty|valid_date',
            'status' => 'in_list[persiapan,berlangsung,selesai]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $programData = [
            'nama_program' => $this->request->getPost('nama_program'),
            'dosen_id' => $this->request->getPost('dosen_id'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'tanggal_mulai' => $this->request->getPost('tanggal_mulai'),
            'tanggal_selesai' => $this->request->getPost('tanggal_selesai'),
            'status' => $this->request->getPost('status')
        ];

        if ($this->programModel->update($id, $programData)) {
            return redirect()->to('admin/program')->with('success', 'Program berhasil diupdate');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate program');
        }
    }

    public function delete($id)
    {
        $program = $this->programModel->find($id);
        
        if (!$program) {
            return redirect()->to('admin/program')->with('error', 'Program tidak ditemukan');
        }

        if ($this->programModel->delete($id)) {
            return redirect()->to('admin/program')->with('success', 'Program berhasil dihapus');
        } else {
            return redirect()->to('admin/program')->with('error', 'Gagal menghapus program');
        }
    }

    public function updateStatus($id)
    {
        $status = $this->request->getPost('status');
        
        if ($this->programModel->updateStatus($id, $status)) {
            return redirect()->to('admin/program')->with('success', 'Status program berhasil diupdate');
        } else {
            return redirect()->to('admin/program')->with('error', 'Gagal mengupdate status program');
        }
    }
}
