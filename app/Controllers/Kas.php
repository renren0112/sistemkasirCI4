<?php

namespace App\Controllers;

use App\Controllers\BaseController; // Pastikan use BaseController
use App\Models\KasModel;

class Kas extends BaseController
{
    protected $kasModel;

    public function __construct()
    {
        $this->kasModel = new KasModel();
    }

    // ==========================
    // LIST DATA KAS
    // ==========================
    public function index()
    {
        $data = [
            'title' => 'Data Kas',
            'kas'   => $this->kasModel->orderBy('tanggal', 'ASC')->findAll()
        ];

        return view('kas/index', $data);
    }

    // ==========================
    // FORM TAMBAH
    // ==========================
    public function create()
    {
        $data = [
            'title'      => 'Tambah Transaksi Kas',
            'validation' => \Config\Services::validation()
        ];

        return view('kas/create', $data);
    }

    // ==========================
    // SIMPAN DATA (DISESUAIKAN)
    // ==========================
    public function store()
    {
        // 1. Validasi Input (Sesuai name di form create.php yang baru)
        // Kita ubah 'keterangan' jadi 'akun' karena inputnya sekarang dropdown
        $rules = [
            'tanggal' => 'required',
            'jenis'   => 'required',
            'akun'    => 'required', // Wajib pilih dari dropdown
            'jumlah'  => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            // Tambahkan with('errors') agar pesan error muncul di form
            return redirect()->to('/kas/create')->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Proses Penggabungan Keterangan
        // Kita gabung 'akun' dan 'catatan' agar tersimpan rapi di satu kolom 'keterangan' database
        $akun = $this->request->getPost('akun');       // Contoh: "Biaya Listrik"
        $catatan = $this->request->getPost('catatan'); // Contoh: "Bulan Desember"
        
        $keterangan_final = $akun;
        if (!empty($catatan)) {
            $keterangan_final .= " (" . $catatan . ")";
        }

        // 3. Simpan ke Database
        $this->kasModel->save([
            'tanggal'    => $this->request->getPost('tanggal'),
            'keterangan' => $keterangan_final, // Simpan hasil gabungan disini
            'jenis'      => $this->request->getPost('jenis'),
            'jumlah'     => $this->request->getPost('jumlah')
        ]);

        session()->setFlashdata('success', 'Transaksi kas berhasil ditambahkan');
        return redirect()->to('/kas');
    }

    // ==========================
    // HAPUS DATA
    // ==========================
    public function delete($id)
    {
        $this->kasModel->delete($id);
        session()->setFlashdata('success', 'Transaksi kas berhasil dihapus');
        return redirect()->to('/kas');
    }
}