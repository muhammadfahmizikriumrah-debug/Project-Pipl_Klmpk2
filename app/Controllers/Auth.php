<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\KurirModel;

class Auth extends BaseController
{
    protected $userModel;
    protected $kurirModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->kurirModel = new KurirModel();
        $this->session = session();
    }

    public function login()
    {
        // Redirect if already logged in
        if ($this->session->get('isLoggedIn')) {
            return $this->redirectToDashboard();
        }

        $data = [
            'title' => 'Login - Sistem Pengiriman Barang'
        ];

        return view('auth/login', $data);
    }

    public function attemptLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $userType = $this->request->getPost('user_type'); // admin, pengirim, kurir

        // Cek apakah kurir atau user biasa
        if ($userType === 'kurir') {
            $user = $this->kurirModel->getKurirByUsername($username);
            $role = 'kurir';
            $id = $user['id_kurir'] ?? null;
            $nama = $user['nama_kurir'] ?? null;
        } else {
            $user = $this->userModel->getUserByUsername($username);
            $role = $user['role'] ?? null;
            $id = $user['id_user'] ?? null;
            $nama = $user['nama'] ?? null;
        }

        if ($user && password_verify($password, $user['password'])) {
            // Set session
            $sessionData = [
                'id'          => $id,
                'username'    => $username,
                'nama'        => $nama,
                'role'        => $role,
                'isLoggedIn'  => true
            ];

            $this->session->set($sessionData);

            return redirect()->to($this->getDashboardUrl($role))
                           ->with('success', 'Login berhasil! Selamat datang ' . $nama);
        }

        return redirect()->back()
                       ->with('error', 'Username atau password salah')
                       ->withInput();
    }

    public function register()
    {
        $data = [
            'title' => 'Registrasi - Sistem Pengiriman Barang'
        ];

        return view('auth/register', $data);
    }

    public function attemptRegister()
    {
        $rules = [
            'nama'              => 'required|min_length[3]',
            'username'          => 'required|min_length[3]|is_unique[users.username]',
            'password'          => 'required|min_length[6]',
            'password_confirm'  => 'required|matches[password]',
            'alamat'            => 'required',
            'no_hp'             => 'required|min_length[10]',
            'no_identitas'      => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                           ->withInput()
                           ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'          => $this->request->getPost('nama'),
            'username'      => $this->request->getPost('username'),
            'password'      => $this->request->getPost('password'),
            'alamat'        => $this->request->getPost('alamat'),
            'no_hp'         => $this->request->getPost('no_hp'),
            'no_identitas'  => $this->request->getPost('no_identitas'),
            'role'          => 'pengirim'
        ];

        if ($this->userModel->insert($data)) {
            return redirect()->to('/auth/login')
                           ->with('success', 'Registrasi berhasil! Silakan login');
        }

        return redirect()->back()
                       ->withInput()
                       ->with('error', 'Registrasi gagal! Silakan coba lagi');
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/')->with('success', 'Logout berhasil');
    }

    private function redirectToDashboard()
    {
        $role = $this->session->get('role');
        return redirect()->to($this->getDashboardUrl($role));
    }

    private function getDashboardUrl($role)
    {
        $urls = [
            'admin'     => '/admin/dashboard',
            'pengirim'  => '/pengirim/dashboard',
            'kurir'     => '/kurir/dashboard'
        ];

        return $urls[$role] ?? '/';
    }
}
