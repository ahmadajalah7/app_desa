@extends('layout.auth')

@section('title', 'Login Admin')

@section('content')
<div class="card shadow">
    <div class="card-header bg-primary text-white text-center fw-bold">Login Admin</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="admin@desa.com" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>
@endsection
