<?php

namespace App\Controllers;

class ModelTest extends BaseController
{
    public function testModels()
    {
        echo "<h1>Model Syntax Test</h1>";
        
        echo "<h2>Testing ProgramBinaanModel...</h2>";
        try {
            require_once APPPATH . 'Models/ProgramBinaanModel.php';
            echo "✅ ProgramBinaanModel file loaded successfully<br>";
            
            $programModel = new \App\Models\ProgramBinaanModel();
            echo "✅ ProgramBinaanModel instantiated successfully<br>";
        } catch (\ParseError $e) {
            echo "❌ Parse Error in ProgramBinaanModel: " . $e->getMessage() . "<br>";
            echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "<br>";
        } catch (\Error $e) {
            echo "❌ Fatal Error in ProgramBinaanModel: " . $e->getMessage() . "<br>";
            echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "<br>";
        } catch (\Exception $e) {
            echo "❌ Exception in ProgramBinaanModel: " . $e->getMessage() . "<br>";
            echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "<br>";
        }
        
        echo "<h2>Testing UmkmModel...</h2>";
        try {
            require_once APPPATH . 'Models/UmkmModel.php';
            echo "✅ UmkmModel file loaded successfully<br>";
            
            $umkmModel = new \App\Models\UmkmModel();
            echo "✅ UmkmModel instantiated successfully<br>";
        } catch (\ParseError $e) {
            echo "❌ Parse Error in UmkmModel: " . $e->getMessage() . "<br>";
            echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "<br>";
        } catch (\Error $e) {
            echo "❌ Fatal Error in UmkmModel: " . $e->getMessage() . "<br>";
            echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "<br>";
        } catch (\Exception $e) {
            echo "❌ Exception in UmkmModel: " . $e->getMessage() . "<br>";
            echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "<br>";
        }
        
        echo "<h2>Testing User Model...</h2>";
        try {
            $userModel = new \App\Models\User();
            echo "✅ User model instantiated successfully<br>";
        } catch (\ParseError $e) {
            echo "❌ Parse Error in User: " . $e->getMessage() . "<br>";
            echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "<br>";
        } catch (\Error $e) {
            echo "❌ Fatal Error in User: " . $e->getMessage() . "<br>";
            echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "<br>";
        } catch (\Exception $e) {
            echo "❌ Exception in User: " . $e->getMessage() . "<br>";
            echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "<br>";
        }
    }
}