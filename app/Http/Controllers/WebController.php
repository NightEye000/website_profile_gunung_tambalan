<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\Sejarah;
use App\Models\PotensiDesa; // Mengganti model Berita
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class WebController extends Controller
{
    /**
     * Menampilkan halaman beranda dengan potensi desa dan galeri terbaru.
     */
    public function beranda()
    {
        // Mengambil data Potensi Desa terbaru
        $potensiTerbaru = PotensiDesa::orderBy('created_at', 'desc')->take(3)->get();
        $galeriTerbaru = Galeri::orderBy('created_at', 'desc')->take(6)->get();
        return view('web.beranda', compact('potensiTerbaru', 'galeriTerbaru'));
    }

    /**
     * Menampilkan halaman sejarah.
     */
    public function sejarah()
    {
        $sejarah = Sejarah::firstOrCreate([]);
        return view('web.sejarah', compact('sejarah'));
    }

    /**
     * Menampilkan daftar semua potensi desa dengan pagination.
     */
    public function potensiDesa()
    {
        $semuaPotensi = PotensiDesa::orderBy('created_at', 'desc')->paginate(9);
        return view('web.potensi-desa.index', compact('semuaPotensi'));
    }

    /**
     * Menampilkan detail dari satu potensi desa berdasarkan slug.
     */
    public function detailPotensiDesa(PotensiDesa $potensiDesa)
    {
        return view('web.potensi-desa.detail', compact('potensiDesa'));
    }

    /**
     * Menampilkan semua foto galeri dengan pagination.
     */
    public function galeri()
    {
        $semuaGaleri = Galeri::orderBy('created_at', 'desc')->paginate(12);
        return view('web.galeri.index', compact('semuaGaleri'));
    }

    /**
     * Menampilkan halaman kontak statis.
     */
    public function kontak()
    {
        return view('web.kontak');
    }
}