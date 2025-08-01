<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table            = 'tb_buku';
    protected $primaryKey       = 'id_buku';
    protected $allowedFields    = ['judul_buku', 'penulis', 'penerbit', 'tahun_terbit'];
}