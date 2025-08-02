<?php

namespace App\Controllers;

use App\Models\ProgramBinaanModel;
use App\Models\UmkmModel;
use App\Models\PelatihanModel;

class ProgramUmkm extends BaseController
{
    protected $programModel;
    protected $umkmModel;
    protected $pelatihanModel;

    public function __construct()
    {
        $this->programModel = new ProgramBinaanModel();
        $this->umkmModel = new UmkmModel();
        $this->pelatihanModel = new PelatihanModel();
    }

    public function index()
    {
        // Check if user is UMKM
        $authCheck = $this->requireRole('umkm');
        if ($authCheck) return $authCheck;

        // Get current user's UMKM profile
        $userId = session()->get('user_id');
        $umkmProfile = $this->umkmModel->getByPemilik($userId);
        
        if (empty($umkmProfile)) {
            return redirect()->to('umkm/profil-umkm')->with('error', 'Silakan lengkapi profil UMKM terlebih dahulu');
        }

        $umkmId = $umkmProfile[0]['umkm_id'];
        
        // Get programs that this UMKM is enrolled in
        $programs = $this->programModel->getProgramsByUmkm($umkmId);

        $data = [
            "header" => "Data Program Binaan",
            "active" => "program-umkm",
            "programs" => $programs,
            "umkm_profile" => $umkmProfile[0]
        ];

        return view("umkm/program/index", $data);
    }

    public function detail($id = null)
    {
        // Check if user is UMKM
        $authCheck = $this->requireRole('umkm');
        if ($authCheck) return $authCheck;

        if (!$id) {
            return redirect()->to('umkm/program')->with('error', 'Program tidak ditemukan');
        }

        // Get current user's UMKM profile
        $userId = session()->get('user_id');
        $umkmProfile = $this->umkmModel->getByPemilik($userId);
        
        if (empty($umkmProfile)) {
            return redirect()->to('umkm/profil-umkm')->with('error', 'Silakan lengkapi profil UMKM terlebih dahulu');
        }

        $umkmId = $umkmProfile[0]['umkm_id'];
        
        // Check if this UMKM is enrolled in this program
        $program = $this->programModel->getProgramByUmkmAndId($umkmId, $id);

        if (!$program) {
            return redirect()->to('umkm/program')->with('error', 'Program tidak ditemukan atau Anda tidak terdaftar');
        }

        // Get training data for this program
        try {
            $pelatihan = $this->pelatihanModel->getByProgram($id);
        } catch (\Exception $e) {
            log_message('error', 'ProgramUmkm::detail pelatihan error: ' . $e->getMessage());
            $pelatihan = [];
        }

        $data = [
            "header" => "Detail Program Binaan",
            "active" => "program-umkm",
            "program" => $program,
            "umkm_profile" => $umkmProfile[0],
            "pelatihan" => $pelatihan
        ];

        return view("umkm/program/detail", $data);
    }
}
