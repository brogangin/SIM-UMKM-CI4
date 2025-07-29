<?php

namespace App\Controllers;

class ProgramUmkm extends BaseController
{
    public function index()
    {
        $data = [
            "header" => "Data Program UMKM",
            "active" => "program-umkm"
        ];

        return view("umkm/program/index", $data);
    }

    public function detail()
    {
        $data = [
            "header" => "Data Program UMKM",
            "active" => "program-umkm"
        ];

        return view("umkm/program/detail", $data);
    }
}
