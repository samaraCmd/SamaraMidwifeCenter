@extends('layouts.app')

@section('title', 'Konsultasi')

@section('content')
<div class="container mt-4">
    <h2 class="text-center text-primary mb-4">Daftar Konsultasi Anda 👩‍⚕️</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="text-end mb-3">
        <a href="{{ route('konsultasi.create') }}" class="btn btn-success">+ Tambah Konsultasi Baru</a>
    </div>

    <table class="table table-bordered text-center">
        <thead class="table-danger">
            <tr>
                <th>No</th>
                <th>Nama Bidan</th>
                <th>Topik</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($konsultasi as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nama_bidan }}</td>
                    <td>{{ $item->topik }}</td>
                    <td>{{ $item->tanggal }}</td>
                    <td>{{ $item->status }}</td>
                    <td>{{ $item->deskripsi ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data konsultasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="text-center mt-3">
        <a href="{{ url('/dashboard') }}" class="btn btn-secondary">← Kembali ke Dashboard</a>
    </div>
</div>
@endsection
