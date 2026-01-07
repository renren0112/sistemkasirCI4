<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PenjualanModel;
use App\Models\PembelianModel;
use App\Models\KasModel;
use App\Models\SupplierModel; 
use App\Models\BarangModel; // Tambahkan Model Barang

class Laporan extends BaseController
{
    protected $penjualanModel;
    protected $pembelianModel;
    protected $kasModel;
    protected $supplierModel; 
    protected $barangModel; // Property baru

    public function __construct()
    {
        $this->penjualanModel = new PenjualanModel();
        $this->pembelianModel = new PembelianModel();
        $this->kasModel       = new KasModel();
        $this->supplierModel  = new SupplierModel(); 
        $this->barangModel    = new BarangModel(); // Inisialisasi
    }

    public function index()
    {
        $data = [
            'title' => 'Menu Laporan',
            // Kirim data barang untuk dropdown filter
            'barang' => $this->barangModel->orderBy('nama_barang', 'ASC')->findAll()
        ];
        return view('laporan/index', $data);
    }

    // --- 1. CETAK PENJUALAN (DENGAN FILTER BARANG) ---
    public function cetak_penjualan()
    {
        $tgl_awal  = $this->request->getPost('tgl_awal');
        $tgl_akhir = $this->request->getPost('tgl_akhir');
        $id_barang = $this->request->getPost('id_barang'); // Ambil filter barang

        $db = \Config\Database::connect();
        $builder = $db->table('penjualan');
        $builder->select('penjualan.*, detail_penjualan.qty, detail_penjualan.harga_satuan, detail_penjualan.subtotal, barang.nama_barang');
        $builder->join('detail_penjualan', 'detail_penjualan.id_jual = penjualan.id_jual');
        $builder->join('barang', 'barang.id_barang = detail_penjualan.id_barang');
        
        // Filter Tanggal
        $builder->where('penjualan.tanggal >=', $tgl_awal);
        $builder->where('penjualan.tanggal <=', $tgl_akhir);
        
        // Filter Barang (Jika dipilih)
        if (!empty($id_barang)) {
            $builder->where('detail_penjualan.id_barang', $id_barang);
        }

        $builder->orderBy('penjualan.tanggal', 'ASC');
        $query = $builder->get();

        $data = [
            'title' => 'Laporan Penjualan',
            'laporan' => $query->getResultArray(),
            'tgl_awal' => $tgl_awal,
            'tgl_akhir' => $tgl_akhir
        ];
        return view('laporan/pdf_penjualan', $data);
    }

    // --- 2. CETAK KAS ---
    public function cetak_kas()
    {
        $tgl_awal = $this->request->getPost('tgl_awal');
        $tgl_akhir = $this->request->getPost('tgl_akhir');

        $laporan = $this->kasModel
            ->where('tanggal >=', $tgl_awal)
            ->where('tanggal <=', $tgl_akhir)
            ->orderBy('tanggal', 'ASC')
            ->findAll();

        $data = [
            'title' => 'Laporan Arus Kas',
            'laporan' => $laporan,
            'tgl_awal' => $tgl_awal,
            'tgl_akhir' => $tgl_akhir
        ];
        return view('laporan/pdf_kas', $data);
    }

    // --- 3. CETAK PEMBELIAN (DENGAN FILTER BARANG) ---
    public function cetak_pembelian()
    {
        $tgl_awal  = $this->request->getPost('tgl_awal');
        $tgl_akhir = $this->request->getPost('tgl_akhir');
        $id_barang = $this->request->getPost('id_barang'); // Ambil filter barang

        $db = \Config\Database::connect();
        $builder = $db->table('detail_pembelian');
        $builder->select('detail_pembelian.*, pembelian.tanggal, pembelian.id_supplier, barang.nama_barang, barang.kode_barang, supplier.nama_supplier');
        $builder->join('pembelian', 'pembelian.id_beli = detail_pembelian.id_beli');
        $builder->join('barang', 'barang.id_barang = detail_pembelian.id_barang');
        $builder->join('supplier', 'supplier.id_supplier = pembelian.id_supplier', 'left');
        
        // Filter Tanggal
        $builder->where('pembelian.tanggal >=', $tgl_awal);
        $builder->where('pembelian.tanggal <=', $tgl_akhir);
        
        // Filter Barang (Jika dipilih)
        if (!empty($id_barang)) {
            $builder->where('detail_pembelian.id_barang', $id_barang);
        }

        $builder->orderBy('pembelian.tanggal', 'ASC');
        $query = $builder->get();

        $data = [
            'title' => 'Laporan Pembelian',
            'laporan' => $query->getResultArray(),
            'tgl_awal' => $tgl_awal,
            'tgl_akhir' => $tgl_akhir
        ];
        return view('laporan/pdf_pembelian', $data);
    }

