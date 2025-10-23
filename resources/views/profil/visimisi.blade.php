@extends('layouts.main')

@section('content')
<div class="vip-container">
    <div class="vip-hero">
        <div class="overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title">Visi & Misi <br><span>Pondok Pesantren Thyyiba</span></h1>
            <p class="hero-subtitle">
                Membangun generasi Qur’ani berakhlakul karimah, berilmu luas, dan berwawasan global.
            </p>
        </div>
    </div>

    <section class="vip-section">
        <div class="vip-card">
            <h2 class="section-heading"><i class="fas fa-bullseye"></i> Visi</h2>
            <p class="section-text">
                Menyiapkan calon ulama mandiri yang berangkhlak  <strong>mulia & siap memimpin</strong> .
            </p>
        </div>
    </section>

    <section class="vip-section misi-section">
        <div class="vip-card">
            <h2 class="section-heading"><i class="fas fa-rocket"></i> Misi</h2>
            <ul class="misi-list">
                <li><i class=></i> Menyelenggarakan pendidikan berbasis pesantren modren yang nyaman dan berkualitas.</li>
                <li><i class=></i> Mendidik para santri sebagai calon ulama dengan Tarbiyah islamiyah yang benar, komprehensif dan terintegrasi.</li>
                <li><i class=></i> Menyiapkan calon entrepreneur yang tangguh dna mampu menjadi memperdaya umat.</li>
                <li><i class=></i> Melatih kepemimpinan yang kauat.</li>
                <li><i class=></i> Bekerjasama dengan mitra strategis yang memiliki kepedulian yang sama dibidang pendidikan, Dakwah dan entrepreneurship.</li>
            </ul>
        </div>
    </section>
</div>

{{-- ====== VIP STYLE ====== --}}
<style>
/* --- Font & Base --- */
.vip-container {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #fff; 
    color: #333;
}

/* --- Hero Section --- */
.vip-hero {
    position: relative;
    background: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;
    height: 380px;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
}
.vip-hero .overlay {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(183, 28, 28, 0.65); /* Merah transparan */
}
.hero-content {
    position: relative;
    color: #fff;
    z-index: 2;
    animation: fadeDown 1.2s ease;
}
.hero-title {
    font-size: 2.8rem;
    font-weight: 700;
    text-transform: uppercase;
    margin-bottom: 15px;
    letter-spacing: 2px;
}
.hero-title span {
    color: #fdd835; /* Kuning cerah */
}
.hero-subtitle {
    font-size: 1.2rem;
    max-width: 650px;
    margin: 0 auto;
    line-height: 1.6;
}

/* --- Section --- */
.vip-section {
    padding: 60px 20px;
    background: linear-gradient(180deg, #fff8e1 0%, #ffffff 100%);
}
.vip-card {
    max-width: 900px;
    margin: 0 auto;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    padding: 40px;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.vip-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 32px rgba(0,0,0,0.12);
}

/* --- Heading --- */
.section-heading {
    font-size: 2rem;
    margin-bottom: 25px;
    color: #b71c1c;
    text-transform: uppercase;
    font-weight: 700;
    position: relative;
}
.section-heading i {
    color: #fdd835;
    margin-right: 8px;
}

/* --- Text --- */
.section-text {
    font-size: 1.1rem;
    line-height: 1.9;
    color: #555;
    max-width: 700px;
    margin: 0 auto;
}

/* --- Misi List --- */
.misi-list {
    list-style: none;
    padding: 0;
    max-width: 750px;
    margin: 0 auto;
    text-align: left;
}
.misi-list li {
    font-size: 1.05rem;
    margin-bottom: 18px;
    padding: 18px 20px;
    background: #fff8e1;
    border-left: 6px solid #d32f2f;
    border-radius: 10px;
    color: #333;
    transition: all 0.3s ease;
}
.misi-list li i {
    color: #d32f2f;
    margin-right: 10px;
}
.misi-list li:hover {
    background: #fdd835;
    color: #fff;
    border-left: 6px solid #b71c1c;
    transform: translateX(8px);
}

/* --- Animation --- */
@keyframes fadeDown {
    from { opacity: 0; transform: translateY(-30px); }
    to { opacity: 1; transform: translateY(0); }
}

/* --- Responsive --- */
@media (max-width: 768px) {
    .hero-title { font-size: 2rem; }
    .section-heading { font-size: 1.6rem; }
    .section-text, .misi-list li { font-size: 1rem; }
}
</style>

{{-- Font Awesome (untuk icon VIP) --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection
