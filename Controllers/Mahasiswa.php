<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Mahasiswa extends BaseController
{
    /**
     * Menampilkan halaman formulir. (Tidak ada perubahan di sini)
     */
    public function create()
    {
        helper('form'); 
        return view('mahasiswa_form');
    }

    /**
     * Menerima data dari form dan menampilkannya di view baru.
     * Method: POST (INI BAGIAN YANG DIUBAH)
     */
    public function store()
    {
        // 1. Menyiapkan data yang diterima dari form ke dalam sebuah array
        $data = [
            'judul' => 'Hasil Form', // Tambahan judul untuk di view
            'nama' => $this->request->getPost('nama'),
            'nim' => $this->request->getPost('nim'),
            'kelas' => $this->request->getPost('kelas'),
            'matakuliah' => $this->request->getPost('matakuliah'),
            'dosen_pengampu' => $this->request->getPost('dosen_pengampu'),
            'asisten_praktikum' => $this->request->getPost('asisten_praktikum')
        ];

        // 2. Melemparkan data ke view 'hasil_form.php' untuk ditampilkan
        return view('hasil_form', $data);
    }
}