@extends('layout.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Detail Surat</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Nomor Surat:</strong>
                    <p>{{ $surat->nomor_surat ?? '-' }}</p>
                </div>
                <div class="col-md-6">
                    <strong>Pemohon:</strong>
                    <p>{{ $surat->user->name ?? '-' }}</p>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Jenis Surat:</strong>
                    <p>{{ $surat->jenisSurat->nama_jenis ?? '-' }}</p>
                </div>
                <div class="col-md-6">
                    <strong>Status:</strong>
                    @php $statusName = $surat->status->nama_status ?? '-' @endphp
                    @if($statusName == 'Menunggu')
                        <span class="badge bg-warning text-dark">{{ $statusName }}</span>
                    @elseif($statusName == 'Disetujui')
                        <span class="badge bg-success">{{ $statusName }}</span>
                    @elseif($statusName == 'Ditolak')
                        <span class="badge bg-danger">{{ $statusName }}</span>
                    @else
                        <span class="badge bg-secondary">{{ $statusName }}</span>
                    @endif
                </div>
            </div>

            <div class="mb-3">
                <strong>Keterangan:</strong>
                <p>{{ $surat->keterangan ?? '-' }}</p>
            </div>

            <div class="mb-3">
                <strong>Tanggal Request:</strong>
                <p>{{ $surat->created_at->format('d-m-Y H:i') }}</p>
            </div>

            <a href="{{ route('admin.surat.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection
