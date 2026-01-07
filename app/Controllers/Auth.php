<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = session();
    }

    public function index()
    {
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        $data = [
            'title' => 'Login - Sistem Kasir Toko Makmur'
        ];
        
        return view('auth/login', $data);
    }

    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $this->userModel->where('username', $username)->first();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                
                $userRole = $user['role'] ?? 'petugas'; 

                $sessData = [
                    'id_user'    => $user['id_user'],
                    'username'   => $user['username'],
                    'nama'       => $user['nama_lengkap'],
                    'level'      => $userRole, 
                    'isLoggedIn' => true
                ];
                
                $this->session->set($sessData);
                return redirect()->to('/dashboard');
            }
        }

        return redirect()->to('/')->with('error', 'Username atau Password salah!');
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/');
    }

    // --- FITUR LUPA PASSWORD ---
    
    // 1. Tampilkan Halaman
    public function forgotPassword() 
    { 
        $data = [
            'title' => 'Lupa Password - Sistem Kasir'
        ];
        return view('auth/forgot_password', $data);
    }
    
    // 2. Proses Reset (Sederhana: Reset jadi 1234)
    public function processForgotPassword() 
    { 
        $username = $this->request->getPost('username');
        
        // Cari user
        $user = $this->userModel->where('username', $username)->first();
        
        if($user) {
            // Reset password ke default "1234"
            $newPassword = password_hash('1234', PASSWORD_DEFAULT);
            
            $this->userModel->update($user['id_user'], [
                'password' => $newPassword
            ]);
            
            return redirect()->to('/login')->with('success', 'Password berhasil direset menjadi "1234". Silakan login.');
        } else {
            return redirect()->back()->with('error', 'Username tidak ditemukan!');
        }
    }
}