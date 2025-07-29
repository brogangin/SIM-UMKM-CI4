<?php

namespace App\Controllers;

class Umkm extends BaseController
{
    public function index()
    {
        $data = [
            "header" => "Data UMKM",
            "active" => "data-umkm"
        ];

        return view("admin/umkm/index", $data);
    }
}
