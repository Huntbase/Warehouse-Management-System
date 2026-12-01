@extends('layout.master-login')

@section('konten')
<div class="card auth-card">
    <div class="auth-brand">
        <img src="{{ asset('images/warehouse.png') }}" alt="" aria-hidden="true">
        <h1>Warehouse Management</h1>
        <p>Masuk untuk mengelola stok gudang</p>
    </div>

    @if($errors->any())
    <div class="alert alert-danger" role="alert">
        <i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>{{ $errors->first() }}
    </div>
    @endif

    <form action="{{ url('/login') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="user_name" class="form-label">Username</label>
            <input type="text" class="form-control" id="user_name" name="user_name" value="{{ old('user_name') }}"
                autocomplete="username" autofocus required>
        </div>
        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Masuk</button>
    </form>
</div>
@endsection
