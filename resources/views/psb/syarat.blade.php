@extends('layouts.main')

@section('content')
<style>
.psb-requirements {
    background: linear-gradient(180deg, #fff8f3 0%, #fff1e3 100%);
    padding: 60px 20px 100px;
    font-family: 'Poppins', sans-serif;
    position: relative;
    top: -30px;
    text-align: center;
}

.psb-requirements h2 {
    color: #a00000;
    font-size: 42px;
    font-weight: 900;
    margin-bottom: 35px;
    text-transform: uppercase;
    letter-spacing: 2px;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.1);
}

.requirements-card {
    background: #ffffff;
    border-radius: 20px;
    padding: 50px 40px;
    max-width: 850px;
    margin: 0 auto;
    box-shadow: 0 10px 30px rgba(160, 0, 0, 0.15);
    transition: all 0.4s ease;
    border-top: 6px solid #a00000;
    border-bottom: 6px solid #a00000;
}

.requirements-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(160, 0, 0, 0.25);
}

.requirements-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.requirements-list li {
    background: #fff7f3;
    border-left: 6px solid #a00000;
    border-radius: 10px;
    padding: 18px 22px;
    margin-bottom: 18px;
    font-size: 17px;
    color: #333;
    font-weight: 500;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    line-height: 1.6;
    transition: all 0.3s ease;
}

.requirements-list li i {
    color: #a00000;
    font-size: 22px;
    margin-top: 2px;
    flex-shrink: 0;
}

.requirements-list li:hover {
    background-color: #fff1e9;
    transform: scale(1.015);
}

.requirements-list a {
    color: #a00000;
    font-weight: 600;
    text-decoration: none;
}

.requirements-list a:hover {
    color: #ffb300;
    text-decoration: underline;
}

.psb-requirements .btn {
    background-color: #a00000;
    color: #fff;
    border-radius: 12px;
    font-weight: 700;
    padding: 12px 35px;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    text-transform: uppercase;
    box-shadow: 0 4px 12px rgba(160, 0, 0, 0.3);
}

.psb-requirements .btn:hover {
    background-color: #ffcc00;
    color: #a00000;
    transform: scale(1.05);
}

/* 📱 Responsiveness */
@media (max-width: 992px) {
    .psb-requirements h2 {
        font-size: 32px;
        margin-bottom: 25px;
    }
    .requirements-card {
        padding: 40px 25px;
    }
    .requirements-list li {
        font-size: 16px;
        padding: 16px 18px;
    }
}

@media (max-width: 768px) {
    .psb-requirements {
        padding: 40px 15px 70px;
        top: -10px;
    }
    .psb-requirements h2 {
        font-size: 28px;
    }
    .requirements-card {
        border-radius: 16px;
        padding: 30px 20px;
        box-shadow: 0 6px 20px rgba(160, 0, 0, 0.15);
    }
    .requirements-list li {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        font-size: 15px;
    }
    .requirements-list li i {
        font-size: 20px;
        margin-bottom: 5px;
    }
    .psb-requirements .btn {
        width: 100%;
        padding: 12px 0;
        border-radius: 10px;
    }
}

@media (max-width: 480px) {
    .psb-requirements h2 {
        font-size: 24px;
    }
    .requirements-card {
        padding: 25px 15px;
    }
    .requirements-list li {
        font-size: 14px;
        padding: 14px 16px;
    }
    .psb-requirements .btn {
        font-size: 14px;
    }
}
</style>

<div class="psb-requirements text-center">
    <h2>Syarat Pendaftaran Santri Baru</h2>

    <div class="requirements-card">
        <ul class="requirements-list text-start">
            <li>
                <i class="fas fa-money-bill-wave"></i>
                Membayar uang pendaftaran sebesar <b>Rp 250.000</b> ke rekening berikut:<br>
                <b>BRI:</b> 543401030273532 (a.n Pesantren Thayyibah Fathurrahman) <br>
                <b>Bank Nagari:</b> 720102220097675 (a.n Pesantren Thayyibah IIBS)
            </li>

            <li>
                <i class="fas fa-edit"></i>
                Calon santri mengisi formulir pendaftaran melalui tautan:<br>
                <a href="http://bit.ly/3UYKAON" target="_blank">http://bit.ly/3UYKAON</a><br>
                dengan memasukkan password yang diberikan panitia.
            </li>

            <li>
                <i class="fas fa-users"></i>
                Orang tua / wali mengisi angket orang tua melalui tautan:<br>
                <a href="https://bit.ly/4RWGKG" target="_blank">https://bit.ly/4RWGKG</a><br>
                dengan memasukkan password yang diberikan panitia.
            </li>

            <li>
                <i class="fas fa-file-medical"></i>
                Menyerahkan <b>Surat Keterangan Sehat</b> dari Dokter.
            </li>

            <li>
                <i class="fas fa-image"></i>
                Menyerahkan <b>Pas Foto Berwarna 3x4</b> sebanyak <b>3 lembar</b>.
            </li>
        </ul>
    </div>

    <a href="{{ url('/psb') }}" class="btn mt-5">
        <i class="fas fa-arrow-left me-2"></i> Kembali
    </a>
</div>

<!-- Font Awesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
@endsection
