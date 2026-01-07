<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CmsModel;

class Website extends BaseController
{
    protected $cmsModel;
    protected $db;
    protected $imageService;

    public function __construct()
    {
        $this->cmsModel = new CmsModel();
        $this->db = \Config\Database::connect();
        
        // Cek GD Library untuk resize gambar
        if (extension_loaded('gd')) {
            try {
                $this->imageService = \Config\Services::image();
            } catch (\Throwable $e) {
                $this->imageService = null;
            }
        } else {
            $this->imageService = null;
        }
    }

    public function index()
    {
        $data = [
            'title'    => 'Atur Tampilan Website',
            'settings' => $this->cmsModel->getSettings(),
            'services' => $this->cmsModel->getServices(),
            'team'     => $this->cmsModel->getTeam(),
            'about'    => $this->cmsModel->getAbout(),
            // TAMBAHAN: Panggil data portfolio
            'portfolio'=> $this->cmsModel->getPortfolio(),
            'contact'  => $this->db->table('cms_contact')->where('id', 1)->get()->getRowArray(),
        ];

        return view('website/index', $data);
    }

    // --- UPDATE SETTINGS ---
    public function update_settings()
    {
        $data = [
            'nama_toko'       => $this->request->getPost('nama_toko'),
            'hero_title'      => $this->request->getPost('hero_title'),
            'hero_desc'       => $this->request->getPost('hero_desc'),
            'contact_address' => $this->request->getPost('contact_address'),
            'contact_email'   => $this->request->getPost('contact_email'),
            'contact_phone'   => $this->request->getPost('contact_phone'),
        ];

        $this->cmsModel->updateSettings($data);

        return redirect()->to('/website')->with('success', 'Pengaturan berhasil disimpan');
    }

    // --- SERVICE CRUD ---
    public function add_service()
    {
        $this->db->table('cms_services')->insert([
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'icon'        => $this->request->getPost('icon')
        ]);
        return redirect()->to('/website')->with('success', 'Layanan ditambahkan.');
    }

    public function delete_service($id)
    {
        $this->db->table('cms_services')->where('id', $id)->delete();
        return redirect()->to('/website')->with('success', 'Layanan dihapus.');
    }

    // --- TEAM CRUD ---
    public function add_team()
    {
        $data = [
            'name'  => $this->request->getPost('name'),
            'role'  => $this->request->getPost('role'),
            'image' => 'default.jpg'
        ];

        $file = $this->request->getFile('image_file');
        if ($file && $file->isValid() && !$file->hasMoved()) {

            $folder = FCPATH . 'uploads/team';
            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $newName = $file->getRandomName();
            $file->move($folder, $newName);

            // Resize jika GD aktif
            if ($this->imageService) {
                try {
                    $this->imageService->withFile($folder . '/' . $newName)
                        ->resize(600, 600, true, 'width')
                        ->save($folder . '/' . $newName);
                } catch (\Exception $e) {}
            }

            $data['image'] = $newName;
        }

        $this->db->table('cms_team')->insert($data);

        return redirect()->to('/website')->with('success', 'Tim ditambahkan.');
    }

    public function delete_team($id)
    {
        $team = $this->db->table('cms_team')->where('id', $id)->get()->getRowArray();

        if ($team && $team['image'] !== 'default.jpg') {
            $path = FCPATH . 'uploads/team/' . $team['image'];
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $this->db->table('cms_team')->where('id', $id)->delete();

        return redirect()->to('/website')->with('success', 'Tim dihapus.');
    }

    // --- PORTFOLIO CRUD (INI YANG KITA TAMBAHKAN) ---
    public function add_portfolio()
    {
        $data = [
            'title'    => $this->request->getPost('title'),
            'category' => $this->request->getPost('category'),
            'image'    => 'default.jpg',
            'description' => '-'
        ];

        $file = $this->request->getFile('image_file');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            
            // Simpan ke folder assets frontend portfolio
            $folder = FCPATH . 'frontend/assets/img/masonry-portfolio';
            
            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $newName = $file->getRandomName();
            $file->move($folder, $newName);

            // Resize jika GD aktif
            if ($this->imageService) {
                try {
                    $this->imageService->withFile($folder . '/' . $newName)
                        ->resize(800, 1000, true, 'width')
                        ->save($folder . '/' . $newName);
                } catch (\Exception $e) {}
            }

            $data['image'] = $newName;
        }

        $this->db->table('cms_portfolio')->insert($data);
        return redirect()->to('/website')->with('success', 'Portfolio berhasil ditambahkan.');
    }

    public function delete_portfolio($id)
    {
        $item = $this->db->table('cms_portfolio')->where('id', $id)->get()->getRowArray();
        
        // Hapus file gambar jika ada
        if ($item) {
            $path = FCPATH . 'frontend/assets/img/masonry-portfolio/' . $item['image'];
            if (file_exists($path)) {
                unlink($path);
            }
        }
        
        $this->db->table('cms_portfolio')->where('id', $id)->delete();
        return redirect()->to('/website')->with('success', 'Portfolio berhasil dihapus.');
    }

    // --- UPDATE ABOUT ---
    public function update_about()
    {
        $data = [
            'subtitle'     => $this->request->getPost('subtitle'),
            'title'        => $this->request->getPost('title'),
            'description'  => $this->request->getPost('description'),
            'point1_title' => $this->request->getPost('point1_title'),
            'point1_desc'  => $this->request->getPost('point1_desc'),
            'point2_title' => $this->request->getPost('point2_title'),
            'point2_desc'  => $this->request->getPost('point2_desc'),
        ];

        $file = $this->request->getFile('image_file');
        if ($file && $file->isValid()) {
            $name = $file->getRandomName();
            $path = FCPATH . 'frontend/assets/img';
            
            $file->move($path, $name);
            
            if ($this->imageService) {
                try {
                    $this->imageService->withFile($path . '/' . $name)
                        ->resize(800, 800, true, 'width')
                        ->save($path . '/' . $name);
                } catch (\Exception $e) {}
            }
            
            $data['image'] = $name;
        }

        $this->db->table('cms_about')
            ->where('id', 1)
            ->update($data);

        return redirect()->back()->with('success', 'About berhasil diupdate');
    }

    // --- UPDATE CONTACT ---
    public function update_contact()
    {
        $data = [
            'address'   => $this->request->getPost('address'),
            'phone'     => $this->request->getPost('phone'),
            'email'     => $this->request->getPost('email'),
            'map_embed' => $this->request->getPost('map_embed'),
        ];

        $exists = $this->db->table('cms_contact')->where('id', 1)->get()->getRowArray();

        if ($exists) {
            $this->db->table('cms_contact')->where('id', 1)->update($data);
        } else {
            $data['id'] = 1;
            $this->db->table('cms_contact')->insert($data);
        }

        return redirect()->back()->with('success', 'Contact berhasil diperbarui');
    }
}