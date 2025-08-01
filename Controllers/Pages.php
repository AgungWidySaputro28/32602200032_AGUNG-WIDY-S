<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function about()
    {
        // Data ini bisa dikirim ke view jika diperlukan,
        // tapi untuk contoh ini kita langsung tulis di view.
        // $data['title'] = "About Us";

        // Cukup panggil file view-nya
        return view('about');
    }
}