@extends('layout.app')

@section('content')
<div class="container mt-5">

    <h2 class="mb-4">Detail Request Surat</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            {{-- Tombol Download PDF --}}
            <div class="mb-4 d-flex justify-content-end">
                <a href="{{ route('surat.pdf', $requestSurat->id) }}"
                   class="btn btn-danger">
                    <i class="bi bi-file-earmark-pdf"></i> Download PDF
                </a>
            </div>

            {{-- Informasi Surat --}}
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label fw-semibold">Jenis Surat:</label>
                <div class="col-sm-9">
                    <p class="form-control-plaintext">{{ $requestSurat->jenisSurat?->nama_jenis ?? '-' }}</p>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label fw-semibold">Keterangan:</label>
                <div class="col-sm-9">
                    <p class="form-control-plaintext">{{ $requestSurat->keterangan ?? '-' }}</p>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label fw-semibold">Status:</label>
                <div class="col-sm-9">
                    @php $status = $requestSurat->status?->nama_status ?? '-' @endphp
                    @if($status == 'Menunggu')
                        <span class="badge bg-warning text-dark">{{ $status }}</span>
                    @elseif($status == 'Disetujui')
                        <span class="badge bg-success">{{ $status }}</span>
                    @elseif($status == 'Ditolak')
                        <span class="badge bg-danger">{{ $status }}</span>
                    @else
                        <span class="badge bg-secondary">{{ $status }}</span>
                    @endif
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label fw-semibold">Tanggal Request:</label>
                <div class="col-sm-9">
                    <p class="form-control-plaintext">{{ $requestSurat->created_at?->format('d M Y H:i') ?? '-' }}</p>
                </div>
            </div>

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label fw-semibold">Persyaratan:</label>
                <div class="col-sm-9">
                    @if($requestSurat->persyaratan && $requestSurat->persyaratan->count() > 0)
                        <ul class="list-group">
                            @foreach($requestSurat->persyaratan as $syarat)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><strong>{{ $syarat->field }}</strong></span>

                                    {{-- Cek apakah persyaratan berupa file --}}
                                    @if($syarat->value && Str::startsWith($syarat->value, ['uploads/', 'storage/']))
                                        @php
                                            $ext = pathinfo($syarat->value, PATHINFO_EXTENSION);
                                        @endphp

                                        @if(in_array(strtolower($ext), ['jpg','jpeg','png','gif']))
                                            <a href="{{ asset($syarat->value) }}" target="_blank">
                                                <img src="{{ asset($syarat->value) }}" alt="file" class="img-thumbnail" style="max-width: 100px;">
                                            </a>
                                        @elseif($ext === 'pdf')
                                            <a href="{{ asset($syarat->value) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-file-earmark-pdf"></i> Lihat PDF
                                            </a>
                                        @else
                                            <a href="{{ asset($syarat->value) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-paperclip"></i> Download File
                                            </a>
                                        @endif
                                    @else
                                        <span>{{ $syarat->value }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="form-control-plaintext">-</p>
                    @endif
                </div>
            </div>

            {{-- Tombol Kembali --}}
            <div class="mt-4">
                <a href="{{ route('riwayat_surat') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </div>
    </div>

</div>
@endsection
