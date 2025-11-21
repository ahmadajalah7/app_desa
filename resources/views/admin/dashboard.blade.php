@extends('layout.app')

@section('title', 'Dashboard Admin | App Desa')

@section('content')
<div class="container-fluid">
    <div class="page-title mb-4">
        <h3>Dashboard Admin</h3>
        <p class="text-muted">Selamat datang kembali, Admin 👋</p>
    </div>

    {{-- Kartu Ringkasan --}}
    <div class="row">
        <div class="col-md-4">
            <div class="card bg-primary text-white shadow rounded-3 mb-4">
                <div class="card-body text-center">
                    <h5>Total Penduduk</h5>
                    <h2>{{ $totalPenduduk }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white shadow rounded-3 mb-4">
                <div class="card-body text-center">
                    <h5>Total Surat</h5>
                    <h2>{{ $totalSurat }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white shadow rounded-3 mb-4">
                <div class="card-body text-center">
                    <h5>Jam Sekarang</h5>
                    <h2 id="clock">00:00:00</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- Ringkasan + Kalender + Statistik --}}
    <div class="row">
        {{-- Ringkasan Penduduk + Kalender --}}
        <div class="col-md-6">
            <div class="card shadow rounded-3 mb-4">
                <div class="card-header bg-primary text-white">
                    <strong>Ringkasan Penduduk Terbaru</strong>
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>NIK</th>
                                <th>Alamat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ringkasanPenduduk as $index => $p)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $p->nama }}</td>
                                    <td>{{ $p->nik }}</td>
                                    <td>{{ $p->alamat }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada data penduduk</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- Kalender --}}
            <div class="card shadow rounded-3 mb-4">
                <div class="card-header bg-info text-white">
                    <strong>Kalender</strong>
                </div>
                <div class="card-body">
                    <div id="calendar"></div>
                </div>
            </div>
        </div>

        {{-- Ringkasan Surat + Statistik --}}
        <div class="col-md-6">
            <div class="card shadow rounded-3 mb-4">
                <div class="card-header bg-success text-white">
                    <strong>Ringkasan Surat Terbaru</strong>
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No Surat</th>
                                <th>Jenis Surat</th>
                                <th>Nama Pemohon</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ringkasanSurat as $surat)
                                <tr>
                                    <td>{{ $surat->nomor_surat }}</td>
                                    <td>{{ $surat->jenisSurat->nama_jenis ?? '-' }}</td>
                                    <td>{{ $surat->user->name ?? '-' }}</td>
                                    <td>{{ $surat->created_at->format('d-m-Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada data surat</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- Statistik Grafik --}}
            <div class="card shadow rounded-3 mb-4">
                <div class="card-header bg-warning text-white">
                    <strong>Statistik Surat per Bulan</strong>
                </div>
                <div class="card-body">
                    <canvas id="chartSurat" height="150"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Script Jam --}}
<script>
    function updateClock() {
        const now = new Date();
        document.getElementById('clock').textContent =
            now.toLocaleTimeString('id-ID', { hour12: false });
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

{{-- Script Kalender --}}
{{-- Script Kalender --}}
<script>
    function renderCalendar() {
        const calendar = document.getElementById("calendar");
        const today = new Date();
        let month = today.getMonth();
        let year = today.getFullYear();

        function draw(month, year) {
            const monthNames = ["Januari","Februari","Maret","April","Mei","Juni",
                                "Juli","Agustus","September","Oktober","November","Desember"];
            const firstDay = new Date(year, month).getDay();
            const daysInMonth = 32 - new Date(year, month, 32).getDate();

            let html = `
                <div class="d-flex justify-content-between align-items-center mb-2" style="font-size:13px;">
                    <button class="btn btn-sm btn-outline-primary py-0 px-2" id="prev">&lt;</button>
                    <span class="fw-bold">${monthNames[month]} ${year}</span>
                    <button class="btn btn-sm btn-outline-primary py-0 px-2" id="next">&gt;</button>
                </div>
                <table class="table table-bordered text-center mb-0"
                       style="font-size:11px; max-width:240px; margin:0 auto;">
                    <thead class="table-light">
                        <tr>
                            <th style="padding:3px;">Min</th><th style="padding:3px;">Sen</th>
                            <th style="padding:3px;">Sel</th><th style="padding:3px;">Rab</th>
                            <th style="padding:3px;">Kam</th><th style="padding:3px;">Jum</th>
                            <th style="padding:3px;">Sab</th>
                        </tr>
                    </thead>
                    <tbody><tr>`;

            let day = 1;
            for (let i = 0; i < 6; i++) {
                for (let j = 0; j < 7; j++) {
                    if (i === 0 && j < firstDay) {
                        html += `<td style="padding:3px;"></td>`;
                    } else if (day > daysInMonth) {
                        html += `<td style="padding:3px;"></td>`;
                    } else {
                        let isToday = (day === today.getDate() && month === today.getMonth() && year === today.getFullYear());
                        html += `<td style="padding:4px; font-size:14px;
            ${isToday ? 'background:#0d6efd;color:#fff;font-weight:bold;border-radius:4px;' : ''}">
            ${day}
         </td>`;
                        day++;
                    }
                }
                html += `</tr><tr>`;
            }
            html += `</tr></tbody></table>`;
            calendar.innerHTML = html;

            document.getElementById("prev").onclick = () => { month--; if (month<0){month=11;year--;} draw(month,year); }
            document.getElementById("next").onclick = () => { month++; if (month>11){month=0;year++;} draw(month,year); }
        }
        draw(month, year);
    }
    renderCalendar();
</script>

{{-- Script Chart Statistik --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartSurat');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($bulanSurat), // array bulan dari controller
            datasets: [{
                label: 'Jumlah Surat',
                data: @json($jumlahSurat), // array jumlah per bulan
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
@endsection
