<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisSurat;
use App\Models\Surat;
use App\Models\Status;
use App\Models\Persyaratan;
use App\Models\PersyaratanSurat;
use Illuminate\Support\Facades\Auth;
 use Barryvdh\DomPDF\Facade\Pdf;

class PendudukController extends Controller
{
    /**
     * Dashboard penduduk
     */
    public function dashboard()
    {
        return view('penduduk.dashboard');
    }

    /**
     * Form request surat
     */
    public function requestSuratForm()
    {
        $jenisSurat = JenisSurat::all();
        return view('penduduk.surat.request', compact('jenisSurat'));
    }

    /**
     * Simpan Request Surat + Persyaratan
     */
    public function storeRequestSurat(Request $request)
{
    $request->validate([
        'jenis_id'    => 'required|exists:jenis_surats,id',
        'keterangan'  => 'nullable|string|max:255',
        'persyaratan' => 'array'
    ]);

    // Validasi wajib sesuai master
    $masters = Persyaratan::where('jenis_id', $request->jenis_id)->get();
    foreach ($masters as $m) {
        $key = "persyaratan.{$m->id}";
        if ($m->is_required) {
            if ($m->tipe_input === 'file') {
                $request->validate([$key => 'required|file|max:5120']); // max 5MB
            } else {
                $request->validate([$key => 'required']);
            }
        }
    }

    // status default: Menunggu
    $status = Status::where('nama_status', 'Menunggu')->first();

    $surat = Surat::create([
        'nomor_surat' => 'SURAT-' . time(),
        'user_id'     => Auth::id(),
        'jenis_id'    => $request->jenis_id,
        'status_id'   => $status->id,
        'keterangan'  => $request->keterangan,
    ]);

    // Simpan nilai persyaratan
    if ($request->has('persyaratan')) {
        foreach ($request->persyaratan as $persyaratanId => $value) {
            $master = $masters->firstWhere('id', (int)$persyaratanId);
            if (!$master) continue;

            $storedValue = null;

            if ($master->tipe_input === 'file') {
                $file = $request->file("persyaratan.$persyaratanId");
                if ($file) {
                    // simpan ke storage/app/public/persyaratan
                    $path = $file->store('persyaratan', 'public');
                    $storedValue = $path; // simpan path file
                }
            } else {
                $storedValue = is_array($value) ? json_encode($value) : $value;
            }

            PersyaratanSurat::create([
                'surat_id' => $surat->id,
                'field'    => $master->nama_field, // tampil enak dibaca
                'value'    => $storedValue ?? '',
            ]);
        }
    }

    return redirect()->route('riwayat_surat')
        ->with('success', 'Request surat berhasil dikirim.');
}

    /**
     * Ambil persyaratan berdasarkan jenis surat
     */
    public function getPersyaratan($jenisId)
    {
        // Ambil master persyaratan untuk jenis surat tsb
        $items = Persyaratan::where('jenis_id', $jenisId)
            ->select('id','nama_field','tipe_input','is_required')
            ->orderBy('id')
            ->get();

        return response()->json($items);
    }

    /**
     * Riwayat surat penduduk
     */
    public function riwayatSurat()
    {
        $surats = Surat::where('user_id', Auth::id())
            ->with(['jenisSurat', 'status', 'persyaratan'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('penduduk.surat.index', compact('surats'));
    }

    public function showSurat($id)
    {
        // Gunakan model Surat, sesuai dengan riwayatSurat
        $requestSurat = Surat::with(['jenisSurat', 'status', 'persyaratan'])
                            ->where('user_id', Auth::id())
                            ->findOrFail($id);

        return view('penduduk.surat.show', compact('requestSurat'));
    }



    public function downloadPdf($id)
    {
        $surat = Surat::with(['jenisSurat', 'status', 'persyaratan'])
                    ->where('user_id', Auth::id())
                    ->findOrFail($id);

        $pdf = Pdf::loadView('penduduk.surat.pdf', compact('surat'));
        $filename = 'Surat_'.$surat->jenisSurat->nama_jenis.'_'.$surat->id.'.pdf';

        return $pdf->download($filename);
    }


    /**
     * Profil penduduk
     */
    public function profilIndex()
    {
        $user = Auth::user();
        return view('penduduk.profil.index', compact('user'));
    }
}
