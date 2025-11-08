@extends('layouts.app')

@section('title', 'Jadwal & Reservasi')

@section('content')
<div class="container">
    <h2 class="mb-4">Jadwal & Reservasi</h2>

    <a href="{{ route('reservasi.create') }}" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle me-2"></i> Buat Reservasi Baru
    </a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered bg-white">
        <thead class="table-pink text-center">
            <tr>
                <th>#</th>
                <th>Nama Pasien</th>
                <th>Jenis Konsultasi</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reservasis as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_pasien }}</td>
                    <td>{{ $item->jenis_konsultasi }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_reservasi)->format('d M Y') }}</td>
                    <td>{{ $item->waktu }}</td>
                    <td>
                        @if ($item->status == 'Menunggu')
                            <span class="badge bg-warning text-dark">{{ $item->status }}</span>
                        @elseif ($item->status == 'Dikonfirmasi')
                            <span class="badge bg-success">{{ $item->status }}</span>
                        @elseif ($item->status == 'Dibatalkan')
                            <span class="badge bg-danger">{{ $item->status }}</span>
                        @else
                            <span class="badge bg-secondary">{{ $item->status }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data reservasi</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
