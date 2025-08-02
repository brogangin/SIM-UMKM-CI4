<?php

namespace App\Controllers;

use App\Models\ProgramBinaanModel;

class ProgramBinaan extends BaseController
{
    protected $programModel;

    public function __construct()
    {
        $this->programModel = new ProgramBinaanModel();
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
        // Check if user is dosen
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

        $data = [
            "header" => "Detail Program Binaan",
            "active" => "program-binaan",
            "program" => $program
        ];

        return view("dosen/program/detail", $data);
    }
}
