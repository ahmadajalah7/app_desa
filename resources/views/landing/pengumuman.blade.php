{{-- resources/views/landing/pengumuman.blade.php --}}
@extends('layout.landing')

@section('title', 'Berita & Pengumuman')

@section('content')
<div class="position-relative" style="min-height:100vh; background-image: url('{{ asset('images/desa.jpg') }}'); background-size: cover; background-position: center;">

    <!-- Overlay -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0,0,0,0.4); z-index:0;"></div>

    <!-- Konten Hero & Berita -->
    <div class="container position-relative z-1 py-5 text-white">
        <div class="text-center mb-5">
            <h1 class="fw-bold mb-2" style="font-size:3rem;">Berita & Pengumuman Desa Kadulimus</h1>
            <h3 class="fw-semibold mb-4" style="font-size:1.5rem;">Informasi terbaru tentang kegiatan dan pengumuman desa</h3>
        </div>

        <!-- Baris Berita Responsive (3 per baris di desktop) -->
        <div class="row g-4">
            <!-- Card 1 -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card bg-white shadow rounded-3 border-0 h-100 text-dark">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-megaphone display-3 me-3 text-primary"></i>
                            <h5 class="fw-bold mb-0">Pengumuman Pembangunan Jalan Desa</h5>
                        </div>
                        <p style="font-size:1rem; line-height:1.6; text-align: justify;">
                            Pemerintah Desa Kadulimus akan memulai pembangunan jalan utama desa mulai tanggal 1 September 2025...
                        </p>
                        <div class="mt-auto text-end">
                            <a href="#" class="btn btn-primary btn-sm">Detail</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card bg-white shadow rounded-3 border-0 h-100 text-dark">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-calendar-event display-3 me-3 text-success"></i>
                            <h5 class="fw-bold mb-0">Kegiatan Gotong Royong Desa</h5>
                        </div>
                        <p style="font-size:1rem; line-height:1.6; text-align: justify;">
                            Dalam rangka membersihkan lingkungan dan fasilitas umum, Desa Kadulimus mengadakan kegiatan gotong royong pada tanggal 10 Agustus 2025...
                        </p>
                        <div class="mt-auto text-end">
                            <a href="#" class="btn btn-success btn-sm">Detail</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card bg-white shadow rounded-3 border-0 h-100 text-dark">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-newspaper display-3 me-3 text-danger"></i>
                            <h5 class="fw-bold mb-0">Laporan Kegiatan Posyandu Bulanan</h5>
                        </div>
                        <p style="font-size:1rem; line-height:1.6; text-align: justify;">
                            Posyandu Desa Kadulimus melaksanakan kegiatan rutin bulanan pada tanggal 5 Agustus 2025...
                        </p>
                        <div class="mt-auto text-end">
                            <a href="#" class="btn btn-danger btn-sm">Detail</a>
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
