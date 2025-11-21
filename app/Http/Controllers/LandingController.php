<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index() {
        return view('landing.index');
    }

    public function struktur() {
        return view('landing.struktur');
    }

    public function profil() {
        return view('landing.profil');
    }

    public function pengumuman() {
        return view('landing.pengumuman');
    }

    public function potensi() {
        return view('landing.potensi');
    }

    public function galeri() {
        return view('landing.galeri');
    }

    public function kontak() {
        return view('landing.kontak');
    }
}
