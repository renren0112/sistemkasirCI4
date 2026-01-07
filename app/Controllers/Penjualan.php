<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PenjualanModel;
use App\Models\DetailPenjualanModel;
use App\Models\BarangModel;
use App\Models\KasModel;

class Penjualan extends BaseController
{
    protected $penjualanModel;
    protected $detailModel;
    protected $barangModel;
    protected $kasModel;
    protected $db;

    public function __construct()
    {
        $this->penjualanModel = new PenjualanModel();
        $this->detailModel    = new DetailPenjualanModel();
        $this->barangModel    = new BarangModel();
        $this->kasModel       = new KasModel();
        $this->db             = \Config\Database::connect();
    }

    // ===============================
    //  LIST PENJUALAN
    // ===============================
    public function index()
    {
        $data = [
            'title' => 'Daftar Penjualan',
            // PERBAIKAN: Mengubah DESC menjadi ASC agar urut dari tanggal terkecil (lama) ke baru
            'penjualan' => $this->penjualanModel
                                ->orderBy('tanggal', 'ASC')
                                ->findAll()
        ];

        return view('penjualan/index', $data);
    }

    // ===============================
    //  DETAIL TRANSAKSI
    // ===============================
    public function detail($id_jual)
    {
        $transaksi = $this->penjualanModel->find($id_jual);
        if (!$transaksi) {
            return redirect()->to('/penjualan');
        }

        $detail = $this->detailModel
            ->select('detail_penjualan.*, barang.nama_barang, barang.kode_barang')
            ->join('barang', 'barang.id_barang = detail_penjualan.id_barang')
            ->where('id_jual', $id_jual)
            ->findAll();

        $data = [
            'title'     => 'Detail Transaksi',
            'transaksi' => $transaksi,
            'detail'    => $detail
        ];

        return view('penjualan/detail', $data);
    }

    // ===============================
    //  FORM PENJUALAN
    // ===============================
    public function create()
    {
        $data = [
            'title'      => 'Transaksi Baru',
            'barang'     => $this->barangModel->where('stok >', 0)->findAll(),
            'validation' => \Config\Services::validation() 
        ];

        return view('penjualan/create', $data);
    }

    // ===============================
    //  SIMPAN PENJUALAN
    // ===============================
    public function store()
    {
        $barang_ids  = $this->request->getPost('id_barang');
        $qtys        = $this->request->getPost('qty');
        $grand_total = $this->request->getPost('total_akhir');

        if (!$barang_ids) {
            return redirect()->back()->with('error', 'Keranjang belanja kosong!');
        }

        $this->db->transStart();

        try {
            // INSERT HEADER
            $this->penjualanModel->insert([
                'tanggal'     => date('Y-m-d'),
                'total'       => $grand_total,
                'kode_barang' => 'MULTI-ITEM', // dummy
                'qty'         => 0,
                'harga_jual'  => 0
            ]);

            $id_jual_baru = $this->penjualanModel->getInsertID();

            // INSERT DETAIL
            foreach ($barang_ids as $index => $id_barang) {

                $qty        = $qtys[$index];
                $barang     = $this->barangModel->find($id_barang);
                $harga      = $barang['harga_jual'];
                $subtotal   = $harga * $qty;

                // CEK STOK
                if ($barang['stok'] < $qty) {
                    throw new \Exception("Stok {$barang['nama_barang']} tidak cukup! Sisa: {$barang['stok']}");
                }

                // Simpan detail
                $this->detailModel->insert([
                    'id_jual'      => $id_jual_baru,
                    'id_barang'    => $id_barang,
                    'harga_satuan' => $harga,
                    'qty'          => $qty,
                    'subtotal'     => $subtotal
                ]);

                // Kurangi stok
                $this->barangModel->kurangiStok($id_barang, $qty);
            }

            // INSERT KAS
            $this->kasModel->save([
                'tanggal'    => date('Y-m-d'),
                'keterangan' => 'Penjualan Faktur #' . $id_jual_baru,
                'jenis'      => 'Masuk',
                'jumlah'     => $grand_total
            ]);

            $this->db->transComplete();

            if (!$this->db->transStatus()) {
                throw new \Exception("Gagal menyimpan transaksi.");
            }

            return redirect()->to('/penjualan')->with('success', 'Transaksi berhasil!');

        } catch (\Exception $e) {

            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // ===============================
    //  CETAK STRUK
    // ===============================
    public function cetak_struk($id_jual)
    {
        $transaksi = $this->penjualanModel->find($id_jual);
        if (!$transaksi) {
            return redirect()->to('/penjualan');
        }

        $detail = $this->detailModel
            ->select('detail_penjualan.*, barang.nama_barang')
            ->join('barang', 'barang.id_barang = detail_penjualan.id_barang')
            ->where('id_jual', $id_jual)
            ->findAll();

        return view('penjualan/struk', [
            'transaksi' => $transaksi,
            'detail'    => $detail
        ]);
    }
}