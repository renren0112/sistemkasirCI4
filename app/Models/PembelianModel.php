<?php

namespace App\Models;

use CodeIgniter\Model;

class PembelianModel extends Model
{
    protected $table            = 'pembelian';
    protected $primaryKey       = 'id_beli';
    
    protected $allowedFields    = ['tanggal', 'total', 'id_supplier'];

    protected $useTimestamps = false;
    protected $createdField  = '';
    protected $updatedField  = '';

    // Fungsi untuk mengambil data pembelian + nama supplier
    public function getPembelianLengkap()
    {
        return $this->select('pembelian.*, supplier.nama_supplier')
                    ->join('supplier', 'supplier.id_supplier = pembelian.id_supplier', 'left') 
                    // PERBAIKAN: Ubah DESC (Terbaru) menjadi ASC (Terkecil/Terlama)
                    ->orderBy('tanggal', 'ASC') 
                    ->findAll();
    }

    public function getTotalBulanIni()
    {
        $currentMonth = date('Y-m');
        return $this->selectSum('total')
            ->like('tanggal', $currentMonth)
            ->first();
    }
}