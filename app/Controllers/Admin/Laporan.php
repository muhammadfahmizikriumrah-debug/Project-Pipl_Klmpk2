<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LaporanModel;
use App\Models\PengirimanModel;

class Laporan extends BaseController
{
    protected $laporanModel;
    protected $pengirimanModel;

    public function __construct()
    {
        $this->laporanModel = new LaporanModel();
        $this->pengirimanModel = new PengirimanModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Laporan Pengiriman',
            'laporan' => $this->laporanModel->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/laporan/index', $data);
    }

    public function generate()
    {
        $tanggalMulai = $this->request->getPost('tanggal_mulai');
        $tanggalAkhir = $this->request->getPost('tanggal_akhir');

        if ($this->laporanModel->generateLaporan($tanggalMulai, $tanggalAkhir)) {
            return redirect()->to('/admin/laporan')->with('success', 'Laporan berhasil dibuat');
        }

        return redirect()->back()->with('error', 'Gagal membuat laporan');
    }
}
