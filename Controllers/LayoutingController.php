<?php

namespace App\Controllers;

// Pastikan baris ini ada
use App\Controllers\BaseController; 

class LayoutingController extends BaseController
{
    public function index()
    {
        // Hilangkan .php dari nama view
        return view('Agung_32602200032');
    }
}