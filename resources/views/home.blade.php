@extends('layouts.main')

@section('title', 'Beranda')

@section('content')
{{-- ================= HERO VIDEO ================= --}}
<div class="hero-video">
    <video class="hero-video-bg" autoplay loop muted playsinline>
        <source src="{{ asset('videos/pesantren.mp4') }}" type="video/mp4">
        Browser anda tidak mendukung video HTML5.
    </video>

    <div class="hero-video-overlay"></div>

    <div class="hero-video-content">
        <div class="text-wrapper">
            <div class="animate-slide">
                 SELAMAT DATANG DI  PESANTREN THAYYIBA INTERNATIONAL ISLAMIC BOARDING SCHOOL
            </div>
        </div>

        <p class="subjudul">
            Shaleh - Entrepreneur - Leader
        </p>

        <a href="{{ route('profil.sejarah') }}" class="tombol">
           Jelajahi Sejarah Kami →
        </a>
    </div>
</div>

{{-- ================= BERITA TERBARU ================= --}}
<section class="berita-section">
    <div class="container">
        <h2 class="berita-title">📰 Berita & Kegiatan Terbaru</h2>

        <div class="row g-4">
            @foreach ([         
                ['img' => 'berita1.jpg', 'judul' => 'Wisuda Santri Tahfidz 2025',
                 'isi' => 'Pondok Pesantren Thyyiba mengadakan wisuda santri tahfidz dengan khidmat dan penuh kebanggaan.'],
                ['img' => 'berita2.jpg', 'judul' => 'Peringatan Maulid Nabi Besar Muhammad SAW',
                 'isi' => 'Acara peringatan Maulid Nabi dihadiri ribuan jamaah dengan tausiah dari KH. Ahmad Mustofa.'],
                ['img' => 'berita3.jpg', 'judul' => 'Lomba Kaligrafi Antar Santri',
                 'isi' => 'Santri berkompetisi menampilkan keindahan tulisan Arab dalam lomba kaligrafi.'],
                ['img' => 'berita4.jpg', 'judul' => 'Pelatihan Wirausaha Santri',
                 'isi' => 'Santri mendapatkan pelatihan wirausaha untuk membekali diri menjadi pengusaha muslim.'],
            ] as $berita)
            <div class="col-lg-3 col-md-6">
                <div class="berita-card shadow-sm">
                    <div class="berita-img">
                        <img src="{{ asset('images/berita/'.$berita['img']) }}" alt="{{ $berita['judul'] }}">
                    </div>
                    <div class="berita-body">
                        <h5>{{ $berita['judul'] }}</h5>
                        <p>{{ $berita['isi'] }}</p>
                        <a href="{{ url('/berita') }}" class="btn-berita">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= PARA TOKOH ================= --}}
<section class="tokoh-section">
    <h2 class="tokoh-title">Para Tokoh Pondok Pesantren Thyyiba</h2>

    <div class="tokoh-grid">
        <div class="tokoh-card">
            <img src="{{ asset('images/paratokoh/tokoh wakil.jpeg') }}" alt="Tokoh 1">
            <h3>Dr. H M Hidayat Nur Wahid Lc, MA</h3>
            <p>Wakil Ketua MPR <RI:d></RI:d>.</p>
        </div>

        <div class="tokoh-card">
            <img src="{{ asset('images/paratokoh/tokoh pimpinan.jpeg') }}" alt="Tokoh 2">
            <h3>Drs.k.h.M Akrim Mariyat. Dipl.AED</h3>
            <p>Pimpinan PM Darussalam Gontor .</p>
        </div>

        <div class="tokoh-card">
            <img src="{{ asset('images/paratokoh/gontor.jpg') }}" alt="Tokoh 3">
            <h3>Buya H. Marfendi Dt. Basa Balimo</h3>
            <p>Ketua LKPM Gontor Cab. Sumbar</p>
        </div>

        <div class="tokoh-card">
            <img src="{{ asset('images/tokoh4.jpg') }}" alt="Tokoh 4">
            <h3>H Zulkifli</h3>
            <p>Waqif Thayyiba IIBS</p>
        </div>
    </div>
</section>

{{-- ================= SPONSOR ================= --}}
<section class="sponsor-section">
    <h2 class="sponsor-title">Sponsor & Mitra Kami</h2>

    <div class="sponsor-grid" id="sponsor-grid">
        @foreach ([ 
            ['logo' => 'sponsor1.png', 'name' => 'Bank Syariah Indonesia'],
            ['logo' => 'sponsor2.png', 'name' => 'Universitas Islam Nusantara'],
            ['logo' => 'sponsor3.png', 'name' => 'BMT Amanah'],
            ['logo' => 'sponsor4.png', 'name' => 'Baznas Indonesia'],
            ['logo' => 'sponsor5.png', 'name' => 'Dompet Dhuafa'],
            ['logo' => 'sponsor6.png', 'name' => 'Rumah Zakat'],
            ['logo' => 'sponsor7.png', 'name' => 'Koperasi Santri'],
            ['logo' => 'sponsor8.png', 'name' => 'Yayasan Cinta Qur’an'],
        ] as $index => $sponsor)
        <div class="sponsor-card {{ $index >= 6 ? 'hidden-sponsor' : '' }}">
            <img src="{{ asset('images/'.$sponsor['logo']) }}" alt="{{ $sponsor['name'] }}">
            <p>{{ $sponsor['name'] }}</p>
        </div>
        @endforeach
    </div>

    <button id="btn-load-more" class="sponsor-btn">Lihat Selengkapnya ↓</button>
</section>

