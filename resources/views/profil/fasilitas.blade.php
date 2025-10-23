@extends('layouts.main')

@section('content')
<div class="fasilitas-container">
    {{-- ===== HERO HEADER ===== --}}
    <div class="fasilitas-hero">
        <div class="overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title">Fasilitas <span>Pondok Pesantren Thyyiba</span></h1>
            <p class="hero-subtitle">
                Lingkungan belajar yang nyaman, sehat, dan menunjang perkembangan santri secara optimal.
            </p>
        </div>
    </div>

    {{-- ===== DAFTAR FASILITAS ===== --}}
    <section class="fasilitas-section">
        <h2 class="section-heading"><i class="fas fa-building"></i> Fasilitas Unggulan</h2>
        <p class="section-desc">
            Kami menyediakan berbagai fasilitas untuk mendukung kegiatan belajar, ibadah,
            dan pengembangan minat bakat para santri.
        </p>

        <div class="fasilitas-grid">
            {{-- Fasilitas 1 --}}
            <div class="fasilitas-card">
                <img src="https://images.unsplash.com/photo-1596449924473-0f3f0bdf6b36?auto=format&fit=crop&w=900&q=60"
                     alt="Masjid Utama" class="fasilitas-img">
                <div class="card-content">
                    <h3 class="card-title">Masjid Utama</h3>
                    <p class="card-text">
                        Tempat ibadah yang luas, sejuk, dan menjadi pusat kegiatan keagamaan santri setiap hari.
                    </p>
                </div>
            </div>

            {{-- Fasilitas 2 --}}
            <div class="fasilitas-card">
                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=60"
                     alt="Asrama Santri" class="fasilitas-img">
                <div class="card-content">
                    <h3 class="card-title">Asrama Santri</h3>
                    <p class="card-text">
                        Asrama yang nyaman dengan pengaturan kebersihan dan keamanan yang terjaga.
                    </p>
                </div>
            </div>

            {{-- Fasilitas 3 --}}
            <div class="fasilitas-card">
                <img src="https://images.unsplash.com/photo-1532012197267-da84d127e765?auto=format&fit=crop&w=900&q=60"
                     alt="Perpustakaan Modern" class="fasilitas-img">
                <div class="card-content">
                    <h3 class="card-title">Perpustakaan Modern</h3>
                    <p class="card-text">
                        Koleksi kitab kuning, buku ilmu pengetahuan, dan literatur modern untuk menunjang belajar.
                    </p>
                </div>
            </div>

            {{-- Fasilitas 4 --}}
            <div class="fasilitas-card">
                <img src="https://images.unsplash.com/photo-1595777457583-95e05841d3d4?auto=format&fit=crop&w=900&q=60"
                     alt="Lapangan Olahraga" class="fasilitas-img">
                <div class="card-content">
                    <h3 class="card-title">Lapangan Olahraga</h3>
                    <p class="card-text">
                        Area olahraga multifungsi untuk kegiatan fisik, meningkatkan kesehatan dan kebugaran santri.
                    </p>
                </div>
            </div>

            {{-- Fasilitas 5 --}}
            <div class="fasilitas-card">
                <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=900&q=60"
                     alt="Ruang Kelas" class="fasilitas-img">
                <div class="card-content">
                    <h3 class="card-title">Ruang Kelas Nyaman</h3>
                    <p class="card-text">
                        Ruang kelas ber-AC dengan pencahayaan alami untuk mendukung proses pembelajaran yang kondusif.
                    </p>
                </div>
            </div>

            {{-- Fasilitas 6 --}}
            <div class="fasilitas-card">
                <img src="https://images.unsplash.com/photo-1570129477492-45c003edd2be?auto=format&fit=crop&w=900&q=60"
                     alt="Kantin Sehat" class="fasilitas-img">
                <div class="card-content">
                    <h3 class="card-title">Kantin Sehat</h3>
                    <p class="card-text">
                        Menyediakan makanan bergizi dan higienis untuk memenuhi kebutuhan nutrisi para santri.
                    </p>
                </div>
            </div>
        </div>
    </section>
</div>

{{-- ====== STYLE ====== --}}
<style>
/* ===== Container ===== */
.fasilitas-container {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #fafafa;
    color: #333;
}

/* ===== Hero Section ===== */
.fasilitas-hero {
    position: relative;
    background: url('https://images.unsplash.com/photo-1506784983877-45594efa4cbe?auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;
    height: 380px;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
}
.fasilitas-hero .overlay {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(183, 28, 28, 0.65);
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
    letter-spacing: 1px;
}
.hero-title span { color: #fdd835; }
.hero-subtitle {
    font-size: 1.2rem;
    max-width: 700px;
    margin: 0 auto;
    line-height: 1.6;
}

/* ===== Section ===== */
.fasilitas-section {
    padding: 60px 20px 80px;
    background: #fff;
}
.section-heading {
    font-size: 2rem;
    margin-bottom: 15px;
    color: #b71c1c;
    text-align: center;
    font-weight: bold;
}
.section-heading i { color: #fdd835; margin-right: 8px; }
.section-desc {
    text-align: center;
    max-width: 700px;
    margin: 0 auto 40px;
    font-size: 1.1rem;
    color: #555;
}

/* ===== Grid Cards ===== */
.fasilitas-grid {
    max-width: 1150px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}
.fasilitas-card {
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.fasilitas-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 32px rgba(0,0,0,0.12);
}
.fasilitas-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}
.card-content {
    padding: 20px;
    text-align: center;
}
.card-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: #b71c1c;
    margin-bottom: 10px;
}
.card-text {
    font-size: 1rem;
    color: #555;
    line-height: 1.6;
}

/* ===== Animation ===== */
@keyframes fadeDown {
    from { opacity: 0; transform: translateY(-30px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
    .hero-title { font-size: 2.2rem; }
    .section-heading { font-size: 1.6rem; }
    .section-desc { font-size: 1rem; }
}
</style>

{{-- Font Awesome Icons --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection
