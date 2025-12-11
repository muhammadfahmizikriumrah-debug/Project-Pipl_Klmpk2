<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PengirimanModel;
use App\Models\BarangModel;
use App\Models\KurirModel;

class Pengiriman extends BaseController
{
    protected $pengirimanModel;
    protected $barangModel;
    protected $kurirModel;

    public function __construct()
    {
        $this->pengirimanModel = new PengirimanModel();
        $this->barangModel = new BarangModel();
        $this->kurirModel = new KurirModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Kelola Pengiriman',
            'pengiriman' => $this->pengirimanModel->getPengirimanWithDetails(),
        ];

        return view('admin/pengiriman/index', $data);
    }

    public function detail($id)
    {
        $pengiriman = $this->pengirimanModel->getPengirimanWithDetails($id);
        
        if (!$pengiriman) {
            return redirect()->to('/admin/pengiriman')->with('error', 'Pengiriman tidak ditemukan');
        }

        $data = [
            'title' => 'Detail Pengiriman',
            'pengiriman' => $pengiriman,
            'barang' => $this->barangModel->getBarangByPengiriman($id),
            'kurir' => $this->kurirModel->findAll(),
        ];

        return view('admin/pengiriman/detail', $data);
    }

    public function updateStatus()
    {
        $id = $this->request->getPost('id_pengiriman');
        $status = $this->request->getPost('status');
        $idKurir = $this->request->getPost('id_kurir');

        $data = ['status' => $status];
        
        if ($idKurir) {
            $data['id_kurir'] = $idKurir;
        }

        if ($this->pengirimanModel->update($id, $data)) {
            return redirect()->back()->with('success', 'Status pengiriman berhasil diupdate');
        }

        return redirect()->back()->with('error', 'Gagal mengupdate status');
    }
}
