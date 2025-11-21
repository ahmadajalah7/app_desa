{{-- resources/views/landing/kontak.blade.php --}}
@extends('layout.landing')

@section('title', 'Kontak Desa')

@section('content')
<div class="position-relative" style="min-height:100vh; background-image: url('{{ asset('images/desa.jpg') }}'); background-size: cover; background-position: center;">

    <!-- Overlay -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0,0,0,0.4); z-index:0;"></div>

    <!-- Konten -->
    <div class="container position-relative z-1 py-5 text-white">
        <div class="text-center mb-5">
            <h1 class="fw-bold mb-2" style="font-size:3rem;">Kontak Desa Kadulimus</h1>
            <h3 class="fw-semibold mb-4" style="font-size:1.5rem;">Informasi alamat, kontak, dan lokasi desa</h3>
        </div>

        <!-- Baris Horizontal -->
        <div class="d-flex flex-row gap-3 justify-content-center flex-wrap">

            <!-- Detail Desa -->
            <div class="card bg-white shadow-sm border-0 text-dark p-3" style="flex:0 0 32%; min-height:320px;">
                <h5 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Detail Desa</h5>
                <ul class="list-unstyled" style="font-size:0.9rem; line-height:1.6;">
                    <li><i class="bi bi-123 me-2 text-primary"></i><strong>Kode Desa/Kelurahan:</strong> 3601202004</li>
                    <li><i class="bi bi-signpost-2 me-2 text-success"></i><strong>Luas Wilayah:</strong> 253 hektar</li>
                    <li><i class="bi bi-geo-alt me-2 text-danger"></i><strong>Koordinat:</strong> -6.396993 (Lintang), 106.06965 (Bujur)</li>
                    <li><i class="bi bi-arrow-up-circle me-2 text-warning"></i><strong>Ketinggian:</strong> 118 meter</li>
                    <li><i class="bi bi-house-door me-2 text-info"></i><strong>Alamat:</strong> Desa Kadulimus, Kecamatan Banjar</li>
                    <li><i class="bi bi-telephone me-2 text-secondary"></i><strong>Telepon:</strong> (021) 12345678</li>
                    <li><i class="bi bi-envelope me-2 text-primary"></i><strong>Email:</strong> info@desakadulimus.id</li>
                </ul>
            </div>

            <!-- Maps -->
            <div class="card bg-white shadow-sm border-0 p-0" style="flex:0 0 32%; min-height:320px;">
                <iframe
                    src="https://www.google.com/maps?q=-6.36200, 106.07978&z=15&output=embed"
                    width="100%"
                    height="100%"
                    style="border:0; border-radius:0.75rem;"
                    allowfullscreen=""
                    loading="lazy">
                </iframe>
            </div>

            <!-- Form Kontak -->
            <div class="card bg-white shadow-sm border-0 p-3 text-dark" style="flex:0 0 32%; min-height:320px;">
                <h5 class="fw-bold mb-3"><i class="bi bi-envelope-paper me-2"></i>Kirim Pesan</h5>
                <form action="#" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-2">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-2">
                        <label for="message" class="form-label">Pesan</label>
                        <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                    </div>
                    <div class="text-end mt-auto">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i>Kirim Pesan</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<style>
    html, body {
        height: 100%;
        margin: 0;
        overflow: hidden; /* hilangkan scroll halaman */
    }
</style>
@endsection
