<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table            = 'barang';
    protected $primaryKey       = 'id_barang';
    
    // Tambahkan 'id_supplier'
    protected $allowedFields    = ['kode_barang', 'nama_barang', 'kategori', 'id_supplier', 'stok', 'harga_beli', 'harga_jual'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Fungsi Ambil Barang + Nama Supplier
    public function getBarangLengkap()
    {
        return $this->select('barang.*, supplier.nama_supplier')
                    ->join('supplier', 'supplier.id_supplier = barang.id_supplier', 'left')
                    ->findAll();
    }
    
    // ... Fungsi stok lainnya tetap sama ...
    public function kurangiStok($id_barang, $qty_terjual)
    {
        $barang = $this->find($id_barang);
        if ($barang && $barang['stok'] >= $qty_terjual) {
            $stok_baru = $barang['stok'] - $qty_terjual;
            return $this->update($id_barang, ['stok' => $stok_baru]);
        }
        return false;
    }

    public function getStokMenipis($batas = 10)
    {
        return $this->where('stok <=', $batas)->where('stok >', 0)->orderBy('stok', 'ASC')->limit(5)->findAll();
    }
}