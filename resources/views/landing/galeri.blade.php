{{-- resources/views/landing/galeri.blade.php --}}
@extends('layout.landing')

@section('title', 'Galeri Desa')

@section('content')
<div class="position-relative" style="min-height:100vh; background-image: url('{{ asset('images/desa.jpg') }}'); background-size: cover; background-position: center;">

    <!-- Overlay -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0,0,0,0.4); z-index:0;"></div>

    <!-- Konten -->
    <div class="container position-relative z-1 py-5 text-dark">
        <div class="text-center mb-5 text-white">
            <h1 class="fw-bold mb-2" style="font-size:3rem;">Galeri Desa Kadulimus</h1>
            <h3 class="fw-semibold mb-4" style="font-size:1.5rem;">Kumpulan foto dan video kegiatan desa</h3>
        </div>

        <!-- Grid Galeri Modern -->
        <div class="row g-4">
            <!-- Card 1 -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card shadow-sm border-0 h-100">
                    <div class="position-relative">
                        <img src="{{ asset('images/gt.jpg') }}" class="card-img-top" alt="Galeri 1" style="height:220px; object-fit:cover; border-top-left-radius:0.75rem; border-top-right-radius:0.75rem;">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold mb-2">Kegiatan Gotong Royong</h5>
                        <p class="text-muted mb-3" style="font-size:0.95rem; line-height:1.5;">
                            Dokumentasi kegiatan gotong royong warga Desa Kadulimus membersihkan lingkungan.
                        </p>
                        <div class="mt-auto text-end">
                            <a href="#" class="btn btn-primary btn-sm">Lihat</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card shadow-sm border-0 h-100">
                    <div class="position-relative">
                        <img src="{{ asset('images/ft.jpg') }}" class="card-img-top" alt="Galeri 2" style="height:220px; object-fit:cover; border-top-left-radius:0.75rem; border-top-right-radius:0.75rem;">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold mb-2">Festival Budaya Desa</h5>
                        <p class="text-muted mb-3" style="font-size:0.95rem; line-height:1.5;">
                            Momen festival budaya dengan tarian dan musik tradisional Desa Kadulimus.
                        </p>
                        <div class="mt-auto text-end">
                            <a href="#" class="btn btn-success btn-sm">Lihat</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card shadow-sm border-0 h-100">
                    <div class="position-relative">
                        <img src="{{ asset('images/pn.jpg') }}" class="card-img-top" alt="Galeri 3" style="height:220px; object-fit:cover; border-top-left-radius:0.75rem; border-top-right-radius:0.75rem;">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="fw-bold mb-2">Panen Raya Hasil Bumi</h5>
                        <p class="text-muted mb-3" style="font-size:0.95rem; line-height:1.5;">
                            Warga Desa Kadulimus merayakan panen hasil bumi dengan penuh sukacita.
                        </p>
                        <div class="mt-auto text-end">
                            <a href="#" class="btn btn-warning btn-sm">Lihat</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tambah card lain sesuai kebutuhan -->
        </div>
    </div>
</div>

<style>
    html, body {
        height: 100%;
        margin: 0;
        overflow: hidden; /* hilangkan scroll halaman */
    }

    /* Scroll indicator */
    .d-flex.overflow-auto::-webkit-scrollbar {
        height: 8px;
    }

    .d-flex.overflow-auto::-webkit-scrollbar-thumb {
        background-color: rgba(0,0,0,0.3);
        border-radius: 4px;
    }

    .d-flex.overflow-auto::-webkit-scrollbar-track {
        background: transparent;
    }
</style>
@endsection
