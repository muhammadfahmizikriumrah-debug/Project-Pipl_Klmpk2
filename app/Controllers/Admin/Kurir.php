<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KurirModel;

class Kurir extends BaseController
{
    protected $kurirModel;

    public function __construct()
    {
        $this->kurirModel = new KurirModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Kelola Kurir',
            'kurir' => $this->kurirModel->findAll(),
        ];

        return view('admin/kurir/index', $data);
    }

    public function add()
    {
        $rules = [
            'nama_kurir' => 'required|min_length[3]',
            'no_hp' => 'required|min_length[10]',
            'wilayah' => 'required',
            'username' => 'required|is_unique[kurir.username]',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_kurir' => $this->request->getPost('nama_kurir'),
            'no_hp' => $this->request->getPost('no_hp'),
            'wilayah' => $this->request->getPost('wilayah'),
            'username' => $this->request->getPost('username'),
            'password' => $this->request->getPost('password'),
        ];

        if ($this->kurirModel->insert($data)) {
            return redirect()->to('/admin/kurir')->with('success', 'Kurir berhasil ditambahkan');
        }

        return redirect()->back()->with('error', 'Gagal menambahkan kurir');
    }

    public function edit($id)
    {
        $kurir = $this->kurirModel->find($id);
        
        if (!$kurir) {
            return redirect()->to('/admin/kurir')->with('error', 'Kurir tidak ditemukan');
        }

        $data = [
            'nama_kurir' => $this->request->getPost('nama_kurir'),
            'no_hp' => $this->request->getPost('no_hp'),
            'wilayah' => $this->request->getPost('wilayah'),
        ];

        // Update password jika diisi
        $password = $this->request->getPost('password');
        if ($password) {
            $data['password'] = $password;
        }

        if ($this->kurirModel->update($id, $data)) {
            return redirect()->to('/admin/kurir')->with('success', 'Data kurir berhasil diupdate');
        }

        return redirect()->back()->with('error', 'Gagal mengupdate data kurir');
    }

    public function delete($id)
    {
        if ($this->kurirModel->delete($id)) {
            return redirect()->to('/admin/kurir')->with('success', 'Kurir berhasil dihapus');
        }

        return redirect()->back()->with('error', 'Gagal menghapus kurir');
    }
}
