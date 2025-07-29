<?php

namespace App\Controllers;

class ProgramBinaan extends BaseController
{
    public function index()
    {
        $data = [
            "header" => "Data Program Binaan",
            "active" => "program-binaan"
        ];

        return view("dosen/program/index", $data);
    }

    public function detail()
    {
        $data = [
            "header" => "Data Program Binaan",
            "active" => "program-binaan"
        ];

        return view("dosen/program/detail", $data);
    }
}
