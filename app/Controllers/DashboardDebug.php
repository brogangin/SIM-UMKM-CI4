<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\UmkmModel;
use App\Models\ProgramBinaanModel;
use App\Models\PelatihanModel;

class DashboardDebug extends BaseController
{
    public function admin()
    {
        // Check if user is admin
        $authCheck = $this->requireRole('admin');
        if ($authCheck) return $authCheck;

        echo "<h1>Dashboard Debug</h1>";
        
        try {
            echo "<h2>Step 1: Models Creation</h2>";
            $userModel = new User();
            echo "✅ User model created<br>";
            
            $umkmModel = new UmkmModel();
            echo "✅ UMKM model created<br>";
            
            $programModel = new ProgramBinaanModel();
            echo "✅ Program model created<br>";
            
            $pelatihanModel = new PelatihanModel();
            echo "✅ Pelatihan model created<br>";
            
            echo "<h2>Step 2: Basic Counts</h2>";
            
            $total_users = $userModel->countAllResults();
            echo "✅ Users count: {$total_users}<br>";
            
            $total_umkm = $umkmModel->countAllResults();
            echo "✅ UMKM count: {$total_umkm}<br>";
            
            $total_programs = $programModel->countAllResults();
            echo "✅ Programs count: {$total_programs}<br>";
            
            $total_pelatihan = $pelatihanModel->countAllResults();
            echo "✅ Pelatihan count: {$total_pelatihan}<br>";
            
            echo "<h2>Step 3: Statistics Methods</h2>";
            
            try {
                $umkm_stats = $umkmModel->getStatistics();
                echo "✅ UMKM stats: " . json_encode($umkm_stats) . "<br>";
            } catch (\Exception $e) {
                echo "❌ UMKM stats error: " . $e->getMessage() . "<br>";
            }
            
            try {
                $program_stats = $programModel->getStatistics();
                echo "✅ Program stats: " . json_encode($program_stats) . "<br>";
            } catch (\Exception $e) {
                echo "❌ Program stats error: " . $e->getMessage() . "<br>";
            }
            
            echo "<h2>Step 4: View Loading Test</h2>";
            
            $data = [
                "header" => "Dashboard",
                "active" => "dashboard-admin",
                "total_users" => $total_users,
                "total_umkm" => $total_umkm,
                "total_programs" => $total_programs,
                "total_pelatihan" => $total_pelatihan,
                "umkm_stats" => $umkm_stats ?? ['aktif' => 0, 'pending' => 0, 'perbaikan' => 0, 'rata_rata_karyawan' => 0],
                "program_stats" => $program_stats ?? ['persiapan' => 0, 'berlangsung' => 0, 'selesai' => 0]
            ];
            
            echo "✅ Data array prepared<br>";
            echo "<pre>" . print_r($data, true) . "</pre>";
            
            echo "<h2>Step 5: Template Check</h2>";
            if (file_exists(APPPATH . 'Views/dashboard/admin.php')) {
                echo "✅ admin.php view file exists<br>";
            } else {
                echo "❌ admin.php view file missing<br>";
            }
            
            if (file_exists(APPPATH . 'Views/template/index.php')) {
                echo "✅ template/index.php exists<br>";
            } else {
                echo "❌ template/index.php missing<br>";
            }
            
            echo "<h2>Now trying to load the actual view...</h2>";
            return view("dashboard/admin", $data);
            
        } catch (\Exception $e) {
            echo "<h2>❌ Error Caught:</h2>";
            echo "<p><strong>Message:</strong> " . $e->getMessage() . "</p>";
            echo "<p><strong>File:</strong> " . $e->getFile() . "</p>";
            echo "<p><strong>Line:</strong> " . $e->getLine() . "</p>";
            echo "<p><strong>Trace:</strong></p>";
            echo "<pre>" . $e->getTraceAsString() . "</pre>";
        }
    }
}