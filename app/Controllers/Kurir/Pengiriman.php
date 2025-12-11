<?php

namespace App\Controllers\Kurir;

use App\Controllers\BaseController;
use App\Models\PengirimanModel;
use App\Models\BarangModel;

class Pengiriman extends BaseController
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
        $session = session();
        $idKurir = $session->get('id');

        // Pengiriman yang sudah diambil kurir
        $pengirimanKurir = $this->pengirimanModel->getPengirimanByKurir($idKurir);

        // Pengiriman yang tersedia (belum ada kurir)
        $pengirimanTersedia = $this->pengirimanModel
            ->select('pengiriman.*, users.nama as nama_pengirim')
            ->join('users', 'users.id_user = pengiriman.id_pengirim')
            ->where('pengiriman.status', 'diproses')
            ->where('pengiriman.id_kurir', null)
            ->findAll();

        $data = [
            'title' => 'Kelola Pengiriman',
            'pengiriman_kurir' => $pengirimanKurir,
            'pengiriman_tersedia' => $pengirimanTersedia,
        ];

        return view('kurir/pengiriman/index', $data);
    }

    public function ambil($id)
    {
        $session = session();
        $idKurir = $session->get('id');

        $pengiriman = $this->pengirimanModel->find($id);

        if (!$pengiriman || $pengiriman['id_kurir'] !== null) {
            return redirect()->back()->with('error', 'Pengiriman tidak tersedia');
        }

        $data = [
            'id_kurir' => $idKurir,
            'status' => 'dikirim'
        ];

        if ($this->pengirimanModel->update($id, $data)) {
            return redirect()->to('/kurir/pengiriman')->with('success', 'Pengiriman berhasil diambil');
        }

        return redirect()->back()->with('error', 'Gagal mengambil pengiriman');
    }

    public function updateStatus()
    {
        $id = $this->request->getPost('id_pengiriman');
        $status = $this->request->getPost('status');

        if ($this->pengirimanModel->update($id, ['status' => $status])) {
            return redirect()->back()->with('success', 'Status pengiriman berhasil diupdate');
        }

        return redirect()->back()->with('error', 'Gagal mengupdate status');
    }
}
