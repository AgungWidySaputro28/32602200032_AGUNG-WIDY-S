<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel; // Jangan lupa use modelnya

class MahasiswaController extends BaseController
{
    /**
     * Menampilkan form untuk menambah data
     */
    public function tambah()
    {
        return view('mahasiswa_tambah');
    }

    /**
     * Menyimpan data dari form
     */
    public function simpan()
    {
        // Panggil model
        $mahasiswaModel = new MahasiswaModel();

        // Ambil data dari form dan simpan ke database
        $mahasiswaModel->save([
            'nim' => $this->request->getPost('nim'),
            'nama' => $this->request->getPost('nama'),
            'prodi' => $this->request->getPost('prodi'),
            'universitas' => $this->request->getPost('universitas'),
            'nomor_handphone' => $this->request->getPost('nomor_handphone'),
        ]);

        // Redirect kembali ke halaman form (atau halaman daftar mahasiswa jika ada)
        // dengan pesan sukses
        return redirect()->to('/mahasiswa/tambah')->with('success', 'Data Mahasiswa Berhasil Disimpan!');
    }
    /**
     * Menampilkan data mahasiswa dari database
     */
    public function index()
    {
        // 1. Panggil model
        $mahasiswaModel = new MahasiswaModel();

        // 2. Ambil semua data dari tabel dan simpan di variabel
        $data['mahasiswa'] = $mahasiswaModel->findAll();

        // 3. Kirim data ke view
        return view('mahasiswa_index', $data);
    }
    /**
     * Menampilkan form untuk mengedit data berdasarkan NIM
     */
    public function edit($nim)
    {
        $mahasiswaModel = new \App\Models\MahasiswaModel();
        
        // Ambil data mahasiswa spesifik berdasarkan NIM
        $data['mahasiswa'] = $mahasiswaModel->find($nim);

        // Jika data tidak ditemukan, tampilkan error 404
        if (!$data['mahasiswa']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Mahasiswa dengan NIM ' . $nim . ' tidak ditemukan');
        }

        // Tampilkan view form edit dengan data yang sudah ada
        return view('mahasiswa_edit', $data);
    }

    /**
     * Memperbarui data di database
     */
    public function update($nim)
    {
        $mahasiswaModel = new \App\Models\MahasiswaModel();

        // Ambil data dari form
        $dataToUpdate = [
            'nama' => $this->request->getPost('nama'),
            'prodi' => $this->request->getPost('prodi'),
            'universitas' => $this->request->getPost('universitas'),
            'nomor_handphone' => $this->request->getPost('nomor_handphone'),
        ];
        
        // Update data di database melalui model
        $mahasiswaModel->update($nim, $dataToUpdate);

        // Redirect kembali ke halaman daftar mahasiswa
        return redirect()->to('/mahasiswa')->with('success', 'Data Mahasiswa Berhasil Diperbarui!');
    }
    /**
     * Menghapus data mahasiswa berdasarkan NIM
     */
    public function hapus($nim)
    {
        // Panggil model
        $mahasiswaModel = new \App\Models\MahasiswaModel();
        
        // Hapus data dari database melalui model
        $mahasiswaModel->delete($nim);

        // Redirect kembali ke halaman daftar mahasiswa dengan pesan sukses
        return redirect()->to('/mahasiswa')->with('success', 'Data Mahasiswa Berhasil Dihapus!');
    }
}
