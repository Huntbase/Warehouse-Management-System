@extends('layout.master')

@section('title', $user->user_name)

@section('konten')
<div class="page-header">
    <div>
        <a href="{{ route('Data_users.index') }}" class="small text-body-secondary text-decoration-none"><i class="bi bi-arrow-left" aria-hidden="true"></i> User &amp; Role</a>
        <h1 class="mt-1 d-flex align-items-center gap-2">
            <span class="avatar" aria-hidden="true">{{ mb_substr($user->user_name, 0, 1) }}</span>{{ $user->user_name }}
        </h1>
    </div>
</div>

<div class="card" style="max-width: 760px">
    <div class="card-body p-4">
        <dl class="detail-list">
            <dt>Role</dt>
            <dd>{{ $user->role?->role_name ?? 'Belum ada role' }}</dd>

            <dt>Dibuat</dt>
            <dd>{{ $user->created_at->format('d M Y, H:i') }}</dd>

            <dt>Terakhir diubah</dt>
            <dd>{{ $user->updated_at ? $user->updated_at->format('d M Y, H:i') : '-' }}</dd>
        </dl>
    </div>
</div>
@endsection
