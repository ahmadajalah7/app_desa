@extends('layout.app')

@section('title', 'Dashboard Penduduk')

@section('content')
<div class="container mt-4">
    <h2>Dashboard Penduduk</h2>
    <div class="card shadow-sm mt-3">
        <div class="card-body">
            <p>Selamat datang, {{ Auth::user()->name ?? 'Penduduk' }}!</p>
            <p>Ini adalah halaman utama penduduk.</p>
        </div>
    </div>
</div>
@endsection
