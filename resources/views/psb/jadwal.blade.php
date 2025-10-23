@extends('layouts.main')

@section('content')
<style>
/* 🌄 Bagian utama */
.jadwal-section {
    background: linear-gradient(180deg, #fffaf3 0%, #ffe8cf 100%);
    min-height: 100vh;
    padding: 80px 20px 100px;
    font-family: 'Poppins', sans-serif;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
}

/* 🟥 Judul */
.jadwal-title {
    text-align: center;
    color: #b80000;
    font-size: 40px;
    font-weight: 800;
    margin-top: -20px;
    margin-bottom: 45px;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-shadow: 1px 2px 6px rgba(184, 0, 0, 0.25);
    position: relative;
}

.jadwal-title::after {
    content: "";
    position: absolute;
    width: 90px;
    height: 4px;
    background: linear-gradient(90deg, #b80000, #ff9900);
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    border-radius: 3px;
}

/* 📋 Kotak tabel */
.table-container {
    overflow-x: auto;
    width: 85%;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
    background: #fff;
    padding: 25px;
    border-top: 6px solid #b80000;
    border-bottom: 6px solid #b80000;
    transition: all 0.3s ease-in-out;
}

.table-container:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
}

/* 📅 Tabel */
.jadwal-table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 12px;
    overflow: hidden;
}

.jadwal-table th {
    background: linear-gradient(90deg, #b80000, #d62b2b);
    color: #fff;
    text-align: center;
    font-size: 18px;
    padding: 15px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.jadwal-table td {
    background-color: #fff;
    text-align: center;
    padding: 14px 10px;
    font-size: 16px;
    color: #333;
    border-bottom: 1px solid #f1f1f1;
    transition: background 0.3s ease;
}

.jadwal-table tr:hover td {
    background-color: #fff7ec;
}

/* 🕹️ Tombol kembali */
.btn-back {
    background-color: #a00000;
    color: #fff;
    border-radius: 12px;
    font-weight: 700;
    padding: 12px 35px;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    text-transform: uppercase;
    box-shadow: 0 4px 12px rgba(160, 0, 0, 0.3);
    text-decoration: none;
    margin-top: 50px;
    display: inline-block;
}

.btn-back:hover {
    background-color: #ffcc00;
    color: #a00000;
    transform: scale(1.05);
}

/* 📱 Responsiveness */
@media (max-width: 992px) {
    .jadwal-title {
        font-size: 32px;
        margin-bottom: 30px;
    }
    .table-container {
        width: 90%;
        padding: 20px;
    }
    .jadwal-table th, .jadwal-table td {
        font-size: 15px;
        padding: 12px 8px;
    }
}

@media (max-width: 768px) {
    .jadwal-section {
        padding: 60px 10px 80px;
    }
    .jadwal-title {
        font-size: 28px;
    }
    .table-container {
        width: 100%;
        padding: 15px;
        border-radius: 16px;
    }
    .jadwal-table th {
        font-size: 14px;
        padding: 12px;
    }
    .jadwal-table td {
        font-size: 13.5px;
        padding: 10px;
    }
    .btn-back {
        width: 100%;
        padding: 12px 0;
        border-radius: 10px;
        font-size: 15px;
    }
}

@media (max-width: 480px) {
    .jadwal-title {
        font-size: 24px;
    }
    .jadwal-table th {
        font-size: 13px;
        padding: 10px;
    }
    .jadwal-table td {
        font-size: 12.5px;
        padding: 8px;
    }
}
</style>

<div class="jadwal-section">
    <h2 class="jadwal-title">Jadwal Pendaftaran Santri Baru 2025</h2>

    <div class="table-container">
        <table class="jadwal-table">
            <thead>
                <tr>
                    <th>Kegiatan</th>
                    <th>Gelombang 1</th>
                    <th>Gelombang 2</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Pendaftaran</td>
                    <td>10 Januari – 15 Maret 2025</td>
                    <td>20 Maret – 30 Juni 2025</td>
                </tr>
                <tr>
                    <td>Ujian Seleksi</td>
                    <td>22 Maret 2025</td>
                    <td>5 Juli 2025</td>
                </tr>
                <tr>
                    <td>Pengumuman Hasil</td>
                    <td>25 Maret 2025</td>
                    <td>8 Juli 2025</td>
                </tr>
                <tr>
                    <td>Daftar Ulang</td>
                    <td>1–10 April 2025</td>
                    <td>10–20 Juli 2025</td>
                </tr>
            </tbody>
        </table>
    </div>

    <a href="{{ url('/psb') }}" class="btn-back mt-5">
        <i class="bi bi-arrow-left-circle me-2"></i> Kembali
    </a>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
@endsection
