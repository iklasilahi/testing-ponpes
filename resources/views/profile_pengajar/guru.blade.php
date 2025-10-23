@extends('layouts.main')

@section('title', 'Guru')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-4 text-danger fw-bold">Guru & Tenaga Pengajar</h1>

    <div class="row g-4">
        @php
            $guru = [
                ['nama'=>'Ust. Rahmat Hidayat','mapel'=>'Fiqih','foto'=>'guru1.jpg'],
                ['nama'=>'Ust.ah Siti Aminah','mapel'=>'Bahasa Arab','foto'=>'guru2.jpg'],
                ['nama'=>'Ust. Muhammad Fikri','mapel'=>'Al-Qur’an & Hadits','foto'=>'guru3.jpg'],
                ['nama'=>'Ust.ah Nurul Hidayah','mapel'=>'Aqidah Akhlak','foto'=>'guru4.jpg'],
                ['nama'=>'Ust. Ali Murtadho','mapel'=>'Kitab Kuning','foto'=>'guru5.jpg'],
            ];
        @endphp

        @foreach($guru as $g)
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card h-100 shadow border-0">
                <img src="{{ asset('images/'.$g['foto']) }}" class="card-img-top" alt="{{ $g['nama'] }}">
                <div class="card-body text-center">
                    <h5 class="card-title fw-bold text-danger">{{ $g['nama'] }}</h5>
                    <p class="card-text text-muted">Mengajar: {{ $g['mapel'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
