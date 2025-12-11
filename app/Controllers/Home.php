<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Beranda - Sistem Pengiriman Barang Tanjung Pinang'
        ];
        
        return view('home', $data);
    }
}
