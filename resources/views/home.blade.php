@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="p-5 bg-white rounded shadow-sm border">
            <h1 class="display-5 fw-bold text-primary">Halo, {{ $namaUser }}!</h1>
            <p class="lead">Selamat datang di implementasi tugas Laravel Blade dan Bootstrap.</p>
            <hr class="my-4">
            
            <h4 class="mb-3">Daftar Materi yang Dipelajari:</h4>
            <ul class="list-group">
                @foreach($poinPembelajaran as $materi)
                    <li class="list-group-item d-flex align-items-center">
                        <span class="badge bg-success me-2">✓</span> {{ $materi }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="col-md-4 mt-4 mt-md-0">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white fw-bold">
                Status Sistem
            </div>
            <div class="card-body">
                @if($statusLogin)
                    <div class="alert alert-success mb-0" role="alert">
                        <strong>Status:</strong> Anda berhasil masuk sebagai Siswa.
                    </div>
                @else
                    <div class="alert alert-danger mb-0" role="alert">
                        <strong>Status:</strong> Sesi tidak aktif. Silakan login kembali.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection