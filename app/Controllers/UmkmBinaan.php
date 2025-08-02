<?php

namespace App\Controllers;

use App\Models\UmkmModel;
use App\Models\ProgramBinaanModel;
use App\Models\PelatihanModel;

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
            $myPrograms = $this->programModel->getByDosen($dosenId);
            $pelatihan = [];
            
            foreach ($myPrograms as $program) {
                $programPelatihan = $this->pelatihanModel->getByProgram($program['program_id']);
                
                // Add program info to each training record
                foreach ($programPelatihan as $training) {
                    $training['nama_program'] = $program['nama_program'];
                    $training['status_program'] = $program['status'];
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
}
