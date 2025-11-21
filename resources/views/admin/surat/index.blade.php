@extends('layout.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Daftar Surat</h2>

    {{-- Pesan Sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Filter --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Filter Jenis Surat</label>
                    <select name="jenis_id" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Semua Jenis --</option>
                        @foreach($jenisSurat as $jenis)
                            <option value="{{ $jenis->id }}" {{ request('jenis_id') == $jenis->id ? 'selected' : '' }}>
                                {{ $jenis->nama_jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Filter Status</label>
                    <select name="status_id" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Semua Status --</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status->id }}" {{ request('status_id') == $status->id ? 'selected' : '' }}>
                                {{ $status->nama_status }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.surat.index') }}" class="btn btn-secondary w-100">Reset Filter</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Surat --}}
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped table-bordered table-hover mb-0">
                <thead class="table-light text-center">
                    <tr>
                        <th>No</th>
                        <th>Nomor Surat</th>
                        <th>Pemohon</th>
                        <th>Jenis Surat</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th>Tanggal Request</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @forelse($surats as $i => $surat)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $surat->nomor_surat }}</td>
                            <td>{{ $surat->user->name }}</td>
                            <td>{{ $surat->jenisSurat->nama_jenis }}</td>
                            <td>
                                @php $statusName = $surat->status->nama_status; @endphp
                                @if($statusName == 'Menunggu')
                                    <span class="badge bg-warning text-dark">{{ $statusName }}</span>
                                @elseif($statusName == 'Disetujui')
                                    <span class="badge bg-success">{{ $statusName }}</span>
                                @elseif($statusName == 'Ditolak')
                                    <span class="badge bg-danger">{{ $statusName }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ $statusName }}</span>
                                @endif
                            </td>
                            <td>{{ $surat->keterangan ?? '-' }}</td>
                            <td>{{ $surat->created_at->format('d-m-Y') }}</td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    <form method="POST" action="{{ route('admin.surat.update_status', $surat->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                            @foreach($statuses as $status)
                                                <option value="{{ $status->id }}" {{ $surat->status_id == $status->id ? 'selected' : '' }}>
                                                    {{ $status->nama_status }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                    <a href="{{ route('admin.surat.show', $surat->id) }}" class="btn btn-primary btn-sm mt-1">
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Belum ada surat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
