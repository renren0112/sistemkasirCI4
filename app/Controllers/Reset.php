<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Reset extends Controller
{
    public function index()
    {
        $cachePath = WRITEPATH . 'cache/';
        $files = glob($cachePath . '*'); // Ambil semua file di folder cache
        
        echo "<h1>🧹 MEMBERSIHKAN SYSTEM CACHE</h1><hr>";
        
        $count = 0;
        foreach ($files as $file) {
            if (is_file($file) && basename($file) !== 'index.html' && basename($file) !== '.htaccess') {
                if (unlink($file)) {
                    echo "Dihapus: " . basename($file) . "<br>";
                    $count++;
                } else {
                    echo "<span style='color:red'>Gagal hapus: " . basename($file) . "</span><br>";
                }
            }
        }

        echo "<hr>";
        echo "<h3>✅ BERHASIL! $count file cache telah dibersihkan.</h3>";
        echo "<p>Sekarang CodeIgniter dipaksa membaca ulang struktur database yang baru.</p>";
        echo "<a href='" . base_url('penjualan/create') . "' style='font-size:20px; font-weight:bold'>KLIK DISINI UNTUK COBA TRANSAKSI LAGI >></a>";
    }
}