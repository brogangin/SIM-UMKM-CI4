<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function admin()
    {
        $data = [
            "header" => "Dashboard",
            "active" => "dashboard-admin"
        ];

        return view("dashboard/admin", $data);
    }

    public function dosen()
    {
        $data = [
            "header" => "Dashboard",
            "active" => "dashboard-dosen"
        ];
        return view("dashboard/dosen", $data);
    }

    public function umkm()
    {
        $data = [
            "header" => "Dashboard",
            "active" => "dashboard-umkm"
        ];
        return view("dashboard/umkm", $data);
    }
}
