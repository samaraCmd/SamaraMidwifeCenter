<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EdukasiController extends Controller
{
    public function index()
    {
        $artikels = [
            [
                'judul' => 'Pentingnya ASI Eksklusif untuk Bayi',
                'kategori' => 'Ibu Menyusui',
                'deskripsi' => 'ASI eksklusif selama 6 bulan pertama memberikan manfaat besar untuk daya tahan tubuh dan tumbuh kembang bayi.',
                'gambar' => 'asi.png'
            ],
            [
                'judul' => 'Tips Sehat untuk Ibu Hamil Trimester Pertama',
                'kategori' => 'Kehamilan',
                'deskripsi' => 'Pada trimester pertama, ibu hamil perlu memperhatikan pola makan, istirahat, dan hindari stres.',
                'gambar' => 'ibu-hamil.png'
            ],
            [
                'judul' => 'Mengenal Tahapan Perkembangan Anak Usia Dini',
                'kategori' => 'Perkembangan Anak',
                'deskripsi' => 'Setiap anak tumbuh unik. Kenali tanda-tanda perkembangan agar stimulasi diberikan sesuai usia.',
                'gambar' => 'anak-usia-dini.jpg'
            ]
        ];

        return view('edukasi.index', compact('artikels'));
    }
}
