@extends('layouts.main')

@section('content')
<div class="vip-keunggulan">
    {{-- ===== HERO ===== --}}
    <div class="vip-hero">
        <div class="overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title">
                Keunggulan <br><span>Pondok Pesantren Thyyiba</span>
            </h1>
            <p class="hero-subtitle">
                Melambangkan semangat keilmuan, ketauhidan, dan kejayaan ilmu.
            </p>
        </div>
    </div>

    {{-- ===== KONTEN UTAMA ===== --}}
    <section class="vip-section">
        <div class="vip-card">
            

            <!-- Deskripsi -->
            <p class="deskripsi">
                8 Keunggulan pesantren Thayyiba IIBS:
            </p>

            <!-- List Keunggulan -->
            <ul class="list-keunggulan">
                <li onmouseover="this.style.background='#ffebee'"
                    onmouseout="this.style.background='#ffffff'">
                    <strong class=/strong> Sadar Sholat dan Ibadah
                </li>
                <li onmouseover="this.style.background='#f5f5f5'"
                    onmouseout="this.style.background='#ffffff'">
                    <strong class=/strong> Bina Akhlak Mulia
                </li>
                <li onmouseover="this.style.background='#fffde7'"
                    onmouseout="this.style.background='#ffffff'">
                    <strong class=/strong>: Hafal 30 Juz al-Qur'an & 200 al-Hadist Pilihan
                </li>
                <li onmouseover="this.style.background='#ffebee'"
                    onmouseout="this.style.background='#ffffff'">
                    <strong class=/strong> Terampil Berkomunikasi Bahasa al-Qur'an & Inggris
                </li>
                <li onmouseover="this.style.background='#f5f5f5'"
                    onmouseout="this.style.background='#ffffff'">
                    <strong class=/strong> Menguasai Dasar-Dasar Ulum Syar'i & kauni
                </li>
                <li onmouseover="this.style.background='#fffde7'"
                    onmouseout="this.style.background='#ffffff'">
                    <strong class=/strong>: Entrenpreneusrship
                </li>
                <li onmouseover="this.style.background='#f5f5f5'"
                    onmouseout="this.style.background='#ffffff'">
                    <strong class=/strong> Leadership
                </li>
                <li onmouseover="this.style.background='#fffde7'"
                    onmouseout="this.style.background='#ffffff'">
                    <strong class=/strong>: Berjiwa Riset
                </li>
            </ul>
        </div>
    </section>
</div>

{{-- ===== STYLE ===== --}}
<style>
.vip-keunggulan {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #ffffff;
    color: #333;
}

/* Hero */
.vip-hero {
    position: relative;
    background: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1350&q=80')
               center/cover no-repeat;
    height: 360px;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
}
.vip-hero .overlay {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(183,28,28,0.65);
    z-index: 1; /* rendah */
}
.hero-content {
    position: relative;
    z-index: 2; /* di atas overlay */
    color: #fff;
    animation: fadeDown 1.2s ease;
}
.hero-title {
    font-size: 2.6rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 15px;
}
.hero-title span { color: #fdd835; }
.hero-subtitle {
    font-size: 1.2rem;
    max-width: 650px;
    margin: 0 auto;
    line-height: 1.6;
}

/* Section Utama */
.vip-section {
    padding: 60px 20px;
    background: linear-gradient(135deg,#ffffff 0%,#fff8e1 100%);
}
.vip-card {
    max-width: 900px;
    margin: 0 auto;
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    padding: 40px;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.vip-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 32px rgba(0,0,0,0.12);
}

/* Logo */
.logo-wrapper {
    margin: 30px auto;
    padding: 20px;
    background-color: #ffffff;
    border-radius: 15px;
    border: 2px solid #fdd835;
    display: inline-block;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}
.logo-ponpes { max-width: 250px; height: auto; }

/* Deskripsi */
.deskripsi {
    font-size: 18px;
    color: #444;
    margin: 20px auto 30px;
    line-height: 1.8;
    max-width: 700px;
}

/* List Keunggulan */
.list-keunggulan {
    list-style: none;
    padding: 0;
    max-width: 600px;
    margin: 0 auto;
    text-align: left;
}
.list-keunggulan li {
    background: #ffffff;
    margin-bottom: 15px;
    padding: 18px 20px;
    border-radius: 12px;
    border-left: 8px solid #fdd835;
    font-size: 18px;
    color: #333;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    transition: background 0.3s ease;
}

/* Warna Teks */
.merah  { color: #d32f2f; }
.putih  { color: #616161; }
.kuning { color: #fbc02d; }

/* Animasi */
@keyframes fadeDown {
    from { opacity: 0; transform: translateY(-30px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Responsive */
@media (max-width: 768px) {
    .hero-title { font-size: 2rem; }
    .hero-subtitle { font-size: 1rem; }
}
</style>
@endsection
