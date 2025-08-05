<?php

namespace App\Controllers;

use App\Models\ProgramBinaanModel;
use App\Models\PelatihanModel;

class ProgramBinaan extends BaseController
{
    protected $programModel;
    protected $pelatihanModel;

    public function __construct()
    {
        $this->programModel = new ProgramBinaanModel();
        $this->pelatihanModel = new PelatihanModel();
    }

    public function index()
    {
        // Check if user is dosen
        $authCheck = $this->requireRole('dosen');
        if ($authCheck) return $authCheck;

        // Get programs for the current dosen
        $dosenId = session()->get('user_id');
        $programs = $this->programModel->getByDosen($dosenId);

        $data = [
            "header" => "Data Program Binaan",
            "active" => "program-binaan",
            "programs" => $programs
        ];

        return view("dosen/program/index", $data);
    }

    public function detail($id = null)
    {
        $authCheck = $this->requireRole('dosen');
        if ($authCheck) return $authCheck;

        if (!$id) {
            return redirect()->to('dosen/program')->with('error', 'Program tidak ditemukan');
        }

        $dosenId = session()->get('user_id');
        $program = $this->programModel->getByDosenAndId($dosenId, $id);

        if (!$program) {
            return redirect()->to('dosen/program')->with('error', 'Program tidak ditemukan atau bukan program Anda');
        }

        // Ambil daftar pelatihan untuk program ini
        $pelatihanModel = new PelatihanModel();
        $pelatihans = $pelatihanModel->getByProgram($id);

        $data = [
            "header" => "Detail Program Binaan",
            "active" => "program-binaan",
            "program" => $program,
            "pelatihans" => $pelatihans
        ];

        return view("dosen/program/detail", $data);
    }

    public function pelatihanTambah($programId)
    {
        $authCheck = $this->requireRole('dosen');
        if ($authCheck) return $authCheck;

        $data = [
            "header" => "Tambah Pelatihan",
            "active" => "program-binaan",
            "program_id" => $programId,
            "pelatihan" => null
        ];
        return view("dosen/program/pelatihan_form", $data);
    }

    public function pelatihanSimpan($programId)
    {
        $authCheck = $this->requireRole('dosen');
        if ($authCheck) return $authCheck;

        $pelatihanModel = new PelatihanModel();
        $pelatihanModel->insert([
            'program_id' => $programId,
            'judul' => $this->request->getPost('judul'),
            'tanggal' => $this->request->getPost('tanggal'),
            'lokasi' => $this->request->getPost('lokasi'),
            'materi' => $this->request->getPost('materi'),
        ]);
        return redirect()->to("dosen/program/detail/$programId")->with('success', 'Pelatihan berhasil ditambah');
    }

    public function pelatihanEdit($programId, $id)
    {
        $authCheck = $this->requireRole('dosen');
        if ($authCheck) return $authCheck;

        $pelatihanModel = new PelatihanModel();
        $pelatihan = $pelatihanModel->find($id);

        $data = [
            "header" => "Edit Pelatihan",
            "active" => "program-binaan",
            "program_id" => $programId,
            "pelatihan" => $pelatihan
        ];
        return view("dosen/program/pelatihan_form", $data);
    }

    public function pelatihanUpdate($programId, $id)
    {
        $authCheck = $this->requireRole('dosen');
        if ($authCheck) return $authCheck;

        $pelatihanModel = new PelatihanModel();
        $pelatihanModel->update($id, [
            'judul' => $this->request->getPost('judul'),
            'tanggal' => $this->request->getPost('tanggal'),
            'lokasi' => $this->request->getPost('lokasi'),
            'materi' => $this->request->getPost('materi'),
        ]);
        return redirect()->to("dosen/program/detail/$programId")->with('success', 'Pelatihan berhasil diupdate');
    }

    public function pelatihanHapus($programId, $id)
    {
        $authCheck = $this->requireRole('dosen');
        if ($authCheck) return $authCheck;

        $pelatihanModel = new PelatihanModel();
        $pelatihanModel->delete($id);
        return redirect()->to("dosen/program/detail/$programId")->with('success', 'Pelatihan berhasil dihapus');
    }
}
