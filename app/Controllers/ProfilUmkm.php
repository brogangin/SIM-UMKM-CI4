<?php

namespace App\Controllers;

class ProfilUmkm extends BaseController
{
    public function index()
    {
        $data = [
            "header" => "Profil UMKM",
            "active" => "profil-umkm"
        ];

        return view("umkm/profil/index", $data);
    }
}
