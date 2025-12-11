<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PengirimanModel;
use App\Models\UserModel;
use App\Models\KurirModel;

class Dashboard extends BaseController
{
    protected $pengirimanModel;
    protected $userModel;
    protected $kurirModel;

    public function __construct()
    {
        $this->pengirimanModel = new PengirimanModel();
        $this->userModel = new UserModel();
        $this->kurirModel = new KurirModel();
    }

    public function index()
    {
        // Statistik untuk dashboard
        $data = [
            'title' => 'Dashboard Admin',
            'total_pengiriman' => $this->pengirimanModel->countAll(),
            'pengiriman_pending' => $this->pengirimanModel->where('status', 'pending')->countAllResults(),
            'pengiriman_proses' => $this->pengirimanModel->where('status', 'dikirim')->countAllResults(),
            'pengiriman_selesai' => $this->pengirimanModel->where('status', 'selesai')->countAllResults(),
            'total_pengirim' => $this->userModel->where('role', 'pengirim')->countAllResults(),
            'total_kurir' => $this->kurirModel->countAll(),
            'pengiriman_terbaru' => $this->pengirimanModel->getPengirimanWithDetails(),
        ];

        return view('admin/dashboard', $data);
    }
}
