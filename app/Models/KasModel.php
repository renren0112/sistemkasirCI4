<?php

namespace App\Models;

use CodeIgniter\Model;

class KasModel extends Model
{
    protected $table            = 'kas';
    protected $primaryKey       = 'id_kas';
    protected $allowedFields    = ['tanggal', 'keterangan', 'jenis', 'jumlah'];

    // WAJIB FALSE: Matikan fitur tanggal otomatis CI4
    // Biarkan database yang mengisi created_at (DEFAULT CURRENT_TIMESTAMP)
    protected $useTimestamps = false; 
    protected $createdField  = '';
    protected $updatedField  = '';

    public function getSaldo()
    {
        $masuk = $this->selectSum('jumlah')->where('jenis', 'Masuk')->first()['jumlah'] ?? 0;
        $keluar = $this->selectSum('jumlah')->where('jenis', 'Keluar')->first()['jumlah'] ?? 0;
        return $masuk - $keluar;
    }
}