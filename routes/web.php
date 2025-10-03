<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\WebController;
use App\Models\Message;

Route::get('/', [WebController::class, 'beranda'])->name('beranda');
Route::get('/sejarah', [WebController::class, 'sejarah'])->name('sejarah');

// Rute untuk Potensi Desa
Route::get('/potensi-desa', [WebController::class, 'potensiDesa'])->name('potensi-desa');
Route::get('/potensi-desa/{potensiDesa:slug}', [WebController::class, 'detailPotensiDesa'])->name('potensi-desa.detail');

Route::get('/galeri', [WebController::class, 'galeri'])->name('galeri');
Route::get('/kontak', [WebController::class, 'kontak'])->name('kontak');

// Simpan pesan dari form kontak
Route::post('/messages', function (Request $request) {
    $validated = $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email',
        'phone'   => 'nullable|string|max:20',
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
    ]);

    Message::create($validated);

    return back()->with('success', 'Pesan berhasil dikirim ✅');
})->name('messages.store');
