<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SupplierModel;

class Supplier extends BaseController
{
    protected $supplierModel;

    public function __construct()
    {
        $this->supplierModel = new SupplierModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        
        if ($keyword) {
            $supplier = $this->supplierModel->search($keyword);
        } else {
            $supplier = $this->supplierModel;
        }
        
        $data = [
            'title' => 'Data Supplier',
            'supplier' => $supplier->paginate(10, 'supplier'),
            'pager' => $this->supplierModel->pager,
            'keyword' => $keyword
        ];
        
        return view('supplier/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Supplier'
        ];
        return view('supplier/create', $data);
    }

    public function store()
    {
        if (!$this->validate([
            'nama_supplier' => 'required',
            'no_telp'       => 'required'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->supplierModel->save([
            'nama_supplier' => $this->request->getPost('nama_supplier'),
            'alamat'        => $this->request->getPost('alamat'),
            'no_telp'       => $this->request->getPost('no_telp'),
            'keterangan'    => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/supplier')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $supplier = $this->supplierModel->find($id);
        
        if (!$supplier) {
            return redirect()->to('/supplier')->with('error', 'Data tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Supplier',
            'supplier' => $supplier
        ];
        return view('supplier/edit', $data);
    }

    public function update($id)
    {
        $this->supplierModel->update($id, [
            'nama_supplier' => $this->request->getPost('nama_supplier'),
            'alamat'        => $this->request->getPost('alamat'),
            'no_telp'       => $this->request->getPost('no_telp'),
            'keterangan'    => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/supplier')->with('success', 'Data supplier berhasil diupdate.');
    }

    public function delete($id)
    {
        $this->supplierModel->delete($id);
        return redirect()->to('/supplier')->with('success', 'Supplier berhasil dihapus.');
    }
}