{{-- ================= GOOGLE MAPS ================= --}}
<section class="maps-section">
    <h2 class="maps-title">Lokasi Pondok Pesantren Thyyiba</h2>
    <div class="maps-container">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5823.901854869766!2d100.36211205135297!3d-0.3389985301757425!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd539b0f779cb9b%3A0xae542c41fb1aa1b9!2sPesantren%20Aufia%20II%20Bukittinggi%20-%20Thayyiba%20IIBS!5e0!3m2!1sid!2sid!4v1758688282531!5m2!1sid!2sid"
            width="100%"
            height="450"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</section>

{{-- ================= STYLE ================= --}}
<style>
body, main { margin: 0; padding: 0; }

/* ==== HERO VIDEO ==== */
.hero-video {
    position: relative;
    width: 100%;
    height: 75vh;
    overflow: hidden;
    margin-top: 0 !important;
}
.hero-video-bg {
    position: absolute; top: 0; left: 0;
    width: 100%; height: 100%;
    object-fit: cover;
}
.hero-video-overlay {
    position: absolute; top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
}
.hero-video-content {
    position: relative;
    z-index: 2;
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 0 20px;
    color: #fff;
}
.text-wrapper { overflow: hidden; margin-bottom: 20px; width: 100%; }
.animate-slide {
    display: inline-block;
    white-space: nowrap;
    font-size: 40px;
    font-weight: bold;
    color: #ffea00;
    text-shadow: 2px 2px 5px #000;
    animation: slideText 15s linear infinite;
}
.subjudul { max-width: 700px; font-size: 28px; margin-bottom: 30px; font-weight: bold; }
.tombol {
    display: inline-block;
    background: #ffea00;
    color: #a00;
    padding: 15px 30px;
    border-radius: 40px;
    font-weight: bold;
    text-decoration: none;
}
.tombol:hover { background: #ffd000; }
@keyframes slideText {
    0% { transform: translateX(100%); }
    100% { transform: translateX(-100%); }
}

/* ==== BERITA ==== */
.berita-section {
    background: linear-gradient(135deg,#faf7f0 0%,#fff8e1 100%);
    padding: 80px 20px;
    text-align: center;
}
.berita-title {
    font-size: 34px;
    font-weight: bold;
    color: #b8860b;
    margin-bottom: 30px;   /* dari 50px jadi 30px */
    margin-top: -50px;     /* ditambah baris ini agar judul sedikit naik */
    text-transform: uppercase;
    letter-spacing: 1px;
}

.berita-card {
    background: #ffffff;
    border-radius: 18px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid #eee;
}
.berita-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
}
.berita-img img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}
.berita-body {
    padding: 20px;
    text-align: left;
}
.berita-body h5 {
    font-size: 20px;
    font-weight: bold;
    color: #a0522d;
    margin-bottom: 10px;
}
.berita-body p {
    font-size: 15px;
    color: #555;
    line-height: 1.6;
    margin-bottom: 15px;
}
.btn-berita {
    display: inline-block;
    padding: 10px 20px;
    background: #ffea00;
    color: #a00;
    border-radius: 30px;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.3s ease;
}
.btn-berita:hover {
    background: #ffd000;
    color: #a00;
}

/* ==== TOKOH ==== */
.tokoh-section {
    background: #fdf8e3;
    padding: 80px 20px;
    text-align: center;
}
.tokoh-title {
    font-size: 34px;
    font-weight: bold;
    color: #b8860b;
    margin-bottom: 50px;
}
.tokoh-grid {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}
.tokoh-card {
    background: #fff;
    border-radius: 20px;
    padding: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.tokoh-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}
.tokoh-card img {
    width: 100%;
    height: 280px;
    object-fit: cover;
    border-radius: 15px;
    margin-bottom: 20px;
}
.tokoh-card h3 {
    font-size: 22px;
    color: #a0522d;
    margin-bottom: 10px;
}
.tokoh-card p {
    font-size: 16px;
    color: #555;
    line-height: 1.6;
}

/* ==== SPONSOR ==== */
.sponsor-section {
    background: #ffffff;
    padding: 80px 20px;
    text-align: center;
}
.sponsor-title {
    font-size: 34px;
    font-weight: bold;
    color: #b8860b;
    margin-bottom: 50px;
}
.sponsor-grid {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 30px;
}
.sponsor-card {
    background: #fff;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.sponsor-card img {
    width: 100%;
    height: 120px;
    object-fit: contain;
    margin-bottom: 15px;
}
.sponsor-card p {
    font-weight: bold;
    color: #444;
    font-size: 16px;
}
.sponsor-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}
.hidden-sponsor { display: none; }
.sponsor-btn {
    margin-top: 40px;
    padding: 14px 28px;
    background: #ffea00;
    color: #a00;
    border: none;
    border-radius: 40px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s;
}
.sponsor-btn:hover { background: #ffd000; }

/* ==== MAPS ==== */
.maps-section {
    background: #f4f4f4;
    padding: 80px 20px;
    text-align: center;
}
.maps-title {
    font-size: 34px;
    font-weight: bold;
    color: #b8860b;
    margin-bottom: 30px;
}
.maps-container iframe {
    width: 100%;
    height: 450px;
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
}
</style>

{{-- ================= SCRIPT ================= --}}
<script>
document.addEventListener('DOMContentLoaded', function(){
    const btn = document.getElementById('btn-load-more');
    const hidden = document.querySelectorAll('.hidden-sponsor');
    if(btn){
        btn.addEventListener('click', () => {
            hidden.forEach(el => el.style.display = 'block');
            btn.style.display = 'none';
        });
    }
});
</script>
@endsection
