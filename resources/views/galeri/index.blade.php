@extends('layouts.main')

@section('title', 'Galeri')

@section('content')
@php
// =========================
// DAFTAR FOTO GALERI
// =========================
$galleries = [
    ['name' => 'Tim Futsal Santri Thayyiba',          'image' => 'images/gallery/olahraga.jpg'],
    ['name' => 'Apel Tahunan Pesantren Thayyiba',       'image' => 'images/gallery/apel.jpg'],
    ['name' => 'Suasana Santri Ke Kelas',           'image' => 'images/gallery/pergi.jpg'],
    ['name' => 'Kunjungan Santri Ke Perpustakaan Proklamator Bung Hatta Bukittinggi',     'image' => 'images/gallery/perpus.jpg'],
    ['name' => 'Foto Bersama Pengasuh Pesantren dan Buya Marfendi',         'image' => 'images/gallery/buya.jpg'],
    ['name' => 'Kegiatan Tanding Futsal Antar Kamar','image' => 'images/gallery/futsal.jpg'],
    ['name' => 'Kegiatan Idul Adha 1446 H',         'image' => 'images/gallery/kurban.jpg'],
    ['name' => 'Pengambilan Lapor dan Silahturahmi Bersama Wali Santri',     'image' => 'images/gallery/lapor.jpg'],
    ['name' => 'Lomba Buka Buku Rahiqul Makhtum',    'image' => 'images/gallery/lomba.jpg'],
    ['name' => 'Rihlah Santri Ke Warisan Budaya Sawah Lunto',    'image' => 'images/gallery/rehlah.jpg'],
    ['name' => 'Apel Hari Santri',    'image' => 'images/gallery/apelsantri.jpg'],
    // ➡️ Tambahkan foto baru di bawah ini
];
@endphp

<div class="galeri-wrapper">
    <div class="container">
        <h1 class="galeri-title">
            <span>Galeri Kegiatan Pesantren</span>
        </h1>

        {{-- Grid Galeri --}}
        <div class="row g-4" id="galeri-grid">
            @foreach($galleries as $index => $gallery)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 galeri-card {{ $index >= 8 ? 'hidden-item' : '' }}">
                <div class="galeri-box shadow-lg">
                    <div class="galeri-image">
                        <img src="{{ asset($gallery['image']) }}" alt="{{ $gallery['name'] }}">
                    </div>
                    {{-- Nama galeri di bawah gambar --}}
                    <div class="galeri-caption">
                        <h5>{{ $gallery['name'] }}</h5>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Tombol Lihat Lebih Banyak --}}
        @if(count($galleries) > 8)
        <div class="text-center mt-5">
            <button id="loadMoreBtn" class="btn btn-lg btn-gradient px-5 py-3 fw-bold">
                <i class="fa fa-images me-2"></i> Lihat Lebih Banyak
            </button>
        </div>
        @endif
    </div>
</div>

{{-- ==== CSS ==== --}}
<style>
/* ===== WRAPPER ===== */
.galeri-wrapper {
    background: linear-gradient(135deg, #fff8f8 0%, #ffeaea 100%);
    padding: 80px 20px;
    min-height: 100vh;
}

/* ===== TITLE ===== */
.galeri-title {
    text-align: center;
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 60px;
    color: #b80000;
    letter-spacing: 2px;
    position: relative;
}
.galeri-title span::after {
    content: '';
    display: block;
    width: 120px;
    height: 4px;
    background: #ffcc00;
    margin: 12px auto 0;
    border-radius: 3px;
}

/* ===== CARD ===== */
.galeri-box {
    border-radius: 18px;
    overflow: hidden;
    background: #fff;
    transition: transform 0.35s ease, box-shadow 0.35s ease;
    text-align: center;
}
.galeri-box:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 20px rgba(0,0,0,0.12);
}
.galeri-image img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: transform 0.4s ease;
}
.galeri-box:hover img {
    transform: scale(1.04);
}

/* ===== CAPTION (Nama Galeri) ===== */
.galeri-caption {
    background: #ffffff;
    padding: 14px 8px 18px;
    position: relative;
    top: -6px; /* dinaikkan sedikit */
}
.galeri-caption h5 {
    font-size: 18px;
    font-weight: 700;
    margin: 0;
    color: #b80000;
    letter-spacing: 0.5px;
}

/* ===== BUTTON ===== */
.btn-gradient {
    background: linear-gradient(45deg, #b80000, #ff0000);
    color: #fff;
    border: none;
    border-radius: 50px;
    transition: all 0.3s ease;
}
.btn-gradient:hover {
    background: linear-gradient(45deg, #ff0000, #b80000);
    color: #fff;
}

/* Hidden items */
.hidden-item { display: none; }

/* Responsive tweaks */
@media (max-width: 576px) {
    .galeri-title { font-size: 36px; }
    .galeri-image img { height: 200px; }
}
</style>

{{-- ==== JS ==== --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    const btn = document.getElementById('loadMoreBtn');
    if (!btn) return;
    btn.addEventListener('click', function () {
        document.querySelectorAll('.hidden-item').forEach(el => el.classList.remove('hidden-item'));
        this.style.display = 'none';
    });
});
</script>
@endsection
