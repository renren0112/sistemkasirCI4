<?php

namespace App\Models;

use CodeIgniter\Model;

class SupplierModel extends Model
{
    protected $table            = 'supplier';
    protected $primaryKey       = 'id_supplier';
    protected $allowedFields    = ['nama_supplier', 'alamat', 'no_telp', 'keterangan'];

    // Aktifkan timestamp
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Method untuk search
    public function search($keyword)
    {
        return $this->table($this->table)
                    ->like('nama_supplier', $keyword)
                    ->orLike('no_telp', $keyword)
                    ->orLike('alamat', $keyword)
                    ->orLike('keterangan', $keyword);
    }
}