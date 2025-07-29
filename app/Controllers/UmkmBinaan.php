<?php

namespace App\Controllers;

class UmkmBinaan extends BaseController
{
    public function index()
    {
        $data = [
            "header" => "Data UMKM Binaan",
            "active" => "umkm-binaan"
        ];

        return view("dosen/umkm/index", $data);
    }

    public function pelatihan()
    {
        $data = [
            "header" => "Data Pelatihan UMKM Binaan",
            "active" => "umkm-binaan"
        ];

        return view("dosen/umkm/pelatihan", $data);
    }
}
