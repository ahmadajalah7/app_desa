{{-- resources/views/landing/profil.blade.php --}}
@extends('layout.landing')

@section('title', 'Profil Desa')

@section('content')
<div class="position-relative" style="min-height:100vh; background-image: url('{{ asset('images/desa.jpg') }}'); background-size: cover; background-position: center;">

    <!-- Overlay -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0,0,0,0.4); z-index:0;"></div>

    <!-- Konten Profil -->
    <div class="d-flex flex-column justify-content-start align-items-center text-center text-white position-relative z-1" style="padding-top:50px; padding-left:15px; padding-right:15px;">

        <!-- Hero Text -->
        <h1 class="fw-bold mb-2" style="font-size:3rem;">Profil Desa Kadulimus</h1>
        <h3 class="fw-semibold mb-4" style="font-size:1.5rem;">Mengenal sejarah dan nilai-nilai Desa Kadulimus</h3>

        <!-- Card Sejarah -->
        <div class="card bg-white shadow rounded-3 border-0 p-3 text-dark" style="width:auto; max-width:700px;">
            <div class="d-flex align-items-center mb-2">
                <i class="bi bi-book display-4 me-3 text-primary"></i>
                <h4 class="fw-bold mb-0">Sejarah Desa</h4>
            </div>
            <p style="font-size:1rem; line-height:1.5; text-align: justify;">
                Desa Kadulimus didirikan pada awal abad ke-20 dengan tujuan membangun masyarakat yang mandiri dan sejahtera. Desa ini memiliki sejarah panjang dalam pengembangan pertanian, pendidikan, dan seni lokal. Warga desa berkomitmen menjaga tradisi, nilai budaya, serta kerjasama dalam membangun kesejahteraan bersama.
            </p>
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
