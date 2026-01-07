<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\PenjualanModel;
use App\Models\DetailPenjualanModel;
use App\Models\KasModel;

class Cek extends Controller
{
    public function index()
    {
        echo "<h1>🕵️‍♂️ DIAGNOSA SISTEM KASIR</h1><hr>";
        
        $db = \Config\Database::connect();

        // 1. CEK KONEKSI DATABASE
        echo "<h3>1. Cek Koneksi Database...</h3>";
        try {
            $db->connect();
            echo "<div style='color:green'>✅ Terhubung ke database: <b>" . $db->database . "</b></div>";
        } catch (\Exception $e) {
            echo "<div style='color:red'>❌ Gagal Konek: " . $e->getMessage() . "</div>";
            die();
        }

        // 2. CEK TABEL FISIK
        echo "<h3>2. Cek Tabel Fisik...</h3>";
        $tables = $db->listTables();
        $required = ['penjualan', 'detail_penjualan', 'kas', 'barang'];
        
        foreach ($required as $table) {
            if (in_array($table, $tables)) {
                echo "<div style='color:green'>✅ Tabel <b>$table</b> DITEMUKAN.</div>";
                
                // Cek kolom id_jual di detail_penjualan
                if ($table == 'detail_penjualan') {
                    if ($db->fieldExists('id_jual', 'detail_penjualan')) {
                        echo "<div style='color:green; margin-left:20px'>✅ Kolom <b>id_jual</b> ada.</div>";
                    } else {
                        echo "<div style='color:red; margin-left:20px'>❌ Kolom <b>id_jual</b> HILANG! (Struktur Salah)</div>";
                    }
                }
            } else {
                echo "<div style='color:red'>❌ Tabel <b>$table</b> HILANG!</div>";
            }
        }

        // 3. TES INSERT MODEL (Simulasi)
        echo "<h3>3. Tes Model & Insert...</h3>";
        
        // A. PenjualanModel
        echo "Testing <b>PenjualanModel</b>... ";
        try {
            $m = new PenjualanModel();
            // Matikan timestamps manual untuk tes
            $dummy = [
                'tanggal' => date('Y-m-d'),
                'total' => 100,
                'kode_barang' => 'TEST', // Anti-gagal
                'qty' => 0,
                'harga_jual' => 0
            ];
            $m->insert($dummy);
            $id = $m->getInsertID();
            if($id) {
                echo "<span style='color:green'>OK (ID: $id)</span><br>";
                // Hapus lagi
                $m->delete($id);
            } else {
                echo "<span style='color:red'>GAGAL (No ID)</span><br>";
                print_r($m->errors());
            }
        } catch (\Exception $e) {
            echo "<span style='color:red'>ERROR: " . $e->getMessage() . "</span><br>";
        }

        // B. DetailPenjualanModel
        echo "Testing <b>DetailPenjualanModel</b>... ";
        try {
            $md = new DetailPenjualanModel();
            // Coba insert dummy (Asumsi ID Jual 1 ada, kalau tidak ada mungkin error FK)
            // Kita matikan FK check dulu
            $db->query("SET FOREIGN_KEY_CHECKS=0");
            
            $dummyDetail = [
                'id_jual' => 99999, // ID Ngawur
                'id_barang' => 99999,
                'harga_satuan' => 1000,
                'qty' => 1,
                'subtotal' => 1000
            ];
            
            if ($md->insert($dummyDetail)) {
                echo "<span style='color:green'>OK</span><br>";
                $md->delete($md->getInsertID());
            } else {
                echo "<span style='color:red'>GAGAL. Error:</span> ";
                print_r($md->errors());
                echo "<br>";
            }
            $db->query("SET FOREIGN_KEY_CHECKS=1");

        } catch (\Exception $e) {
            echo "<span style='color:red'>ERROR: " . $e->getMessage() . "</span><br>";
            echo "<small>Saran: Cek apakah useTimestamps = false di Model?</small><br>";
        }

        // C. KasModel
        echo "Testing <b>KasModel</b>... ";
        try {
            $mk = new KasModel();
            $dummyKas = [
                'tanggal' => date('Y-m-d'),
                'keterangan' => 'Tes Diagnosa',
                'jenis' => 'Masuk',
                'jumlah' => 500
            ];
            if ($mk->save($dummyKas)) {
                echo "<span style='color:green'>OK</span><br>";
                $mk->delete($mk->getInsertID());
            } else {
                echo "<span style='color:red'>GAGAL</span><br>";
            }
        } catch (\Exception $e) {
            echo "<span style='color:red'>ERROR: " . $e->getMessage() . "</span><br>";
            echo "<small>Saran: Cek useTimestamps & updatedField di KasModel.</small><br>";
        }

        echo "<hr><h3>KESIMPULAN:</h3>";
        echo "Jika semua hijau, coba hapus cache: <code>writable/cache</code><br>";
        echo "Jika ada merah, perbaiki sesuai pesan error di atas.";
    }
}