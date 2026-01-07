<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class User extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen User',
            'users' => $this->userModel->findAll()
        ];
        return view('user/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah User'
        ];
        return view('user/create', $data);
    }

    public function store()
    {
        // Validasi Input
        if (!$this->validate([
            'username' => 'required|is_unique[users.username]',
            'password' => 'required|min_length[4]',
            'level'    => 'required|in_list[admin,petugas]'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Simpan Data - mapping level → role
        $this->userModel->save([
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => $this->request->getPost('level'), // Form: level → DB: role
        ]);

        return redirect()->to('/user')->with('success', 'User berhasil ditambahkan!');
    }

    public function delete($id)
    {
        $this->userModel->delete($id);
        return redirect()->to('/user')->with('success', 'User berhasil dihapus');
    }
    
    public function edit($id)
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->to('/user')->with('error', 'User tidak ditemukan!');
        }

        $data = [
            'title' => 'Edit User',
            'user' => $user
        ];

        return view('user/edit', $data);
    }

    public function update($id)
    {
        $userLama = $this->userModel->find($id);

        if (!$userLama) {
            return redirect()->to('/user')->with('error', 'User tidak ditemukan!');
        }

        // Validasi
        $rules = [
            'level' => 'required|in_list[admin,petugas]'
        ];

        if ($this->request->getPost('username') != $userLama['username']) {
            $rules['username'] = 'required|is_unique[users.username]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Update Data - mapping level → role
        $data = [
            'username' => $this->request->getPost('username'),
            'role'     => $this->request->getPost('level'), // Form: level → DB: role
        ];

        // Update password jika diisi
        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $data);

        return redirect()->to('/user')->with('success', 'User berhasil diperbarui!');
    }
}