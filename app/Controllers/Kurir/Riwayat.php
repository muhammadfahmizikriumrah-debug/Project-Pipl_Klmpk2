<?php

namespace App\Controllers\Kurir;

use App\Controllers\BaseController;
use App\Models\PengirimanModel;

class Riwayat extends BaseController
{
    protected $pengirimanModel;

    public function __construct()
    {
        $this->pengirimanModel = new PengirimanModel();
    }

    public function index()
    {
        $session = session();
        $idKurir = $session->get('id');

        $data = [
            'title' => 'Riwayat Pengiriman',
            'riwayat' => $this->pengirimanModel
                ->select('pengiriman.*, users.nama as nama_pengirim')
                ->join('users', 'users.id_user = pengiriman.id_pengirim')
                ->where('pengiriman.id_kurir', $idKurir)
                ->where('pengiriman.status', 'selesai')
                ->orderBy('pengiriman.updated_at', 'DESC')
                ->findAll(),
        ];

        return view('kurir/riwayat', $data);
    }
}
