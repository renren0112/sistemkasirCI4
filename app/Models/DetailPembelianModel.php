<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPembelianModel extends Model
{
    protected $table            = 'detail_pembelian';
    protected $primaryKey       = 'id_detail';
    protected $allowedFields    = ['id_beli', 'id_barang', 'harga_beli', 'qty', 'subtotal'];

    protected $useTimestamps = false; 
}