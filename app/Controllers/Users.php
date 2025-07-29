<?php

namespace App\Controllers;

class Users extends BaseController
{
    public function index()
    {
        $data = [
            "header" => "Data Users",
            "active" => "data-users"
        ];

        return view("admin/users/index", $data);
    }
}
