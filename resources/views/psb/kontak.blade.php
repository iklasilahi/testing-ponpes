@extends('layouts.main')

@section('content')
<div class="contact-section py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-danger mb-3 contact-title">Kontak Panitia PSB</h2>
        <p class="text-muted fs-5">Hubungi kami untuk informasi pendaftaran dan seleksi santri baru.</p>
    </div>

    <div class="row justify-content-center g-4">
        <!-- WhatsApp -->
        <div class="col-md-4">
            <div class="card contact-card shadow-lg border-0 rounded-4 h-100">
                <div class="card-body text-center py-5">
                    <div class="icon-box bg-success text-white mx-auto mb-4 shadow-lg">
                        <i class="bi bi-whatsapp fs-2"></i>
                    </div>
                    <h5 class="fw-bold text-success mb-2">WhatsApp / Telepon</h5>
                    <p class="text-muted fs-5 mb-0"><b>0853-2222-4551</b></p>
                    <a href="https://wa.me/6285322224551" target="_blank"
                       class="btn btn-success mt-4 rounded-pill px-4 shadow-sm btn-hover">
                        <i class="bi bi-chat-dots me-2"></i> Chat Sekarang
                    </a>
                </div>
            </div>
        </div>

        <!-- Email -->
        <div class="col-md-4">
            <div class="card contact-card shadow-lg border-0 rounded-4 h-100">
                <div class="card-body text-center py-5">
                    <div class="icon-box bg-danger text-white mx-auto mb-4 shadow-lg">
                        <i class="bi bi-envelope-fill fs-2"></i>
                    </div>
                    <h5 class="fw-bold text-danger mb-2">Email Resmi</h5>
                    <p class="text-muted fs-5 mb-0"><b>psb@ponpesthayyiba.id</b></p>
                    <a href="mailto:psb@ponpesthayyiba.id"
                       class="btn btn-danger mt-4 rounded-pill px-4 shadow-sm btn-hover">
                        <i class="bi bi-send-fill me-2"></i> Kirim Email
                    </a>
                </div>
            </div>
        </div>

        <!-- Instagram -->
        <div class="col-md-4">
            <div class="card contact-card shadow-lg border-0 rounded-4 h-100">
                <div class="card-body text-center py-5">
                    <div class="icon-box mx-auto mb-4 shadow-lg"
                         style="background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fd5949 45%, #d6249f 60%, #285AEB 90%); color: #fff;">
                        <i class="bi bi-instagram fs-2"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Instagram</h5>
                    <p class="text-muted fs-5 mb-0"><b>@ponpesthayyiba</b></p>
                    <a href="https://instagram.com/ponpesthayyiba" target="_blank"
                       class="btn btn-dark mt-4 rounded-pill px-4 shadow-sm btn-hover">
                        <i class="bi bi-eye me-2"></i> Lihat Profil
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="{{ url('/psb') }}"
           class="btn btn-danger px-5 py-2 shadow-lg fw-semibold rounded-pill btn-back">
            <i class="bi bi-arrow-left-circle me-2"></i> Kembali
        </a>
    </div>
</div>

<style>
.contact-section {
    background: linear-gradient(180deg, #fffaf5 0%, #fff2ec 100%);
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
}

.contact-title {
    letter-spacing: 1px;
    position: relative;
    text-transform: uppercase;
    text-shadow: 1px 2px 6px rgba(184, 0, 0, 0.15);
}

.contact-title::after {
    content: "";
    position: absolute;
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, #b80000, #ff9900);
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    border-radius: 2px;
}

/* Kartu kontak elegan */
.contact-card {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.4);
    transition: all 0.4s ease;
}
.contact-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 14px 30px rgba(0, 0, 0, 0.15);
}

/* Ikon bulat */
.icon-box {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}
.contact-card:hover .icon-box {
    transform: scale(1.15) rotate(6deg);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
}

/* Tombol */
.btn-hover {
    transition: all 0.3s ease;
}
.btn-hover:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
}

/* Tombol kembali elegan */
.btn-back {
    background-color: #b80000;
    color: #fff;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-back:hover {
    background-color: #ffcc00;
    color: #a00000;
    transform: scale(1.05);
}
</style>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
@endsection
