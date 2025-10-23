@extends('layouts.main')

@section('content')
<style>
.psb-section {
    background: linear-gradient(180deg, #fff9f0 0%, #fff3e0 100%);
    padding: 70px 20px;
    text-align: center;
    font-family: 'Poppins', sans-serif;
    position: relative;
}

/* Judul utama */
.psb-section h1 {
    color: #b80000;
    font-size: 48px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 15px;
}

/* Paragraf deskripsi */
.psb-section p {
    color: #555;
    font-size: 18px;
    width: 75%;
    margin: 0 auto 50px;
    line-height: 1.8;
}

/* Kontainer kartu */
.psb-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
}

/* Kartu PSB */
.psb-card {
    background: #fff;
    border: 2px solid #b80000;
    border-radius: 20px;
    padding: 35px 25px;
    width: 320px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.psb-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 25px rgba(184,0,0,0.25);
}

/* Ikon di atas kartu */
.psb-card i {
    color: #b80000;
    font-size: 48px;
    margin-bottom: 15px;
    transition: 0.3s;
}

.psb-card:hover i {
    color: #ff9900;
}

/* Judul dalam kartu */
.psb-card h3 {
    color: #b80000;
    font-weight: 700;
    margin-bottom: 10px;
    font-size: 22px;
}

/* Paragraf dalam kartu */
.psb-card p {
    color: #555;
    font-size: 16px;
    line-height: 1.6;
    margin-bottom: 25px;
}

/* Tombol "Lihat Detail" */
.psb-card a {
    display: inline-block;
    background-color: #b80000;
    color: #fff;
    padding: 10px 25px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s;
}

.psb-card a:hover {
    background-color: #ffcc00;
    color: #b80000;
}

/* Responsif */
@media (max-width: 768px) {
    .psb-card {
        width: 90%;
    }
}
</style>

<div class="psb-section">
    <h1>Penerimaan Santri Baru 2025</h1>
    <p>Pondok Pesantren Thayyiba membuka kesempatan bagi calon santri untuk bergabung dan menuntut ilmu agama serta umum di lingkungan islami, nyaman, dan kondusif.</p>

    <div class="psb-container">
        <div class="psb-card">
            <i class="fas fa-user-graduate"></i>
            <h3>Syarat Pendaftaran</h3>
            <p>Persyaratan administrasi dan dokumen penting bagi calon santri yang ingin mendaftar.</p>
            <a href="{{ url('/psb/syarat') }}">Lihat Detail</a>
        </div>

        <div class="psb-card">
            <i class="fas fa-calendar-alt"></i>
            <h3>Jadwal Pendaftaran</h3>
            <p>Informasi lengkap mengenai waktu, tahapan, dan alur pendaftaran santri baru.</p>
            <a href="{{ url('/psb/jadwal') }}">Lihat Detail</a>
        </div>

        <div class="psb-card">
            <i class="fas fa-book-open"></i>
            <h3>Materi Ujian</h3>
            <p>Daftar materi seleksi dan panduan belajar untuk calon santri baru Pondok Thayyiba.</p>
            <a href="{{ url('/psb/materi') }}">Lihat Detail</a>
        </div>

        <div class="psb-card">
            <i class="fas fa-phone"></i>
            <h3>Kontak Informasi</h3>
            <p>Hubungi panitia PSB untuk pertanyaan, bantuan, dan informasi pendaftaran lebih lanjut.</p>
            <a href="{{ url('/psb/kontak') }}">Lihat Detail</a>
        </div>
    </div>
</div>
@endsection
