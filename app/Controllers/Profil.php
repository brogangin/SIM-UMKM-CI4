<?php

namespace App\Controllers;

class Profil extends BaseController
{
    public function index()
    {
        $data = [
            "header" => "Profil User",
            "active" => "profil-akun"
        ];

        return view("akun/profil", $data);
    }
}