    // --- 4. CETAK SUPPLIER ---
    public function cetak_supplier()
    {
        $supplier = $this->supplierModel->findAll();
        $data = [
            'title' => 'Laporan Data Supplier',
            'supplier' => $supplier,
            'tanggal_cetak' => date('Y-m-d')
        ];
        return view('laporan/pdf_supplier', $data);
    }

    // --- 5. CETAK LABA PER ITEM (DENGAN FILTER BARANG) ---
    public function cetak_laba_item()
    {
        $tgl_awal  = $this->request->getPost('tgl_awal');
        $tgl_akhir = $this->request->getPost('tgl_akhir');
        $id_barang = $this->request->getPost('id_barang'); // Filter barang juga disini

        $db = \Config\Database::connect();
        
        $builder = $db->table('detail_penjualan');
        $builder->select('
            penjualan.tanggal, 
            barang.nama_barang, 
            barang.kode_barang,
            barang.harga_beli as hpp,
            detail_penjualan.qty,
            detail_penjualan.harga_satuan as harga_jual,
            (detail_penjualan.harga_satuan - barang.harga_beli) * detail_penjualan.qty as laba
        ');
        $builder->join('penjualan', 'penjualan.id_jual = detail_penjualan.id_jual');
        $builder->join('barang', 'barang.id_barang = detail_penjualan.id_barang');
        $builder->where('penjualan.tanggal >=', $tgl_awal);
        $builder->where('penjualan.tanggal <=', $tgl_akhir);
        
        if (!empty($id_barang)) {
            $builder->where('detail_penjualan.id_barang', $id_barang);
        }

        $builder->orderBy('penjualan.tanggal', 'ASC');
        
        $query = $builder->get();

        $data = [
            'title' => 'Laporan Laba Per Item',
            'laporan' => $query->getResultArray(),
            'tgl_awal' => $tgl_awal,
            'tgl_akhir' => $tgl_akhir
        ];

        return view('laporan/pdf_laba_item', $data);
    }

    // --- 6. CETAK LABA RUGI ---
    public function cetak_laba_rugi()
    {
        $tgl_awal = $this->request->getPost('tgl_awal');
        $tgl_akhir = $this->request->getPost('tgl_akhir');
        $db = \Config\Database::connect();

        $omzet = $this->penjualanModel
            ->selectSum('total')
            ->where('tanggal >=', $tgl_awal)
            ->where('tanggal <=', $tgl_akhir)
            ->first()['total'] ?? 0;

        $queryHPP = $db->table('detail_penjualan')
            ->select('SUM(detail_penjualan.qty * barang.harga_beli) as total_hpp')
            ->join('barang', 'barang.id_barang = detail_penjualan.id_barang')
            ->join('penjualan', 'penjualan.id_jual = detail_penjualan.id_jual')
            ->where('penjualan.tanggal >=', $tgl_awal)
            ->where('penjualan.tanggal <=', $tgl_akhir)
            ->get()->getRowArray();
        
        $hpp = $queryHPP['total_hpp'] ?? 0;

        $biaya = $this->kasModel
            ->selectSum('jumlah')
            ->where('jenis', 'Keluar')
            ->notLike('keterangan', 'Pembelian Stok') 
            ->where('tanggal >=', $tgl_awal)
            ->where('tanggal <=', $tgl_akhir)
            ->first()['jumlah'] ?? 0;

        $pendapatan_lain = $this->kasModel
            ->selectSum('jumlah')
            ->where('jenis', 'Masuk')
            ->notLike('keterangan', 'Penjualan Faktur')
            ->notLike('keterangan', 'Modal')
            ->where('tanggal >=', $tgl_awal)
            ->where('tanggal <=', $tgl_akhir)
            ->first()['jumlah'] ?? 0;

        $data = [
            'title' => 'Laporan Laba Rugi',
            'tgl_awal' => $tgl_awal,
            'tgl_akhir' => $tgl_akhir,
            'omzet' => $omzet,
            'hpp' => $hpp,
            'biaya' => $biaya,
            'pendapatan_lain' => $pendapatan_lain,
            'laba_kotor' => $omzet - $hpp,
            'laba_bersih' => ($omzet - $hpp + $pendapatan_lain) - $biaya
        ];

        return view('laporan/pdf_laba_rugi', $data);
    }
}