<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CmsModel;

class Frontend extends BaseController
{
    protected $cmsModel;

    public function __construct()
    {
        $this->cmsModel = new CmsModel();
    }

    public function index()
    {
        // Ambil setting (key => value)
        $settings = $this->cmsModel->getSettings();
        $web = [];

        foreach ($settings as $row) {
            $web[$row['key_name']] = $row['value_text'];
        }

        $data = [
            'web'      => $web,
            'services' => $this->cmsModel->getServices(),
            'team'     => $this->cmsModel->getTeam()
        ];

        return view('frontend/index', $data);
    }
}
