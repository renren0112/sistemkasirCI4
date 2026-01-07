<?php

namespace App\Models;

use CodeIgniter\Model;

class CmsModel extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /* ================= SETTINGS ================= */
    public function getSettings()
    {
        return $this->db->table('cms_settings')
            ->where('id', 1)
            ->get()
            ->getRowArray();
    }

    /* ================= ABOUT ================= */
    public function getAbout()
    {
        return $this->db->table('cms_about')
            ->where('id', 1)
            ->get()
            ->getRowArray();
    }

    /* ================= SERVICES ================= */
    public function getServices()
    {
        return $this->db->table('cms_services')
            ->get()
            ->getResultArray();
    }

    /* ================= TEAM ================= */
    public function getTeam()
    {
        return $this->db->table('cms_team')
            ->get()
            ->getResultArray();
    }

    /* ================= PORTFOLIO (INI YANG KITA TAMBAHKAN) ================= */
    public function getPortfolio()
    {
        return $this->db->table('cms_portfolio')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();
    }

    /* ================= CONTACT ================= */
    public function getContact()
    {
        return $this->db->table('cms_contact')->where('id', 1)->get()->getRowArray();
    }

    public function updateContact($data)
    {
         return $this->db->table('cms_contact')->where('id', 1)->update($data);
    }

    // Fungsi update settings yang dipakai controller
    public function updateSettings($data)
    {
        return $this->db->table('cms_settings')->where('id', 1)->update($data);
    }
}