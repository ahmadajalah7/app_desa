{{-- resources/views/landing/struktur.blade.php --}}
@extends('layout.landing')

@section('title', 'Struktur')

@section('content')
<div class="position-relative" style="min-height:100vh; background-image: url('{{ asset('images/desa.jpg') }}'); background-size: cover; background-position: center;">

    <!-- Overlay -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0,0,0,0.4); z-index:0;"></div>

    <!-- Konten Hero & Struktur -->
    <div class="d-flex flex-column justify-content-start align-items-center text-center text-white position-relative z-1" style="padding-top:50px; padding-left:15px; padding-right:15px;">

        <!-- Hero Text -->
        <h1 class="fw-bold mb-2" style="font-size:3rem;">Struktur Organisasi Desa Kadulimus</h1>
        <h3 class="fw-semibold mb-4" style="font-size:1.5rem;">Daftar struktur terbaru beserta nama jabatan dan anggotanya</h3>

        <!-- Card Struktur -->
        <div class="card bg-white shadow rounded-3 border-0 p-3 text-dark" style="width:auto; max-width:700px;">
            <h4 class="fw-bold mb-2">Bagan Struktur Organisasi</h4>
            <img src="{{ asset('images/st.png') }}" alt="Bagan Struktur Organisasi Desa Kadulimus" class="img-fluid rounded mb-2">
        </div>

    </div>
</div>

<style>
    html, body {
        height: 100%;
        margin: 0;
        overflow: hidden;
    }
</style>
@endsection
