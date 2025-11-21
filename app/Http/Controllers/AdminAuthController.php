<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Penduduk;

class AdminAuthController extends Controller
{
    /**
     * Halaman Login
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Proses Login (Admin & Penduduk)
     */
public function login(Request $request)
{
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // Cek status untuk penduduk, admin langsung login
        if (Auth::user()->role !== 'admin' && Auth::user()->status !== 'active') {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Akun Anda belum diverifikasi oleh admin.',
            ])->onlyInput('email');
        }

        // Redirect sesuai role
        if (Auth::user()->role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        } else {
            return redirect()->intended('/penduduk/dashboard');
        }
    }

    return back()->withErrors([
        'email' => 'Email atau password salah',
    ])->onlyInput('email');
}


    /**
     * Halaman Register Penduduk
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Proses Simpan Register Penduduk
     */
    public function register(Request $request)
    {
        $request->validate([
            'nik'            => 'required|string|unique:penduduks,nik|max:20',
            'nama'           => 'required|string|max:100',
            'alamat'         => 'required|string|max:255',
            'tanggal_lahir'  => 'required|date',
            'jenis_kelamin'  => 'required|in:Laki-laki,Perempuan',
            'agama'          => 'required|string|max:50',
            'pekerjaan'      => 'required|string|max:100',
            'email'          => 'required|email|unique:users,email',
            'password'       => 'required|min:6|confirmed',
        ]);

        // Buat user login
        $user = User::create([
            'name'     => $request->nama,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'penduduk',
            'status'   => 'pending', // default belum diverifikasi admin
        ]);

        // Simpan data penduduk
        Penduduk::create([
            'nik'           => $request->nik,
            'nama'          => $request->nama,
            'alamat'        => $request->alamat,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama'         => $request->agama,
            'pekerjaan'     => $request->pekerjaan,
            'user_id'       => $user->id,
            'status'        => 'pending',
        ]);

        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil, silakan tunggu verifikasi admin.');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
