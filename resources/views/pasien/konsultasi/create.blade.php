@extends('layouts.app')

@section('title', 'Tambah Konsultasi')

@section('content')
<div class="container mt-4">
    <h2 class="text-center text-primary mb-4">Tambah Konsultasi Baru 👩‍⚕️</h2>

    <form action="{{ route('konsultasi.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama Bidan</label>
            <input type="text" name="nama_bidan" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Topik Konsultasi</label>
            <input type="text" name="topik" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Konsultasi</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('konsultasi.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
