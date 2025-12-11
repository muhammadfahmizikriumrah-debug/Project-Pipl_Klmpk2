<?php

namespace App\Controllers\Pengirim;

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
        $idPengirim = $session->get('id');

        // Statistik untuk dashboard pengirim
        $data = [
            'title' => 'Dashboard Pengirim',
            'total_pengiriman' => $this->pengirimanModel->where('id_pengirim', $idPengirim)->countAllResults(),
            'pengiriman_pending' => $this->pengirimanModel->where('id_pengirim', $idPengirim)->where('status', 'pending')->countAllResults(),
            'pengiriman_proses' => $this->pengirimanModel->where('id_pengirim', $idPengirim)->where('status', 'dikirim')->countAllResults(),
            'pengiriman_selesai' => $this->pengirimanModel->where('id_pengirim', $idPengirim)->where('status', 'selesai')->countAllResults(),
            'pengiriman_terbaru' => $this->pengirimanModel->getPengirimanByPengirim($idPengirim),
        ];

        return view('pengirim/dashboard', $data);
    }
}
