<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPenjualanModel extends Model
{
    protected $table            = 'detail_penjualan';
    protected $primaryKey       = 'id_detail';
    protected $allowedFields    = ['id_jual', 'id_barang', 'harga_satuan', 'qty', 'subtotal'];

    // --- PENTING: TETAP MATIKAN TIMESTAMP ---
    // Agar input transaksi tetap lancar dan tidak error "Unknown column updated_at"
    protected $useTimestamps = false; 
    protected $createdField  = '';
    protected $updatedField  = '';

    // --- FUNGSI DASHBOARD (YANG HILANG) ---
    // Fungsi ini wajib ada karena dipanggil oleh Dashboard Controller
    public function getProdukTerlaris()
    {
        $bulanIni = date('Y-m');
        
        // Query untuk mencari 5 barang paling laku bulan ini
        return $this->db->table('detail_penjualan')
            ->select('barang.nama_barang, barang.kode_barang, SUM(detail_penjualan.qty) as total_terjual')
            ->join('barang', 'barang.id_barang = detail_penjualan.id_barang')
            ->join('penjualan', 'penjualan.id_jual = detail_penjualan.id_jual')
            ->like('penjualan.tanggal', $bulanIni) // Filter Bulan Ini
            ->groupBy('detail_penjualan.id_barang')
            ->orderBy('total_terjual', 'DESC') // Urutkan dari yang terbanyak
            ->limit(5) // Ambil 5 saja
            ->get()->getResultArray();
    }
}