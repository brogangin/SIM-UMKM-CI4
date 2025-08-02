<?php

namespace App\Controllers;

use App\Models\ProgramBinaanModel;
use App\Models\UmkmModel;

class DosenDebug extends BaseController
{
    public function test()
    {
        echo "<h1>Dosen Dashboard Debug</h1>";
        
        try {
            echo "<h2>Step 1: Authentication Check</h2>";
            $authCheck = $this->requireRole('dosen');
            if ($authCheck) {
                echo "❌ Auth failed - not dosen role<br>";
                return $authCheck;
            }
            echo "✅ Auth passed - user is dosen<br>";
            
            echo "<h2>Step 2: Session Data</h2>";
            $dosenId = session()->get('user_id');
            echo "Dosen ID: " . $dosenId . "<br>";
            echo "User role: " . session()->get('role') . "<br>";
            echo "User name: " . session()->get('nama') . "<br>";
            
            echo "<h2>Step 3: Model Creation</h2>";
            
            try {
                $programModel = new ProgramBinaanModel();
                echo "✅ ProgramBinaanModel created<br>";
            } catch (\Exception $e) {
                echo "❌ ProgramBinaanModel failed: " . $e->getMessage() . "<br>";
                echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "<br>";
                return;
            }
            
            try {
                $umkmModel = new UmkmModel();
                echo "✅ UmkmModel created<br>";
            } catch (\Exception $e) {
                echo "❌ UmkmModel failed: " . $e->getMessage() . "<br>";
                echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "<br>";
                return;
            }
            
            echo "<h2>Step 4: Database Queries</h2>";
            
            try {
                $myPrograms = $programModel->getByDosen($dosenId);
                echo "✅ Programs query successful - found " . count($myPrograms) . " programs<br>";
                echo "<pre>" . print_r($myPrograms, true) . "</pre>";
            } catch (\Exception $e) {
                echo "❌ Programs query failed: " . $e->getMessage() . "<br>";
            }
            
            try {
                $myUmkm = $umkmModel->getUmkmByDosen($dosenId);
                echo "✅ UMKM query successful - found " . count($myUmkm) . " UMKM<br>";
                echo "<pre>" . print_r($myUmkm, true) . "</pre>";
            } catch (\Exception $e) {
                echo "❌ UMKM query failed: " . $e->getMessage() . "<br>";
            }
            
            echo "<h2>Step 5: View Loading Test</h2>";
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
            
            echo "✅ Data array prepared<br>";
            echo "<pre>" . print_r($data, true) . "</pre>";
            
            if (file_exists(APPPATH . 'Views/dashboard/dosen.php')) {
                echo "✅ dosen.php view file exists<br>";
            } else {
                echo "❌ dosen.php view file missing<br>";
            }
            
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