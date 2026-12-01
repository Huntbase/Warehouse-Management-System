@extends('layout.master')

@section('title', 'Tambah User')

@section('konten')
<div class="page-header">
    <div>
        <h1>Tambah User</h1>
        <p>Buat akun baru dan tentukan hak aksesnya.</p>
    </div>
</div>

<div class="card" style="max-width: 760px">
    <form action="{{ route('Data_users.store') }}" method="POST" class="card-body p-4">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label for="user_name" class="form-label">Username</label>
                <input type="text" id="user_name" name="user_name" class="form-control @error('user_name') is-invalid @enderror"
                    value="{{ old('user_name') }}" autocomplete="off" required>
                @error('user_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="role_id" class="form-label">Role</label>
                <select id="role_id" name="role_id" class="form-select @error('role_id') is-invalid @enderror" required>
                    <option value="">Pilih role</option>
                    @foreach ($roles as $role)
                    <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>{{ $role->role_name }}</option>
                    @endforeach
                </select>
                @error('role_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" minlength="6" autocomplete="new-password"
                    class="form-control @error('password') is-invalid @enderror" aria-describedby="passwordHelp" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div id="passwordHelp" class="form-text">Minimal 6 karakter.</div>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Simpan User</button>
            <a href="{{ route('Data_users.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>
@endsection
