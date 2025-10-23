@extends('layouts.main')

@section('content')
<div class="vip-sejarah">
    {{-- ===== HERO ===== --}}
    <div class="vip-hero">
        <div class="overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title">
                Sejarah <br><span>Pondok Pesantren Thyyiba</span>
            </h1>
            <p class="hero-subtitle">
                Jejak perjalanan penuh keberkahan sejak 1995 hingga kini.
            </p>
        </div>
    </div>

    {{-- ===== KONTEN UTAMA ===== --}}
    <section class="vip-section">
        <div class="vip-card">
            <p class="vip-paragraf">
                Pondok Pesantren Thyyiba berdiri pada tahun 1995 sebagai wadah pendidikan
                Islam berbasis kitab kuning dan tahfidz Al-Qur’an. Awalnya hanya memiliki
                beberapa santri dan satu ruang belajar sederhana. Seiring berjalannya waktu,
                pesantren berkembang menjadi pusat pendidikan yang mencetak generasi Qur’ani,
                ulama, dan pendidik yang berakhlak mulia.
            </p>
            <p class="vip-paragraf">
                Dengan dukungan masyarakat dan alumni, kini Ponpes Thyyiba memiliki fasilitas
                pendidikan modern tanpa meninggalkan nilai-nilai salafiyah.
            </p>
        </div>
    </section>
</div>

{{-- ===== STYLE VIP ===== --}}
<style>
.vip-sejarah {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #ffffff;
    color: #333;
}

/* Hero */
.vip-hero {
    position: relative;
    background: url('https://images.unsplash.com/photo-1581092580564-2f57c19b7c65?auto=format&fit=crop&w=1350&q=80')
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
    background: rgba(33, 33, 33, 0.55); /* gelap transparan elegan */
    z-index: 1;
}
.hero-content {
    position: relative;
    z-index: 2;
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

/* Konten Utama */
.vip-section {
    padding: 60px 20px;
    background: linear-gradient(135deg,#ffffff 0%,#f5f5f5 100%);
}
.vip-card {
    max-width: 900px;
    margin: 0 auto;
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    padding: 40px;
    text-align: justify;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.vip-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 32px rgba(0,0,0,0.12);
}
.vip-paragraf {
    font-size: 18px;
    color: #444;
    line-height: 1.9;
    margin-bottom: 20px;
}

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
