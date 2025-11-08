@extends('layouts.app')

@section('title', 'Buat Reservasi Baru')

@section('content')
<div class="container">
    <h2 class="mb-4">Buat Reservasi Baru</h2>

    <form action="{{ route('reservasi.store') }}" method="POST" class="card p-4 bg-white shadow-sm">
        @csrf
        <div class="mb-3">
            <label>Nama Pasien</label>
            <input type="text" name="nama_pasien" class="form-control" value="{{ Auth::user()->name }}" required>
        </div>

        <div class="mb-3">
            <label>Jenis Konsultasi</label>
            <select name="jenis_konsultasi" class="form-select" required>
                <option value="">-- Pilih Jenis Konsultasi --</option>
                <option value="Kehamilan">Kehamilan</option>
                <option value="Ibu & Anak">Ibu & Anak</option>
                <option value="Laktasi">Laktasi</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Reservasi</label>
            <input type="date" name="tanggal_reservasi" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Waktu</label>
            <input type="time" name="waktu" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="bi bi-check-circle me-2"></i> Simpan Reservasi
        </button>
        <a href="{{ route('reservasi.index') }}" class="btn btn-secondary ms-2">Kembali</a>
    </form>
</div>
@endsection
php