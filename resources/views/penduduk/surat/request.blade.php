@extends('layout.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Request Surat</h2>

    {{-- Pesan Error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Pesan Success --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('store_request_surat') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Jenis Surat --}}
                <div class="mb-3">
                    <label class="form-label">Jenis Surat</label>
                    <select name="jenis_id" id="jenisSurat" class="form-select" required>
                        <option value="">-- Pilih Jenis Surat --</option>
                        @foreach($jenisSurat as $jenis)
                            <option value="{{ $jenis->id }}" {{ old('jenis_id') == $jenis->id ? 'selected' : '' }}>
                                {{ $jenis->nama_jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Container Persyaratan --}}
                <div id="persyaratanContainer">
                    <div class="alert alert-info">Persyaratan akan muncul setelah memilih jenis surat.</div>
                </div>

                {{-- Keterangan --}}
                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan') }}</textarea>
                </div>

                {{-- Submit Button --}}
                <button type="submit" class="btn btn-primary">Kirim Request</button>
            </form>

        </div>
    </div>
</div>

{{-- Script Dynamic Persyaratan --}}
<script>
document.addEventListener('DOMContentLoaded', function(){
    const jenisSelect = document.getElementById('jenisSurat');
    const container   = document.getElementById('persyaratanContainer');
    const baseUrl     = "{{ url('/get-persyaratan') }}";

    async function loadPersyaratan(jenisId){
        container.innerHTML = '<div class="alert alert-secondary">Memuat persyaratan...</div>';
        try{
            const res = await fetch(`${baseUrl}/${jenisId}`, { headers: { 'Accept': 'application/json' } });
            if(!res.ok) throw new Error('HTTP '+res.status);
            const data = await res.json();

            if(!Array.isArray(data) || data.length === 0){
                container.innerHTML = '<div class="alert alert-warning">Tidak ada persyaratan untuk jenis surat ini.</div>';
                return;
            }

            let html = '<h5 class="mb-3">Persyaratan</h5>';
            data.forEach(item => {
                const required = item.is_required ? 'required' : '';
                const label = item.nama_field;
                const name  = `persyaratan[${item.id}]`;

                if(item.tipe_input === 'textarea'){
                    html += `
                    <div class="mb-3">
                        <label class="form-label">${label}${item.is_required ? ' *' : ''}</label>
                        <textarea name="${name}" class="form-control" rows="2" ${required}></textarea>
                    </div>`;
                } else if(item.tipe_input === 'file'){
                    html += `
                    <div class="mb-3">
                        <label class="form-label">${label}${item.is_required ? ' *' : ''}</label>
                        <input type="file" name="${name}" class="form-control" ${required}>
                    </div>`;
                } else {
                    html += `
                    <div class="mb-3">
                        <label class="form-label">${label}${item.is_required ? ' *' : ''}</label>
                        <input type="${item.tipe_input}" name="${name}" class="form-control" ${required}>
                    </div>`;
                }
            });
            container.innerHTML = html;
        }catch(e){
            container.innerHTML = '<div class="alert alert-danger">Gagal memuat persyaratan. Pastikan Anda sudah login & route tersedia.</div>';
        }
    }

    // load ulang saat pilih jenis
    jenisSelect.addEventListener('change', function(){
        const id = this.value;
        if(id) loadPersyaratan(id);
        else container.innerHTML = '<div class="alert alert-info">Persyaratan akan muncul setelah memilih jenis surat.</div>';
    });

    // muat otomatis jika ada old('jenis_id')
    if(jenisSelect.value) loadPersyaratan(jenisSelect.value);
});
</script>
@endsection
