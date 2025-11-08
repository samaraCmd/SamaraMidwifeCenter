@extends('layouts.app')

@section('content')
<div class="container text-center mt-5">
    <h2 class="text-primary">Selamat Datang di Dashboard Pasien 👩‍⚕️</h2>
    <p class="text-muted">Silakan pilih menu di sidebar untuk memulai konsultasi atau melihat jadwal Anda.</p>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Konsultasi</h5>
                    <p>Lihat dan mulai konsultasi baru dengan bidan.</p>
                    <a href="{{ route('konsultasi.index') }}" class="btn btn-outline-primary btn-sm">Buka</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Jadwal</h5>
                    <p>Cek jadwal konsultasi Anda yang sudah dijadwalkan.</p>
                    <a href="{{ route('jadwal.index') }}" class="btn btn-outline-primary btn-sm">Buka</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Edukasi</h5>
                    <p>Baca artikel dan tips seputar kesehatan ibu & anak.</p>
                    <a href="{{ route('edukasi.index') }}" class="btn btn-outline-primary btn-sm">Buka</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
