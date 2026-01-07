<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PembelianModel;
use App\Models\DetailPembelianModel;
use App\Models\BarangModel;
use App\Models\KasModel;
use App\Models\SupplierModel; // Tambahkan Model Supplier

class Pembelian extends BaseController
{
    protected $pembelianModel;
    protected $detailModel;
    protected $barangModel;
    protected $kasModel;
    protected $supplierModel; // Property baru
    protected $db;

    public function __construct()
    {
        $this->pembelianModel = new PembelianModel();
        $this->detailModel    = new DetailPembelianModel(); 
        $this->barangModel    = new BarangModel();
        $this->kasModel       = new KasModel();
        $this->supplierModel  = new SupplierModel(); // Inisialisasi
        $this->db             = \Config\Database::connect();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Pembelian',
            // Gunakan fungsi baru untuk ambil data + nama supplier
            'pembelian' => $this->pembelianModel->getPembelianLengkap()
        ];
        return view('pembelian/index', $data);
    }

    public function detail($id_beli)
    {
        // Ambil data header + nama supplier
        $pembelian = $this->pembelianModel
            ->select('pembelian.*, supplier.nama_supplier')
            ->join('supplier', 'supplier.id_supplier = pembelian.id_supplier', 'left')
            ->find($id_beli);

        if (!$pembelian) {
            return redirect()->to('/pembelian');
        }

        $detail = $this->detailModel
            ->select('detail_pembelian.*, barang.nama_barang, barang.kode_barang')
            ->join('barang', 'barang.id_barang = detail_pembelian.id_barang')
            ->where('id_beli', $id_beli)
            ->findAll();

        $data = [
            'title' => 'Detail Pembelian',
            'pembelian' => $pembelian,
            'detail' => $detail
        ];

        return view('pembelian/detail', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Input Pembelian Stok',
            'barang' => $this->barangModel->findAll(),
            'suppliers' => $this->supplierModel->findAll(), // Kirim data supplier ke view
            'validation' => \Config\Services::validation()
        ];
        return view('pembelian/create', $data);
    }

    public function store()
    {
        $barang_ids  = $this->request->getPost('id_barang'); 
        $harga_belis = $this->request->getPost('harga_beli');
        $qtys        = $this->request->getPost('qty');
        $grand_total = $this->request->getPost('total_akhir');
        $id_supplier = $this->request->getPost('id_supplier'); // Ambil ID Supplier

        if (!$barang_ids) {
            return redirect()->back()->with('error', 'Belum ada barang yang dipilih!');
        }

        $this->db->transStart();

        try {
            // 1. Simpan Header Pembelian (Pakai ID Supplier)
            $this->pembelianModel->save([
                'tanggal'     => date('Y-m-d'),
                'id_supplier' => $id_supplier ?: null, // Simpan ID atau Null
                'total'       => $grand_total
            ]);

            $id_beli_baru = $this->pembelianModel->getInsertID();

            // Ambil nama supplier untuk catatan kas
            $nama_supplier = "Umum";
            if($id_supplier) {
                $sup = $this->supplierModel->find($id_supplier);
                $nama_supplier = $sup['nama_supplier'];
            }

            // 2. Simpan Detail
            foreach ($barang_ids as $index => $id_barang) {
                $qty_beli   = $qtys[$index];
                $harga_beli = $harga_belis[$index];
                $subtotal   = $qty_beli * $harga_beli;

                $this->detailModel->save([
                    'id_beli'    => $id_beli_baru,
                    'id_barang'  => $id_barang,
                    'harga_beli' => $harga_beli,
                    'qty'        => $qty_beli,
                    'subtotal'   => $subtotal
                ]);

                $barang = $this->barangModel->find($id_barang);
                $stok_baru = $barang['stok'] + $qty_beli;

                $this->barangModel->update($id_barang, [
                    'stok'       => $stok_baru,
                    'harga_beli' => $harga_beli 
                ]);
            }

            // 3. Catat Kas
            $this->kasModel->save([
                'tanggal'    => date('Y-m-d'),
                'keterangan' => 'Pembelian Stok #' . $id_beli_baru . ' (' . $nama_supplier . ')',
                'jenis'      => 'Keluar',
                'jumlah'     => $grand_total
            ]);

            $this->db->transComplete();

            if ($this->db->transStatus() === FALSE) {
                throw new \Exception('Transaksi gagal disimpan.');
            }

            return redirect()->to('/pembelian')->with('success', 'Pembelian berhasil disimpan!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}