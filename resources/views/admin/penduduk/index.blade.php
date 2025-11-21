@extends('layout.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Data Penduduk</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NIK</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Jenis Kelamin</th>
                <th>Agama</th>
                <th>Pekerjaan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penduduks as $p)
            <tr>
                <td>{{ $p->nik }}</td>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->alamat }}</td>
                <td>{{ $p->jenis_kelamin }}</td>
                <td>{{ $p->agama }}</td>
                <td>{{ $p->pekerjaan }}</td>
                <td>{{ $p->status }}</td>
                <td>
                    @if($p->status === 'pending')
                        <form action="{{ route('admin.penduduk.verify', $p->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm">Verifikasi</button>
                        </form>
                    @else
                        <span class="badge bg-success">Aktif</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
