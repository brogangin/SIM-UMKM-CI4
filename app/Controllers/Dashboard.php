<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\UmkmModel;
use App\Models\ProgramBinaanModel;
use App\Models\PelatihanModel;

class Dashboard extends BaseController
{
    public function admin()
    {
        // Check if user is admin
        $authCheck = $this->requireRole('admin');
        if ($authCheck) return $authCheck;

        try {
            $userModel = new User();
            $umkmModel = new UmkmModel();
            $programModel = new ProgramBinaanModel();
            $pelatihanModel = new PelatihanModel();

            // Test each model individually to find which one is causing the error
            $total_users = 0;
            $total_umkm = 0;
            $total_programs = 0;
            $total_pelatihan = 0;
            $umkm_stats = ['aktif' => 0, 'pending' => 0, 'perbaikan' => 0, 'rata_rata_karyawan' => 0];
            $program_stats = ['persiapan' => 0, 'berlangsung' => 0, 'selesai' => 0];

            try {
                $total_users = $userModel->countAllResults();
            } catch (\Exception $e) {
                log_message('error', 'User count error: ' . $e->getMessage());
            }

            try {
                if ($umkmModel->db->tableExists('umkm')) {
                    $total_umkm = $umkmModel->countAllResults();
                    $umkm_stats = $umkmModel->getStatistics();
                }
            } catch (\Exception $e) {
                log_message('error', 'UMKM error: ' . $e->getMessage());
            }

            try {
                if ($programModel->db->tableExists('program_binaan')) {
                    $total_programs = $programModel->countAllResults();
                    $program_stats = $programModel->getStatistics();
                }
            } catch (\Exception $e) {
                log_message('error', 'Program error: ' . $e->getMessage());
            }

            try {
                if ($pelatihanModel->db->tableExists('pelatihan')) {
                    $total_pelatihan = $pelatihanModel->countAllResults();
                }
            } catch (\Exception $e) {
                log_message('error', 'Pelatihan error: ' . $e->getMessage());
            }

            $data = [
                "header" => "Dashboard",
                "active" => "dashboard-admin",
                "total_users" => $total_users,
                "total_umkm" => $total_umkm,
                "total_programs" => $total_programs,
                "total_pelatihan" => $total_pelatihan,
                "umkm_stats" => $umkm_stats,
                "program_stats" => $program_stats
            ];

            return view("dashboard/admin", $data);

        } catch (\Exception $e) {
            // If all else fails, show a simple dashboard
            log_message('error', 'Dashboard error: ' . $e->getMessage());
            
            $data = [
                "header" => "Dashboard",
                "active" => "dashboard-admin",
                "total_users" => 0,
                "total_umkm" => 0,
                "total_programs" => 0,
                "total_pelatihan" => 0,
                "umkm_stats" => ['aktif' => 0, 'pending' => 0, 'perbaikan' => 0, 'rata_rata_karyawan' => 0],
                "program_stats" => ['persiapan' => 0, 'berlangsung' => 0, 'selesai' => 0],
                "error_message" => "Some dashboard data unavailable: " . $e->getMessage()
            ];

            return view("dashboard/admin", $data);
        }
    }

    public function dosen()
    {
        // Check if user is dosen
        $authCheck = $this->requireRole('dosen');
        if ($authCheck) return $authCheck;
        
        // Get dosen_id from session
        $dosenId = session()->get('user_id');
        
        try {
            $programModel = new ProgramBinaanModel();
            $umkmModel = new UmkmModel();
        } catch (\Exception $e) {
            log_message('error', 'Model creation error in dosen dashboard: ' . $e->getMessage());
            $data = [
                "header" => "Dashboard",
                "active" => "dashboard-dosen",
                "total_programs" => 0,
                "total_umkm" => 0,
                "total_pelatihan" => 0,
                "program_stats" => ['persiapan' => 0, 'berlangsung' => 0, 'selesai' => 0],
                "my_programs" => [],
                "my_umkm" => []
            ];
            return view("dashboard/dosen", $data);
        }
        
        try {
            // Get programs managed by this dosen
            $myPrograms = $programModel->getByDosen($dosenId);
            $totalMyPrograms = count($myPrograms);
            
            // Get UMKM under this dosen's programs
            $myUmkm = $umkmModel->getUmkmByDosen($dosenId);
            $totalMyUmkm = count($myUmkm);
            
            // Count programs by status for this dosen
            $programStats = [
                'persiapan' => 0,
                'berlangsung' => 0,
                'selesai' => 0
            ];
            
            foreach ($myPrograms as $program) {
                if (isset($programStats[$program['status']])) {
                    $programStats[$program['status']]++;
                }
            }
            
            $data = [
                "header" => "Dashboard",
                "active" => "dashboard-dosen",
                "total_programs" => $totalMyPrograms,
                "total_umkm" => $totalMyUmkm,
                "total_pelatihan" => $totalMyPrograms, // For now, assume 1 pelatihan per program
                "program_stats" => $programStats,
                "my_programs" => $myPrograms,
                "my_umkm" => $myUmkm
            ];
            
        } catch (\Exception $e) {
            log_message('error', 'Dosen Dashboard error: ' . $e->getMessage());
            $data = [
                "header" => "Dashboard",
                "active" => "dashboard-dosen",
                "total_programs" => 0,
                "total_umkm" => 0,
                "total_pelatihan" => 0,
                "program_stats" => ['persiapan' => 0, 'berlangsung' => 0, 'selesai' => 0],
                "my_programs" => [],
                "my_umkm" => []
            ];
        }
        
        return view("dashboard/dosen", $data);
    }

    public function umkm()
    {
        // Check if user is umkm
        $authCheck = $this->requireRole('umkm');
        if ($authCheck) return $authCheck;
        
        try {
            // Get current user's UMKM profile
            $userId = session()->get('user_id');
            $umkmModel = new UmkmModel();
            $programModel = new ProgramBinaanModel();
            
            $myUmkmRecord = $umkmModel->getByPemilik($userId);
            
            if (empty($myUmkmRecord)) {
                $data = [
                    "header" => "Dashboard",
                    "active" => "dashboard-umkm",
                    "total_programs" => 0,
                    "total_pelatihan" => 0,
                    "umkm_profile" => null,
                    "programs" => []
                ];
            } else {
                $umkmProfile = $myUmkmRecord[0];
                $umkmId = $umkmProfile['umkm_id'];
                
                // Get programs that this UMKM is enrolled in
                $myPrograms = $programModel->getProgramsByUmkm($umkmId);
                $totalPrograms = count($myPrograms);
                
                $data = [
                    "header" => "Dashboard",
                    "active" => "dashboard-umkm",
                    "total_programs" => $totalPrograms,
                    "total_pelatihan" => $totalPrograms, // For now, assume 1 pelatihan per program
                    "umkm_profile" => $umkmProfile,
                    "programs" => $myPrograms
                ];
            }
            
        } catch (\Exception $e) {
            log_message('error', 'UMKM Dashboard error: ' . $e->getMessage());
            $data = [
                "header" => "Dashboard",
                "active" => "dashboard-umkm",
                "total_programs" => 0,
                "total_pelatihan" => 0,
                "umkm_profile" => null,
                "programs" => []
            ];
        }
        
        return view("dashboard/umkm", $data);
    }
}
