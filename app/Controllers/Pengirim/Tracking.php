<?php

namespace App\Controllers\Pengirim;

use App\Controllers\BaseController;
use App\Models\PengirimanModel;
use App\Models\BarangModel;

class Tracking extends BaseController
{
    protected $pengirimanModel;
    protected $barangModel;

    public function __construct()
    {
        $this->pengirimanModel = new PengirimanModel();
        $this->barangModel = new BarangModel();
    }

    public function index($kode)
    {
        $pengiriman = $this->pengirimanModel
            ->select('pengiriman.*, users.nama as nama_pengirim, users.no_hp as no_hp_pengirim, kurir.nama_kurir')
            ->join('users', 'users.id_user = pengiriman.id_pengirim')
            ->join('kurir', 'kurir.id_kurir = pengiriman.id_kurir', 'left')
            ->where('kode_penerimaan', $kode)
            ->first();

        if (!$pengiriman) {
            return redirect()->to('/pengirim/dashboard')->with('error', 'Pengiriman tidak ditemukan');
        }

        $data = [
            'title' => 'Tracking Pengiriman',
            'pengiriman' => $pengiriman,
            'barang' => $this->barangModel->getBarangByPengiriman($pengiriman['id_pengiriman']),
        ];

        return view('pengirim/tracking', $data);
    }
}
