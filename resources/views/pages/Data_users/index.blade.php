@extends('layout.master')

@section('title', 'User & Role')

@section('konten')
<div class="page-header">
    <div>
        <h1>User &amp; Role</h1>
        <p>{{ $users->count() }} akun terdaftar</p>
    </div>
    <a href="{{ route('Data_users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i>Tambah User</a>
</div>

@if (session('error'))
<div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>{{ session('error') }}</div>
@endif

@if (session('pesan'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-1" aria-hidden="true"></i>{{ session('pesan') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
</div>
@endif

<div class="card">
    <div class="card-toolbar">
        <h2>Daftar User</h2>
        <form class="search-form" role="search">
            <input type="search" class="form-control" value="{{ request('keyword') }}" placeholder="Cari username" name="keyword" aria-label="Cari user">
            <button class="btn btn-light" type="submit" aria-label="Cari"><i class="bi bi-search m-0" aria-hidden="true"></i></button>
            @if (request('keyword') != '')
            <a href="{{ route('Data_users.index') }}" class="btn btn-light">Reset</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover" id="m_user">
            <thead>
                <tr>
                    <th scope="col">User</th>
                    <th scope="col">Role</th>
                    <th scope="col">Dibuat</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                @php $isMe = $user->user_id === auth()->id(); @endphp
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar" aria-hidden="true">{{ mb_substr($user->user_name, 0, 1) }}</span>
                            <a href="{{ route('Data_users.show', $user->user_id) }}" class="row-link">{{ $user->user_name }}</a>
                            @if ($isMe)<span class="status status-neutral">Anda</span>@endif
                        </div>
                    </td>
                    <td>{{ $user->role?->role_name ?? 'Belum ada role' }}</td>
                    <td class="text-body-secondary text-nowrap">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="text-end text-nowrap">
                        @unless ($isMe)
                        <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#gantiRole{{ $user->user_id }}">Ganti Role</button>
                        <button type="button" class="btn btn-outline-danger btn-icon" data-bs-toggle="modal" data-bs-target="#hapus{{ $user->user_id }}" aria-label="Hapus {{ $user->user_name }}" title="Hapus"><i class="bi bi-trash" aria-hidden="true"></i></button>
                        @endunless
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="empty-state"><i class="bi bi-person-x" aria-hidden="true"></i>User tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@foreach ($users as $user)
@continue($user->user_id === auth()->id())
<div class="modal fade" id="hapus{{ $user->user_id }}" tabindex="-1" aria-labelledby="hapusLabel{{ $user->user_id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('Data_users.destroy', $user->user_id) }}" method="POST" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h2 class="modal-title" id="hapusLabel{{ $user->user_id }}">Hapus user?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                Akun <strong>{{ $user->user_name }}</strong> akan dihapus dan tidak bisa login lagi.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Hapus</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="gantiRole{{ $user->user_id }}" tabindex="-1" aria-labelledby="roleLabel{{ $user->user_id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('Data_users.updateRole', $user->user_id) }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="user_id" value="{{ $user->user_id }}">
            <div class="modal-header">
                <h2 class="modal-title" id="roleLabel{{ $user->user_id }}">Ganti role · {{ $user->user_name }}</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <label for="role{{ $user->user_id }}" class="form-label">Role baru</label>
                <select name="role_id" id="role{{ $user->user_id }}" class="form-select" required>
                    @foreach ($roles as $role)
                    <option value="{{ $role->id }}" @selected($user->role_id == $role->id)>{{ $role->role_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection
