<?php

namespace App\Controllers;

use App\Models\UmkmModel;
use App\Models\ProgramBinaanModel;
use App\Models\PelatihanModel;
use App\Models\UmkmProgramModel;
use App\Models\ProgresModel;
use App\Models\KehadiranModel;


class UmkmBinaan extends BaseController
{
    protected $umkmModel;
    protected $programModel;
    protected $pelatihanModel;

    public function __construct()
    {
        $this->umkmModel = new UmkmModel();
        $this->programModel = new ProgramBinaanModel();
        $this->pelatihanModel = new PelatihanModel();
    }

    public function index()
    {
        // Check if user is dosen
        $authCheck = $this->requireRole('dosen');
        if ($authCheck) return $authCheck;

        // Get UMKM that are in active programs managed by this dosen
        $dosenId = session()->get('user_id');
        $umkmList = $this->umkmModel->getUmkmByDosen($dosenId);

        $data = [
            "header" => "Data UMKM Binaan",
            "active" => "umkm-binaan",
            "umkm_list" => $umkmList
        ];

        return view("dosen/umkm/index", $data);
    }

    public function pelatihan($umkmId = null)
    {
        // Check if user is dosen
        $authCheck = $this->requireRole('dosen');
        if ($authCheck) return $authCheck;

        $dosenId = session()->get('user_id');

        try {
            // Get training data from programs managed by this dosen
            $myPrograms = $this->programModel->getProgramsByUmkm($umkmId);
            $pelatihan = [];

            foreach ($myPrograms as $program) {
                $programPelatihan = $this->pelatihanModel->getByProgram($program['program_id']);

                // Add program info to each training record
                foreach ($programPelatihan as $training) {
                    $training['nama_program'] = $program['nama_program'];
                    $pelatihan[] = $training;
                }
            }

            // If specific UMKM is requested, get UMKM info
            $umkm = null;
            if ($umkmId) {
                $umkm = $this->umkmModel->find($umkmId);
                if (!$umkm) {
                    return redirect()->to('dosen/umkm')->with('error', 'UMKM tidak ditemukan');
                }
            }
        } catch (\Exception $e) {
            log_message('error', 'UmkmBinaan::pelatihan error: ' . $e->getMessage());
            $pelatihan = [];
            $umkm = null;
        }

        $data = [
            "header" => "Data Pelatihan UMKM Binaan",
            "active" => "umkm-binaan",
            "umkm_id" => $umkmId,
            "umkm" => $umkm,
            "pelatihan" => $pelatihan
        ];

        return view("dosen/umkm/pelatihan", $data);
    }
    public function tambah()
    {
        $authCheck = $this->requireRole('dosen');
        if ($authCheck) return $authCheck;

        $dosenId = session()->get('user_id');
        $umkmModel = new UmkmModel();
        $programModel = new ProgramBinaanModel();

        // Ambil UMKM yang belum pernah ditautkan ke program manapun oleh dosen ini
        $umkmProgramModel = new UmkmProgramModel();
        $umkmSudahTerkait = $umkmProgramModel->select('umkm_id')->where('dosen_id', $dosenId)->findAll();
        $umkmSudahTerkaitIds = array_column($umkmSudahTerkait, 'umkm_id');

        if (!empty($umkmSudahTerkaitIds)) {
            $umkmList = $umkmModel->whereNotIn('umkm_id', $umkmSudahTerkaitIds)->findAll();
        } else {
            $umkmList = $umkmModel->findAll();
        }
        // Ambil program binaan dosen yang statusnya persiapan
        $programList = $programModel->where('status', 'persiapan')->findAll();

        $data = [
            'umkm_list' => $umkmList,
            'program_list' => $programList,
            'header' => 'Tautkan UMKM ke Program',
            'active' => 'umkm-binaan'
        ];
        return view('dosen/umkm/tambah', $data);
    }

    public function simpanTautan()
    {
        $authCheck = $this->requireRole('dosen');
        if ($authCheck) return $authCheck;

        $dosenId = session()->get('user_id');
        $umkmId = $this->request->getPost('umkm_id');
        $programId = $this->request->getPost('program_id');

        $umkmProgramModel = new UmkmProgramModel();

        // Cek apakah sudah pernah ditautkan
        $sudah = $umkmProgramModel->where([
            'umkm_id' => $umkmId,
            'program_id' => $programId
        ])->first();

        if ($sudah) {
            return redirect()->back()->with('error', 'UMKM sudah pernah ditautkan ke program ini.');
        }

        $umkmProgramModel->insert([
            'umkm_id' => $umkmId,
            'program_id' => $programId,
            'dosen_id' => $dosenId,
            'tanggal_bergabung' => date('Y-m-d'),
            'status' => 'terdaftar'
        ]);

        return redirect()->to('dosen/umkm')->with('success', 'UMKM berhasil ditautkan ke program.');
    }

    // Form input progres pelatihan
    public function progres($umkmId, $pelatihanId)
    {
        $authCheck = $this->requireRole('dosen');
        if ($authCheck) return $authCheck;

        $pelatihanModel = new PelatihanModel();
        $pelatihan = $pelatihanModel->find($pelatihanId);

        $umkmModel = new UmkmModel();
        $umkm = $umkmModel->find($umkmId);
        $progresModel = new ProgresModel();
        $existingProgres = $progresModel->where([
            'umkm_id' => $umkmId,
            'pelatihan_id' => $pelatihanId
        ])->first();

        $data = [
            'header' => 'Input Progres Pelatihan',
            'active' => 'umkm-binaan',
            'umkm' => $umkm,
            'pelatihan' => $pelatihan,
            'progres' => $existingProgres
        ];
        return view('dosen/umkm/progres_form', $data);
    }

    // Simpan progres pelatihan
    public function simpanProgres($umkmId, $pelatihanId)
    {
        $authCheck = $this->requireRole('dosen');
        if ($authCheck) return $authCheck;

        $progresModel = new ProgresModel();
        $progresModel->insert([
            'umkm_id' => $umkmId,
            'pelatihan_id' => $pelatihanId,
            'tanggal_evaluasi' => date('Y-m-d'),
            'nilai' => $this->request->getPost('nilai'),
            'catatan' => $this->request->getPost('catatan')
        ]);
        return redirect()->to('dosen/umkm/pelatihan/' . $umkmId)->with('success', 'Progres berhasil disimpan');
    }

    // Form checklist kehadiran
    public function kehadiran($umkmId, $pelatihanId)
    {
        $authCheck = $this->requireRole('dosen');
        if ($authCheck) return $authCheck;

        $kehadiranModel = new KehadiranModel();
        $kehadiran = $kehadiranModel->getByPelatihanUmkm($pelatihanId, $umkmId);

        $pelatihanModel = new PelatihanModel();
        $pelatihan = $pelatihanModel->find($pelatihanId);

        $umkmModel = new UmkmModel();
        $umkm = $umkmModel->find($umkmId);

        $data = [
            'header' => 'Checklist Kehadiran',
            'active' => 'umkm-binaan',
            'umkm' => $umkm,
            'pelatihan' => $pelatihan,
            'kehadiran' => $kehadiran
        ];
        return view('dosen/umkm/kehadiran_form', $data);
    }

    // Simpan checklist kehadiran
    public function simpanKehadiran($umkmId, $pelatihanId)
    {
        $authCheck = $this->requireRole('dosen');
        if ($authCheck) return $authCheck;

        $kehadiranModel = new KehadiranModel();
        $status = $this->request->getPost('status_hadir');

        $existing = $kehadiranModel->getByPelatihanUmkm($pelatihanId, $umkmId);
        if ($existing) {
            $kehadiranModel->update($existing['id'], ['status_hadir' => $status]);
        } else {
            $kehadiranModel->insert([
                'pelatihan_id' => $pelatihanId,
                'umkm_id' => $umkmId,
                'status_hadir' => $status
            ]);
        }
        return redirect()->to('dosen/umkm/pelatihan/' . $umkmId)->with('success', 'Kehadiran berhasil disimpan');
    }
}
