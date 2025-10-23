@extends('layouts.main')

@section('title', 'Berita')

@section('content')
@php
// =========================
// DAFTAR BERITA
// =========================
$news = [
    [
        'title'   => 'Santri Raih Juara Lomba Tahfidz Nasional',
        'image'   => 'images/berita/berita1.jpg',
        'date'    => '24 September 2025',
        'summary' => 'Santri Pondok Pesantren berhasil meraih juara 1 dalam lomba tahfidz tingkat nasional, membawa kebanggaan bagi pesantren dan masyarakat sekitar.'
    ],
    [
        'title'   => 'Kegiatan Ramadhan: Pesantren Gelar Buka Bersama',
        'image'   => 'images/berita/berita2.jpg',
        'date'    => '15 April 2025',
        'summary' => 'Buka bersama santri, pengurus, dan masyarakat menjadi agenda rutin setiap Ramadhan untuk mempererat silaturahmi dan berbagi kebahagiaan.'
    ],
    [
        'title'   => 'Wisuda Akbar Santri Angkatan 2025',
        'image'   => 'images/berita/berita3.jpg',
        'date'    => '3 Maret 2025',
        'summary' => 'Sebanyak 150 santri mengikuti prosesi wisuda akbar yang berlangsung khidmat dan penuh haru, menandai akhir perjalanan belajar mereka.'
    ],
    [
        'title'   => 'Pengajian Malam Jumat Dihadiri Ribuan Jamaah',
        'image'   => 'images/berita/berita4.jpg',
        'date'    => '10 Februari 2025',
        'summary' => 'Pengajian rutin malam Jumat menjadi magnet bagi masyarakat sekitar dengan menghadirkan penceramah kondang dan kajian mendalam.'
    ],
    // ➡️ Tambahkan berita baru di bawah ini
];
@endphp

<div class="berita-wrapper">
    <div class="container">
        <h1 class="berita-title"><span>Berita Terbaru</span></h1>

        <div class="row g-4">
            @foreach($news as $item)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="berita-card shadow-lg">
                    <div class="berita-image">
                        <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}">
                    </div>
                    <div class="berita-body">
                        <p class="berita-date"><i class="fa fa-calendar me-2"></i>{{ $item['date'] }}</p>
                        <h5 class="berita-title-item">{{ $item['title'] }}</h5>
                        <p class="berita-summary">{{ $item['summary'] }}</p>
                        <a href="#" class="btn btn-berita">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ==== CSS ==== --}}
<style>
/* ===== WRAPPER ===== */
.berita-wrapper {
    background: linear-gradient(135deg, #fefefe 0%, #fdf6f6 100%);
    padding: 80px 20px;
    min-height: 100vh;
}

/* ===== TITLE ===== */
.berita-title {
    text-align: center;
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 60px;
    color: #b80000;
    letter-spacing: 1.5px;
    position: relative;
}
.berita-title span::after {
    content: '';
    display: block;
    width: 140px;
    height: 4px;
    background: #ffcc00;
    margin: 12px auto 0;
    border-radius: 3px;
}

/* ===== CARD ===== */
.berita-card {
    border-radius: 18px;
    overflow: hidden;
    background: #fff;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.berita-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 18px rgba(0,0,0,0.15);
}
.berita-image img {
    width: 100%;
    height: 240px;
    object-fit: cover;
}
.berita-body {
    padding: 20px;
    text-align: left;
}
.berita-date {
    font-size: 14px;
    color: #777;
    margin-bottom: 8px;
}
.berita-title-item {
    font-size: 20px;
    font-weight: 700;
    color: #b80000;
    margin-bottom: 12px;
    line-height: 1.4;
}
.berita-summary {
    font-size: 15px;
    color: #444;
    margin-bottom: 20px;
}

/* ===== BUTTON ===== */
.btn-berita {
    background: linear-gradient(45deg, #b80000, #ff0000);
    color: #fff;
    padding: 8px 18px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}
.btn-berita:hover {
    background: linear-gradient(45deg, #ff0000, #b80000);
    color: #fff;
}

/* Responsive tweaks */
@media (max-width: 576px) {
    .berita-title { font-size: 36px; }
    .berita-image img { height: 200px; }
}
</style>
@endsection
