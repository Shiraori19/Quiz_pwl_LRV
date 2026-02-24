<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;

// Halaman Welcome Default 
Route::get('/', function () {
    return view('welcome');
});
// Halaman About (Statis) 
Route::get('/about', function () {
    return view('about');
});
// Halaman Profile Mahasiswa 
Route::get('/profile', function () {
    $data = [
        'nama' => 'Muhamad ihsan al zidane',
        'nim' => '31242324',
        'kelas' => 'MI-KIP-P1',
        'mata_kuliah' => 'Pemrograman Web Lanjut',
        'dosen' => 'Rudi Kurniawan'
    ];
    return view('profile', $data);
});
// Halaman Informasi Kampus 
Route::view('/kampus', 'kampus', [
    'nama_kampus' => 'STMIK IKMI Cirebon',
    'alamat' => 'Jl. Perjuangan No. 10B',
    'fakultas' => [
        'Teknik Informatika',
        'Sistem Informasi',
        'Manajemen Informatika'
    ]
]);
Route::get('/cv', function () {
    return view('cv', [
        'nama' => 'Muhamad ihsan al zidane',
        'nim' => '31242324',
        'kelas' => 'MI-KIP-P1'
    ]);
});
Route::resource('/koleksi', BukuController::class);