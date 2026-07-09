<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Data dummy untuk diuji di halaman Blade
    $namaUser = "Nuzul";
    $statusLogin = true;
    $poinPembelajaran = [
        'Sintaks Dasar Blade ({{ }}, @if, @foreach)',
        'Sistem Layout & Component Blade',
        'Integrasi Framework CSS (Bootstrap Grid)',
        'Pembuatan Tampilan Web Sederhana'
    ];

    return view('home', compact('namaUser', 'statusLogin', 'poinPembelajaran'));
});
