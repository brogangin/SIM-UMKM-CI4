<?php

namespace App\Controllers;

class Produk extends BaseController
{
    public function index()
    {
        echo "Ini adalah controller produk fungsi index";
    }

    public function detail_merek($param1 = '')
    {
        echo "Ini adalah method detail pada controller produk merek $param1";
    }

    public function detail_model($param1 = '', $param2 = '')
    {
        echo "Ini adalah method detail pada controller produk merek $param1 model $param2";
    }

    public function detail_seri($param1 = '', $param2 = '', $param3 = '')
    {
        echo "Ini adalah method detail pada controller produk merek $param1 model $param2 seri $param3";
    }
}
