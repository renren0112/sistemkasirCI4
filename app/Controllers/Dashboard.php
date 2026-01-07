<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\PenjualanModel;
use App\Models\PembelianModel;
use App\Models\KasModel;
use App\Models\DetailPenjualanModel;

class Dashboard extends BaseController
{
    protected $barangModel;
    protected $penjualanModel;
    protected $pembelianModel;
    protected $kasModel;
    protected $detailPenjualanModel;

    public function __construct()
    {
        $this->barangModel          = new BarangModel();
        $this->penjualanModel       = new PenjualanModel();
        $this->pembelianModel       = new PembelianModel();
        $this->kasModel             = new KasModel();
        $this->detailPenjualanModel = new DetailPenjualanModel();
    }

    public function index()
    {
        // 1. Grafik Harian
        // Mengambil data grafik tanpa print_r/echo agar tidak merusak tampilan
        $penjualanHarian = $this->penjualanModel->getGrafikHarian();
        
        $labels = []; 
        $totals = []; 
        $jumlahHari = date('t'); 
        
        for ($i = 1; $i <= $jumlahHari; $i++) {
            $labels[] = $i;
            $found = false;
            
            if (!empty($penjualanHarian)) {
                foreach ($penjualanHarian as $ph) {
                    if ($ph['tanggal'] == $i) {
                        $totals[] = (int)$ph['total'];
                        $found = true;
                        break;
                    }
                }
            }
            
            if (!$found) $totals[] = 0;
        }

        // 2. Data Dashboard
        $data = [
            'title' => 'Dashboard',
            'total_barang'    => $this->barangModel->countAll(),
            'total_pembelian' => $this->pembelianModel->getTotalBulanIni()['total'] ?? 0,
            'total_penjualan' => $this->penjualanModel->getTotalBulanIni()['total'] ?? 0,
            'saldo_kas'       => $this->kasModel->getSaldo(),
            
            // Grafik JSON (Bersih)
            'grafik_labels' => json_encode($labels),
            'grafik_data'   => json_encode($totals),
            'nama_bulan'    => date('F Y'),

            // Data Tambahan
            'produk_terlaris' => $this->detailPenjualanModel->getProdukTerlaris(),
            'stok_menipis'    => $this->barangModel->getStokMenipis(10)
        ];

        return view('dashboard/index', $data);
    }
}