<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index()
    {
        return view('pasien.konsultasi.beranda');
        // pastikan file ini memang ada: resources/views/pasien/konsultasi/beranda.blade.php
    }
}
