@extends('layouts.app')

@section('title', 'Edukasi Ibu & Anak')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-book me-2"></i>Edukasi Ibu & Anak</h2>
    <p class="text-muted">Temukan berbagai artikel bermanfaat untuk menjaga kesehatan ibu dan buah hati Anda 💕</p>

    <div class="row mt-4">
        @foreach ($artikels as $artikel)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0 animate__animated animate__fadeInUp">

                {{-- 🖼️ Gambar artikel --}}
                <img 
                    src="{{ asset('images/' . $artikel['gambar']) }}" 
                    class="card-img-top" 
                    alt="{{ $artikel['judul'] }}" 
                    style="height:200px;object-fit:cover;">

                <div class="card-body">
                    <h5 class="card-title text-danger">{{ $artikel['judul'] }}</h5>
                    <span class="badge bg-light text-dark mb-2">{{ $artikel['kategori'] }}</span>
                    <p class="card-text">{{ $artikel['deskripsi'] }}</p>
                </div>

                <div class="card-footer bg-white text-end">
                    <a href="#" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-bookmark me-1"></i>Baca Selengkapnya
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
