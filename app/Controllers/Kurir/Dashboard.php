<?php

namespace App\Controllers\Kurir;

use App\Controllers\BaseController;
use App\Models\PengirimanModel;

class Dashboard extends BaseController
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

        // Statistik untuk dashboard kurir
        $data = [
            'title' => 'Dashboard Kurir',
            'total_pengiriman' => $this->pengirimanModel->where('id_kurir', $idKurir)->countAllResults(),
            'pengiriman_proses' => $this->pengirimanModel->where('id_kurir', $idKurir)->where('status', 'dikirim')->countAllResults(),
            'pengiriman_selesai' => $this->pengirimanModel->where('id_kurir', $idKurir)->where('status', 'selesai')->countAllResults(),
            'pengiriman_tersedia' => $this->pengirimanModel->where('status', 'diproses')->where('id_kurir', null)->countAllResults(),
            'pengiriman_aktif' => $this->pengirimanModel->getPengirimanByKurir($idKurir),
        ];

        return view('kurir/dashboard', $data);
    }
}
