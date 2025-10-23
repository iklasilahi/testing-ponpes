@extends('layouts.main')

@section('title', 'Kepala Sekolah')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-4 text-danger fw-bold">Kepala Sekolah</h1>

    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="card shadow-lg border-0">
                <img src="{{ asset('images/kepalasekolah.jpg') }}" class="card-img-top rounded-circle p-4" alt="Kepala Sekolah">
                <div class="card-body">
                    <h3 class="card-title text-danger fw-bold">KH. Ahmad Mustofa</h3>
                    <p class="card-text text-muted">
                        Kepala sekolah Pondok Pesantren Thyyiba, memimpin dengan visi membangun generasi Qur’ani yang berwawasan luas, berakhlak mulia, dan siap menghadapi tantangan zaman.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
