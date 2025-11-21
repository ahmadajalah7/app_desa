@extends('layout.landing')

@section('title', 'Beranda')

@section('content')
<div class="position-relative" style="min-height:100vh; background-image: url('{{ asset('images/desa.jpg') }}'); background-size: cover; background-position: center;">

    <!-- Overlay -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0,0,0,0.4); z-index:0;"></div>

    <!-- Konten hero -->
    <div class="d-flex flex-column justify-content-start align-items-center text-center text-white position-relative z-1" style="padding-top:50px; padding-left:15px; padding-right:15px;">

        <!-- Hero Text -->
        <h1 class="fw-bold mb-2" style="font-size:3rem;">Selamat Datang di Website Desa Kadulimus</h1>
        <h3 class="fw-semibold mb-4" style="font-size:1.5rem;">Membangun Desa Kadulimus Sebagai Sarana Informasi</h3>

        <!-- Teks Pengantar Visi & Misi -->
        <p class="fw-semibold mb-5 px-3 py-2 rounded" style="background-color: rgba(0,0,0,0.5); font-size:1.1rem;">
            Berikut adalah Visi dan Misi Desa Kadulimus
        </p>

        <!-- Visi & Misi -->
        <div class="d-flex flex-wrap justify-content-center gap-5">
            <!-- Visi -->
            <div class="card bg-white shadow rounded-3 border-0 p-4" style="width:auto; max-width:380px;">
                <i class="bi bi-lightbulb-fill display-3 mb-3 text-warning d-block text-center"></i>
                <h5 class="fw-bold mb-3 text-center" style="font-size:1.3rem; color:#000;">Visi</h5>
                <p class="mb-0 text-dark text-justify" style="font-size:1rem; line-height:1.5;">
                    Bekerja melayani warga masyarakat Desa Kadulimus dilandasi niat ibadah demi tercapainya masyarakat Maju, Tumbu, Sejahtera, dan Berakhlak Mulia.
                </p>
            </div>

            <!-- Misi -->
            <div class="card bg-white shadow rounded-3 border-0 p-4" style="width:auto; max-width:380px;">
                <i class="bi bi-flag-fill display-3 mb-3 text-danger d-block text-center"></i>
                <h5 class="fw-bold mb-3 text-center" style="font-size:1.3rem; color:#000;">Misi</h5>
                <ul class="list-unstyled ps-3 mb-0 text-dark" style="font-size:1rem; line-height:1.5; text-align: justify;">
                    <li><i class="bi bi-check2-circle me-2"></i> Pemerintah Desa transparan</li>
                    <li><i class="bi bi-check2-circle me-2"></i> Tingkatkan SDM</li>
                    <li><i class="bi bi-check2-circle me-2"></i> Peran aktif organisasi</li>
                    <li><i class="bi bi-check2-circle me-2"></i> Pelayanan Pemerintah Desa</li>
                    <li><i class="bi bi-check2-circle me-2"></i> Masyarakat hidup sehat</li>
                    <li><i class="bi bi-check2-circle me-2"></i> Optimalisasi BUMDesa</li>
                    <li><i class="bi bi-check2-circle me-2"></i> Masyarakat aman dan nyaman</li>
                </ul>
            </div>
        </div>

    </div>
</div>

<style>
    html, body {
        height: 100%;
        margin: 0;
        overflow: hidden; /* hilangkan scroll */
    }
</style>
@endsection
{{-- resources/views/landing/beranda.blade.php --}}
@extends('layout.landing')

@section('title', 'Beranda')

@section('content')
<div class="position-relative" style="min-height:100vh; background-image: url('{{ asset('images/desa.jpg') }}'); background-size: cover; background-position: center;">

    <!-- Overlay -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0,0,0,0.4); z-index:0;"></div>

    <!-- Konten Hero & Visi-Misi -->
    <div class="d-flex flex-column justify-content-start align-items-center text-center text-white position-relative z-1" style="padding-top:50px; padding-left:15px; padding-right:15px;">

        <!-- Hero Text -->
        <h1 class="fw-bold mb-2" style="font-size:3rem;">Selamat Datang di Website Desa Kadulimus</h1>
        <h3 class="fw-semibold mb-4" style="font-size:1.5rem;">Membangun Desa Kadulimus Sebagai Sarana Informasi</h3>

        <!-- Teks Pengantar -->
        <p class="fw-semibold mb-5 px-3 py-2 rounded" style="background-color: rgba(0,0,0,0.5); font-size:1.1rem;">
            Berikut adalah Visi dan Misi Desa Kadulimus
        </p>

        <!-- Visi & Misi -->
        <div class="d-flex flex-wrap justify-content-center gap-5">
            <!-- Visi -->
            <div class="card bg-white shadow rounded-3 border-0 p-4" style="width:auto; max-width:380px;">
                <i class="bi bi-lightbulb-fill display-3 mb-3 text-warning d-block text-center"></i>
                <h5 class="fw-bold mb-3 text-center" style="font-size:1.3rem; color:#000;">Visi</h5>
                <p class="mb-0 text-dark text-justify" style="font-size:1rem; line-height:1.5;">
                    Bekerja melayani warga masyarakat Desa Kadulimus dilandasi niat ibadah demi tercapainya masyarakat Maju, Tumbu, Sejahtera, dan Berakhlak Mulia.
                </p>
            </div>

            <!-- Misi -->
            <div class="card bg-white shadow rounded-3 border-0 p-4" style="width:auto; max-width:380px;">
                <i class="bi bi-flag-fill display-3 mb-3 text-danger d-block text-center"></i>
                <h5 class="fw-bold mb-3 text-center" style="font-size:1.3rem; color:#000;">Misi</h5>
                <ul class="list-unstyled ps-3 mb-0 text-dark" style="font-size:1rem; line-height:1.5; text-align: justify;">
                    <li><i class="bi bi-check2-circle me-2"></i> Pemerintah Desa transparan</li>
                    <li><i class="bi bi-check2-circle me-2"></i> Tingkatkan SDM</li>
                    <li><i class="bi bi-check2-circle me-2"></i> Peran aktif organisasi</li>
                    <li><i class="bi bi-check2-circle me-2"></i> Pelayanan Pemerintah Desa</li>
                    <li><i class="bi bi-check2-circle me-2"></i> Masyarakat hidup sehat</li>
                    <li><i class="bi bi-check2-circle me-2"></i> Optimalisasi BUMDesa</li>
                    <li><i class="bi bi-check2-circle me-2"></i> Masyarakat aman dan nyaman</li>
                </ul>
            </div>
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
