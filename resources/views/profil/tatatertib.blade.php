@extends('layouts.main')

@section('title','Tata Tertib')

@section('content')
<div class="tatib-container">
    <!-- Header -->
    <header class="tatib-header">
        <h1 class="tatib-title">18  quality Time Of Thyyiba IIBS</h1>
        <p class="tatib-sub">
            Peraturan ini menjadi pedoman disiplin dan akhlak mulia di Pondok Pesantren Thyyiba.
        </p>
    </header>

    <!-- List Tata Tertib -->
    <section class="tatib-content">
        <ol class="tatib-list">
            <li>Bangun mendalam.</li>
            <li>Sholat Tahajjud.</li>
            <li>Shalat Shubuh.</li>
            <li>Tahfidz Al-Qur'an.</li>
            <li>Sarapan Pagi.</li>
            <li>Sayang Teman.</li>
            <li>Peduli Lingkungan.</li>
            <li>Akademik I.</li>
            <li>Sholat Zuhur.</li>
            <li>Nakan Siang.</li>
            <li>Akademik II.</li>
            <li>Sholat Ashar.</li>
            <li>Olahraga.</li>
            <li>Shalat Magrib.</li>
            <li>Makan Malam.</li>
            <li>.Sholat Isya</li>
            <li>Evaluasi Malam.</li>
            <li>Tidur Malam.</li>
        </ol>

        <p class="tatib-footer">
            Tata tertib ini disusun untuk membentuk santri yang disiplin, berakhlak mulia,
            dan memiliki ilmu yang bermanfaat.
        </p>
    </section>
</div>

{{-- ===================== CSS ===================== --}}
<style>
/* ===================== GLOBAL ===================== */
.tatib-container {
    max-width: 960px;
    margin: 60px auto;
    padding: 40px 25px;
    background: #fdfdfd;
    border-radius: 16px;
    box-shadow: 0 12px 40px rgba(0,0,0,0.08);
    border: 1px solid #e5e5e5;
    font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
    line-height: 1.8;
    position: relative;
    overflow: hidden;
}

/* ===================== HEADER ===================== */
.tatib-header {
    text-align: center;
    margin-bottom: 35px;
    position: relative;
}
.tatib-title {
    font-size: 2.6rem;
    font-weight: 800;
    color: #222;
    background: linear-gradient(90deg,#b8860b,#d4af37,#b8860b);
    background-size: 200% auto;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: shine 6s linear infinite;
    letter-spacing: 1px;
}
@keyframes shine {
    0% {background-position: 0%;}
    100% {background-position: 200%;}
}
.tatib-sub {
    margin-top: 12px;
    font-size: 1.1rem;
    color: #555;
}

/* ===================== LIST ===================== */
.tatib-content {
    padding: 0 10px;
}
.tatib-list {
    counter-reset: tatib;
    list-style: none;
    padding: 0;
    margin: 0 0 30px;
}
.tatib-list li {
    counter-increment: tatib;
    margin-bottom: 22px;
    padding-left: 70px;
    position: relative;
    color: #333;
    font-size: 1.15rem;
    transition: transform 0.3s;
}
.tatib-list li:hover {
    transform: translateX(5px);
}
/* Angka bulat di kiri */
.tatib-list li::before {
    content: counter(tatib);
    position: absolute;
    left: 0;
    top: 0;
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg,#d4af37,#b8860b);
    color: #fff;
    font-weight: bold;
    font-size: 1.2rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: transform 0.3s;
}
.tatib-list li:hover::before {
    transform: scale(1.1) rotate(5deg);
}

/* ===================== FOOTER ===================== */
.tatib-footer {
    text-align: center;
    font-size: 1.1rem;
    font-weight: 600;
    color: #8b0000;
    margin-top: 15px;
}
</style>
@endsection
