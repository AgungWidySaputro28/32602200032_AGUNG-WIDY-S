<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Crud extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = new MahasiswaModel();
    }

    public function index()
    {
        return view('crud/view');
    }

    public function tambah()
    {
        return view('crud/upload');
    }

    public function edit()
    {
        return view('crud/edit');
    }
}
