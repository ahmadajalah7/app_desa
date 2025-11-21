<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penduduk;
use App\Models\Surat;
use App\Models\JenisSurat;
use App\Models\Status;
use Illuminate\Support\Facades\DB;


class AdminController extends Controller
{
    public function dashboard()
    {
        // Hitung total
        $totalPenduduk = Penduduk::count();
        $totalSurat    = Surat::count();

        // Ringkasan 3 data terakhir
        $ringkasanPenduduk = Penduduk::latest()->take(3)->get();
        $ringkasanSurat    = Surat::latest()->take(3)->get();

        // ---- Statistik Surat per bulan (tahun berjalan) ----
        $namaBulan = [
            'Januari','Februari','Maret','April','Mei','Juni',
            'Juli','Agustus','September','Oktober','November','Desember'
        ];

        // Ambil jumlah surat per bulan (1-12) di tahun ini
        $mapJumlah = Surat::selectRaw('MONTH(created_at) AS bulan, COUNT(*) AS total')
            ->whereYear('created_at', now()->year)
            ->groupBy('bulan')
            ->pluck('total', 'bulan')         // [bulan => total]
            ->toArray();

        // Susun array lengkap 12 bulan (isi 0 kalau tidak ada data)
        $bulanSurat   = [];
        $jumlahSurat  = [];
        for ($m = 1; $m <= 12; $m++) {
            $bulanSurat[]  = $namaBulan[$m - 1];
            $jumlahSurat[] = $mapJumlah[$m] ?? 0;
        }

        return view('admin.dashboard', compact(
            'totalPenduduk',
            'totalSurat',
            'ringkasanPenduduk',
            'ringkasanSurat',
            'bulanSurat',
            'jumlahSurat'
        ));
    }

    // List Penduduk
    public function dataPenduduk()
    {
        $penduduks = Penduduk::with('user')->orderBy('created_at','desc')->get();
        return view('admin.penduduk.index', compact('penduduks'));
    }

    // Verifikasi penduduk
    public function verifyPenduduk($id)
    {
        $penduduk = Penduduk::findOrFail($id);
        $penduduk->update(['status' => 'active']);

        if($penduduk->user){
            $penduduk->user->update(['status' => 'active']);
        }

        return back()->with('success', 'Penduduk berhasil diverifikasi.');
    }

    // Surat - Index
    public function daftarSurat(Request $request)
    {
        $query = Surat::with(['user', 'jenisSurat', 'status']);

        // Filter jenis surat
        if ($request->jenis_id) {
            $query->where('jenis_id', $request->jenis_id);
        }

        // Filter status
        if ($request->status_id) {
            $query->where('status_id', $request->status_id);
        }

        $surats = $query->orderBy('created_at', 'desc')->get();

        $jenisSurat = JenisSurat::all();
        $statuses  = Status::all();

        return view('admin.surat.index', compact('surats', 'jenisSurat', 'statuses'));
    }

    /**
     * Update Status Surat
     */
    public function updateStatusSurat(Request $request, $id)
    {
        $request->validate([
            'status_id' => 'required|exists:statuses,id',
        ]);

        $surat = Surat::findOrFail($id);
        $surat->status_id = $request->status_id;
        $surat->save();

        return redirect()->back()->with('success', 'Status surat berhasil diupdate.');
    }

    public function showSurat($id)
    {
        $surat = Surat::with(['user', 'jenisSurat', 'status'])->findOrFail($id);
        return view('admin.surat.show', compact('surat'));
    }



    public function profil()
    {
        return view('admin.profil');
    }
}
