@extends('layouts.main')

@section('content')
<style>
.materi-section {
    background: linear-gradient(180deg, #fffdf8 0%, #fff2e0 100%);
    min-height: 100vh;
    padding: 90px 20px 100px;
    font-family: 'Poppins', sans-serif;
}

.materi-title {
    text-align: center;
    color: #a00000;
    font-size: 44px;
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 60px;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.1);
    position: relative;
}

.materi-title::after {
    content: "";
    width: 120px;
    height: 5px;
    background: linear-gradient(90deg, #a00000, #ffb300);
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    border-radius: 3px;
}

/* === CARD STYLE === */
.card-custom {
    background: #ffffff;
    border-radius: 20px;
    border: none;
    padding: 45px 35px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.08);
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.card-custom:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 45px rgba(160, 0, 0, 0.15);
}

.card-custom::before {
    content: "";
    position: absolute;
    width: 100%;
    height: 8px;
    top: 0;
    left: 0;
    background: linear-gradient(90deg, #a00000, #ffcc00);
}

/* === ICON WRAPPER === */
.card-icon {
    width: 85px;
    height: 85px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    font-size: 2.5rem;
    background: #fff3f3;
    color: #a00000;
    box-shadow: 0 4px 12px rgba(160, 0, 0, 0.15);
    transition: all 0.3s ease;
}
.card-custom:hover .card-icon {
    background: #a00000;
    color: #fff;
    transform: scale(1.1);
}

.card-custom h4 {
    font-weight: 800;
    font-size: 22px;
    margin-bottom: 20px;
    text-transform: uppercase;
    color: #a00000;
    letter-spacing: 1px;
}

/* === LIST STYLE === */
.card-custom ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.card-custom li {
    padding: 10px 0;
    font-size: 1.05rem;
    color: #333;
    border-bottom: 1px dashed #eee;
    line-height: 1.6;
    transition: all 0.3s ease;
}

.card-custom li:last-child {
    border-bottom: none;
}

.card-custom li:hover {
    color: #a00000;
    transform: translateX(5px);
}

/* === BUTTON === */
.btn-back {
    background-color: #a00000;
    color: #fff;
    border-radius: 12px;
    font-weight: 700;
    padding: 14px 38px;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    text-transform: uppercase;
    box-shadow: 0 4px 12px rgba(160, 0, 0, 0.3);
    text-decoration: none;
    margin-top: 60px;
    display: inline-block;
}

.btn-back:hover {
    background-color: #ffcc00;
    color: #a00000;
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(255, 204, 0, 0.3);
}

/* === RESPONSIVE === */
@media (max-width: 768px) {
    .materi-title {
        font-size: 34px;
    }
    .card-custom {
        padding: 35px 25px;
    }
    .btn-back {
        padding: 12px 28px;
        font-size: 0.9rem;
    }
}
</style>

<div class="materi-section text-center">
    <h2 class="materi-title">Materi Ujian Seleksi Santri Baru</h2>

    <div class="container">
        <div class="row justify-content-center g-5">
            <!-- Ujian Tulis -->
            <div class="col-md-5">
                <div class="card-custom">
                    <div class="card-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <h4>Ujian Tulis</h4>
                    <ul class="text-start">
                        <li>📖 Tes akademik (Matematika, IPA, B. Indonesia, dan Keagamaan)</li>
                        <li>📚 Tes tulis Bahasa Arab</li>
                        <li>🗣️ Asesmen Efikasi Diri</li>
                    </ul>
                </div>
            </div>

            <!-- Ujian Lisan -->
            <div class="col-md-5">
                <div class="card-custom">
                    <div class="card-icon" style="background:#f1fff1; color:#009b2c;">
                        <i class="bi bi-mic-fill"></i>
                    </div>
                    <h4 style="color:#009b2c;">Ujian Lisan</h4>
                    <ul class="text-start">
                        <li>📜 Bacaan Al-Qur’an</li>
                        <li>🕌 Praktek Ibadah</li>
                        <li>🎓 Wawancara Kepribadian</li>
                        <li>💬 Percakapan Bahasa Arab</li>
                        <li>🧠 Tes Pemahaman Agama</li>
                    </ul>
                </div>
            </div>
        </div>

        <a href="{{ url('/psb') }}" class="btn-back mt-5">Kembali</a>
    </div>
</div>
@endsection
