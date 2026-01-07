<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Repair extends Controller
{
    public function index()
    {
        $db = \Config\Database::connect();

        echo "<h1>🛠️ ALAT PERBAIKAN DATABASE DARURAT</h1><hr>";

        // Cek koneksi database yang dipakai
        echo "<p>Database yang tersambung: <strong>" . $db->database . "</strong></p>";

        try {
            // 1. Matikan Pengecekan Kunci Asing
            $db->query('SET FOREIGN_KEY_CHECKS = 0');
            echo "<p>✅ Foreign Key Checks dimatikan.</p>";

            // 2. Hapus Tabel detail_penjualan (Jika ada/rusak)
            $db->query('DROP TABLE IF EXISTS detail_penjualan');
            echo "<p>✅ Tabel lama 'detail_penjualan' dihapus (Drop).</p>";

            // 3. Buat Ulang Tabel detail_penjualan
            $sql = "CREATE TABLE detail_penjualan (
                id_detail INT AUTO_INCREMENT PRIMARY KEY,
                id_jual INT NOT NULL,
                id_barang INT NOT NULL,
                harga_satuan DECIMAL(15,2) DEFAULT 0,
                qty INT NOT NULL DEFAULT 0,
                subtotal DECIMAL(15,2) DEFAULT 0,
                
                INDEX (id_jual),
                INDEX (id_barang),

                CONSTRAINT fk_fix_jual FOREIGN KEY (id_jual) REFERENCES penjualan(id_jual) ON DELETE CASCADE,
                CONSTRAINT fk_fix_barang FOREIGN KEY (id_barang) REFERENCES barang(id_barang) ON DELETE CASCADE
            ) ENGINE=InnoDB";

            if ($db->query($sql)) {
                echo "<h2 style='color:green'>SUCCESS: Tabel 'detail_penjualan' BERHASIL dibuat! 🎉</h2>";
            } else {
                $error = $db->error();
                echo "<h2 style='color:red'>GAGAL BUAT TABEL: " . $error['message'] . "</h2>";
            }

            // 4. Nyalakan Kunci Asing
            $db->query('SET FOREIGN_KEY_CHECKS = 1');

        } catch (\Exception $e) {
            echo "<h2 style='color:red'>EXCEPTION: " . $e->getMessage() . "</h2>";
        }
    }
}