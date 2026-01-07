<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ContactModel;

class Contact extends BaseController
{
    protected $contactModel;

    public function __construct()
    {
        // Pastikan Model ini sudah diload
        $this->contactModel = new ContactModel();
    }

    // --- 1. UNTUK PENGUNJUNG (PUBLIC) ---
    // Dipanggil saat klik tombol "Send Message" di halaman depan
    public function send()
    {
        // Validasi input
        if (!$this->validate([
            'name'    => 'required',
            'email'   => 'required|valid_email',
            'subject' => 'required',
            'message' => 'required'
        ])) {
            return redirect()->to('/#contact')->with('error', 'Gagal kirim pesan. Pastikan semua data terisi dengan benar.');
        }

        // Ambil data dari form
        $data = [
            'name'       => $this->request->getPost('name'),
            'email'      => $this->request->getPost('email'),
            'subject'    => $this->request->getPost('subject'),
            'message'    => $this->request->getPost('message'),
            'created_at' => date('Y-m-d H:i:s')
        ];

        // Simpan ke database
        $this->contactModel->insert($data);

        // Kembalikan ke halaman depan
        return redirect()->to('/#contact')->with('success', 'Pesan Anda telah terkirim. Terima kasih!');
    }

    // --- 2. UNTUK ADMIN (BACKEND) ---
    // Dipanggil saat admin buka menu "Inbox Pesan"
    public function index()
    {
        $data = [
            'title'    => 'Kotak Masuk Pesan',
            // Ambil semua pesan urut dari yang terbaru
            'contacts' => $this->contactModel->orderBy('created_at', 'DESC')->findAll()
        ];

        // Tampilkan view contact.php yang sudah Anda upload
        return view('contact', $data); 
    }

    // Hapus pesan
    public function delete($id)
    {
        $this->contactModel->delete($id);
        return redirect()->to('/website/contact')->with('success', 'Pesan berhasil dihapus.');
    }
}