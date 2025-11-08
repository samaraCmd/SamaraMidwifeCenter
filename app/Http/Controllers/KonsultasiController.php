<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use Illuminate\Http\Request;

class KonsultasiController extends Controller
{
    public function index()
    {
        $konsultasi = Konsultasi::orderBy('tanggal', 'desc')->get();
        return view('pasien.konsultasi.index', compact('konsultasi'));
    }

    public function create()
    {
        return view('pasien.konsultasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bidan' => 'required|string|max:255',
            'topik' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'deskripsi' => 'nullable|string',
        ]);

        Konsultasi::create([
            'nama_bidan' => $request->nama_bidan,
            'topik' => $request->topik,
            'tanggal' => $request->tanggal,
            'deskripsi' => $request->deskripsi,
            'status' => 'Menunggu Konfirmasi',
        ]);

        return redirect()->route('konsultasi.index')->with('success', 'Konsultasi baru berhasil ditambahkan!');
    }
}
