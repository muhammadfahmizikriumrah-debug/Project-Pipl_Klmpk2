<?php

namespace App\Controllers;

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

    public function index()
    {
        $data = [
            'title' => 'Tracking Pengiriman',
        ];

        return view('tracking/index', $data);
    }

    public function cari()
    {
        $kode = $this->request->getPost('kode_penerimaan');

        $pengiriman = $this->pengirimanModel
            ->select('pengiriman.*, users.nama as nama_pengirim, users.no_hp as no_hp_pengirim, kurir.nama_kurir')
            ->join('users', 'users.id_user = pengiriman.id_pengirim')
            ->join('kurir', 'kurir.id_kurir = pengiriman.id_kurir', 'left')
            ->where('kode_penerimaan', $kode)
            ->first();

        if (!$pengiriman) {
            return redirect()->back()->with('error', 'Kode pengiriman tidak ditemukan');
        }

        $data = [
            'title' => 'Detail Tracking - ' . $kode,
            'pengiriman' => $pengiriman,
            'barang' => $this->barangModel->getBarangByPengiriman($pengiriman['id_pengiriman']),
        ];

        return view('tracking/detail', $data);
    }
}
