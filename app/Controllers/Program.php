<?php

namespace App\Controllers;

class Program extends BaseController
{
    public function index()
    {
        $data = [
            "header" => "Data Program",
            "active" => "data-program"
        ];

        return view("admin/program/index", $data);
    }
}
