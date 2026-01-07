<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\CmsModel;

class Home extends BaseController
{
    protected $barangModel;
    protected $cmsModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->cmsModel    = new CmsModel();
    }

    public function index()
{
    $settings = $this->cmsModel->getSettings();

    // Ambil konfigurasi web dari database (jika sudah ada)
    $web = [
        'hero_btn_text' => $settings['hero_btn_text'] ?? "Let's See",
        'hero_video'    => $settings['hero_video'] ?? 'https://www.youtube.com/embed/jDDaplaOz7Q',

        'team_title'      => 'Tim Kami',
        'team_subtitle_1' => 'Orang-orang',
        'team_subtitle_2' => 'Hebat Kami',

        'contact_title'   => 'Kontak',
        'contact_subtitle_1' => 'Hubungi',
        'contact_subtitle_2' => 'Kami Disini'
    ];

    $data = [
        'title'     => $settings['nama_toko'] ?? 'Urban Mart',
        'settings'  => $settings,
        'web'       => $web,

        'about'     => $this->cmsModel->getAbout(),
        'services'  => $this->cmsModel->getServices(),
        'team'      => $this->cmsModel->getTeam(),
        'portfolio' => $this->cmsModel->getPortfolio(),

        'produk'    => $this->barangModel->orderBy('id_barang', 'DESC')->findAll(4),
    ];

    return view('landing/index', $data);
}

}