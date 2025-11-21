@extends('layout.app')

@section('content')
<div class="container mt-5">

    <h2 class="mb-4">Riwayat Request Surat</h2>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Jenis Surat</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Tanggal Request</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($surats as $index => $surat)
                        <tr class="text-center align-middle">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $surat->jenisSurat?->nama_jenis ?? '-' }}</td>
                            <td>{{ $surat->keterangan ?? '-' }}</td>
                            <td>
                                @php $status = $surat->status?->nama_status ?? '-' @endphp
                                @if($status == 'Menunggu')
                                    <span class="badge bg-warning text-dark">{{ $status }}</span>
                                @elseif($status == 'Disetujui')
                                    <span class="badge bg-success">{{ $status }}</span>
                                @elseif($status == 'Ditolak')
                                    <span class="badge bg-danger">{{ $status }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ $status }}</span>
                                @endif
                            </td>
                            <td>{{ $surat->created_at?->format('d M Y H:i') ?? '-' }}</td>
                            <td>
                                <a href="{{ route('surat.show', $surat->id) }}"
                                   class="btn btn-primary btn-sm">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada request surat.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
