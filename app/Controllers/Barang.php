<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\SupplierModel; // Load Model Supplier

class Barang extends BaseController
{
    protected $barangModel;
    protected $supplierModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
        $this->supplierModel = new SupplierModel(); // Inisialisasi
    }

    public function index()
    {
        $keyword = $this->request->getGet('search');

        if ($keyword) {
            // Pencarian dengan Supplier juga menggunakan pagination
            $barang = $this->barangModel->select('barang.*, supplier.nama_supplier')
                                        ->join('supplier', 'supplier.id_supplier = barang.id_supplier', 'left')
                                        ->groupStart()
                                            ->like('nama_barang', $keyword)
                                            ->orLike('kode_barang', $keyword)
                                            ->orLike('kategori', $keyword)
                                            ->orLike('supplier.nama_supplier', $keyword)
                                        ->groupEnd();
        } else {
            // Gunakan query lengkap dengan join
            $barang = $this->barangModel->select('barang.*, supplier.nama_supplier')
                                        ->join('supplier', 'supplier.id_supplier = barang.id_supplier', 'left');
        }

        $data = [
            'title'   => 'Data Stok Barang',
            'barang'  => $barang->paginate(10, 'barang'),
            'pager'   => $this->barangModel->pager,
            'keyword' => $keyword
        ];

        return view('barang/index', $data);
    }

    public function create()
    {
        $data = [
            'title'     => 'Tambah Barang',
            'kategori'  => ['Makanan & Minuman',
                            'Sembako & Bumbu',
                            'Perlengkapan Rumah Tangga',
                            'Kesehatan & Kecantikan',
                            'Ibu & Bayi',
                            'Alat Tulis Kantor (ATK)',
                            'Elektronik & Gadget',
                            'Otomotif & Perkakas',
                            'Hobi & Mainan',
                            'Fashion & Aksesoris',
                            'Lainnya'],
            'suppliers' => $this->supplierModel->findAll() // Kirim data supplier ke view
        ];
        return view('barang/create', $data);
    }

    public function store()
    {
        if (!$this->validate([
            'kode_barang' => 'required|is_unique[barang.kode_barang]',
            'nama_barang' => 'required',
            'harga_beli'  => 'required|numeric',
            'harga_jual'  => 'required|numeric',
            'stok'        => 'required|numeric'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->barangModel->save([
            'kode_barang' => $this->request->getPost('kode_barang'),
            'nama_barang' => $this->request->getPost('nama_barang'),
            'kategori'    => $this->request->getPost('kategori'),
            'id_supplier' => $this->request->getPost('id_supplier') ?: null, // Simpan ID Supplier
            'harga_beli'  => $this->request->getPost('harga_beli'),
            'harga_jual'  => $this->request->getPost('harga_jual'),
            'stok'        => $this->request->getPost('stok'),
        ]);

        return redirect()->to('/barang')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title'     => 'Edit Barang',
            'barang'    => $this->barangModel->find($id),
            'kategori'  => ['Alat Tulis', 'Buku', 'Kertas', 'Lainnya'],
            'suppliers' => $this->supplierModel->findAll() // Kirim data supplier
        ];
        return view('barang/edit', $data);
    }

    public function update($id)
    {
        $this->barangModel->update($id, [
            'nama_barang' => $this->request->getPost('nama_barang'),
            'kategori'    => $this->request->getPost('kategori'),
            'id_supplier' => $this->request->getPost('id_supplier') ?: null,
            'harga_beli'  => $this->request->getPost('harga_beli'),
            'harga_jual'  => $this->request->getPost('harga_jual'),
            'stok'        => $this->request->getPost('stok'),
        ]);

        return redirect()->to('/barang')->with('success', 'Barang berhasil diupdate.');
    }

    public function delete($id)
    {
        $this->barangModel->delete($id);
        return redirect()->to('/barang')->with('success', 'Barang berhasil dihapus.');
    }
}