<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BukuModel;

class BukuController extends BaseController
{
    public function index()
    {
        $bukuModel = new BukuModel();
        $data['buku'] = $bukuModel->findAll();
        return view('buku_index', $data);
    }

    public function tambah()
    {
        return view('buku_tambah');
    }

    public function simpan()
    {
        $bukuModel = new BukuModel();
        $bukuModel->save([
            'judul_buku' => $this->request->getPost('judul_buku'),
            'penulis' => $this->request->getPost('penulis'),
            'penerbit' => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
        ]);
        return redirect()->to('/buku');
    }

    public function edit($id)
    {
        $bukuModel = new BukuModel();
        $data['buku'] = $bukuModel->find($id);
        return view('buku_edit', $data);
    }

    public function update($id)
    {
        $bukuModel = new BukuModel();
        $bukuModel->update($id, [
            'judul_buku' => $this->request->getPost('judul_buku'),
            'penulis' => $this->request->getPost('penulis'),
            'penerbit' => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
        ]);
        return redirect()->to('/buku');
    }

    public function hapus($id)
    {
        $bukuModel = new BukuModel();
        $bukuModel->delete($id);
        return redirect()->to('/buku');
    }
}