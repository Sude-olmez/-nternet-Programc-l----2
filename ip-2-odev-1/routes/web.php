<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Formu göstermek için route
Route::get('/', function () {
    return view('basvuru'); // basvuru.blade.php dosyasını göster
});

// Form verisinin gönderileceği ve işleneceği route
Route::post('/basvuru', [App\Http\Controllers\BasvuruController::class, 'kaydet'])->name('basvuru.kaydet');
