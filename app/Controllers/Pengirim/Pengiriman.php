<?php

namespace App\Controllers\Pengirim;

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
        $idPengirim = $session->get('id');

        $data = [
            'title' => 'Daftar Pengiriman',
            'pengiriman' => $this->pengirimanModel->getPengirimanByPengirim($idPengirim),
        ];

        return view('pengirim/pengiriman/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Buat Pengiriman Baru',
        ];

        return view('pengirim/pengiriman/create', $data);
    }

    public function store()
    {
        $session = session();
        
        // Validasi data pengiriman
        $rules = [
            'nama_penerima' => 'required|min_length[3]',
            'alamat_penerima' => 'required',
            'no_hp_penerima' => 'required|min_length[10]',
            'tanggal_kirim' => 'required',
            'rute' => 'required',
            'total_biaya' => 'required',
            'nama_barang' => 'required',
            'berat' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Generate kode penerimaan
        $kodePenerimaan = $this->pengirimanModel->generateKodePenerimaan();

        // Data pengiriman
        $dataPengiriman = [
            'id_pengirim' => $session->get('id'),
            'kode_penerimaan' => $kodePenerimaan,
            'nama_penerima' => $this->request->getPost('nama_penerima'),
            'alamat_penerima' => $this->request->getPost('alamat_penerima'),
            'no_hp_penerima' => $this->request->getPost('no_hp_penerima'),
            'tanggal_kirim' => $this->request->getPost('tanggal_kirim'),
            'rute' => $this->request->getPost('rute'),
            'total_biaya' => $this->request->getPost('total_biaya'),
            'status' => 'pending',
        ];

        // Insert pengiriman
        if ($idPengiriman = $this->pengirimanModel->insert($dataPengiriman, true)) {
            // Data barang
            $dataBarang = [
                'id_pengiriman' => $idPengiriman,
                'nama_barang' => $this->request->getPost('nama_barang'),
                'berat' => $this->request->getPost('berat'),
                'deskripsi' => $this->request->getPost('deskripsi'),
            ];

            $this->barangModel->insert($dataBarang);

            return redirect()->to('/pengirim/pengiriman')->with('success', 'Pengiriman berhasil dibuat dengan kode: ' . $kodePenerimaan);
        }

        return redirect()->back()->withInput()->with('error', 'Gagal membuat pengiriman');
    }

    public function detail($id)
    {
        $session = session();
        $pengiriman = $this->pengirimanModel->find($id);

        // Cek apakah pengiriman milik pengirim yang login
        if (!$pengiriman || $pengiriman['id_pengirim'] != $session->get('id')) {
            return redirect()->to('/pengirim/pengiriman')->with('error', 'Pengiriman tidak ditemukan');
        }

        $data = [
            'title' => 'Detail Pengiriman',
            'pengiriman' => $this->pengirimanModel->getPengirimanWithDetails($id),
            'barang' => $this->barangModel->getBarangByPengiriman($id),
        ];

        return view('pengirim/pengiriman/detail', $data);
    }
}
