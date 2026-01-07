<?php

namespace App\Models;

use CodeIgniter\Model;

class PenjualanModel extends Model
{
    protected $table            = 'penjualan';
    protected $primaryKey       = 'id_jual'; 
    
    // Kita izinkan SEMUA kolom (termasuk kolom lama) agar fleksibel
    protected $allowedFields    = ['tanggal', 'kode_barang', 'qty', 'harga_jual', 'total'];

    // --- WAJIB: MATIKAN TIMESTAMP ---
    // Agar CI4 tidak error mencari kolom 'updated_at' yang mungkin tidak ada
    protected $useTimestamps = false; 
    protected $createdField  = '';
    protected $updatedField  = '';

    // Fungsi Dashboard (Total Penjualan Bulan Ini)
    public function getTotalBulanIni()
    {
        $currentMonth = date('Y-m');
        return $this->selectSum('total')
            ->like('tanggal', $currentMonth)
            ->first();
    }

    // Fungsi Grafik Harian (Untuk Dashboard)
    public function getGrafikHarian()
    {
        $bulanIni = date('Y-m');
        return $this->select("DATE_FORMAT(tanggal, '%e') as tanggal, SUM(total) as total")
            ->like('tanggal', $bulanIni)
            ->groupBy("DATE_FORMAT(tanggal, '%e')")
            ->orderBy('tanggal', 'ASC')
            ->findAll();
    }
}