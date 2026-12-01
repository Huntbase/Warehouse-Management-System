@extends('layout.master')

@section('title', 'Audit Log')

@php
use App\Models\User;
@endphp

@section('konten')
<div class="page-header">
  <div>
    <h1>Audit Log</h1>
    <p>Riwayat perubahan data produk dan user.</p>
  </div>
</div>

@if ($errors->any())
<div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>{{ $errors->first() }}</div>
@endif

<form method="GET" class="card card-body mb-3">
  <div class="row g-3 align-items-end">
    <div class="col-md-4">
      <label for="f-user" class="form-label">User</label>
      <input type="search" id="f-user" name="user" value="{{ request('user') }}" class="form-control" placeholder="Nama user">
    </div>
    <div class="col-6 col-md-3">
      <label for="f-start" class="form-label">Dari tanggal</label>
      <input type="date" id="f-start" name="start_date" value="{{ request('start_date') }}" class="form-control">
    </div>
    <div class="col-6 col-md-3">
      <label for="f-end" class="form-label">Sampai tanggal</label>
      <input type="date" id="f-end" name="end_date" value="{{ request('end_date') }}" class="form-control">
    </div>
    <div class="col-md-2 d-flex gap-2">
      <button type="submit" class="btn btn-primary flex-fill">Filter</button>
      @if (request()->anyFilled(['user', 'start_date', 'end_date']))
      <a href="{{ route('auditLog.index') }}" class="btn btn-light" aria-label="Reset filter" title="Reset filter"><i class="bi bi-x-lg m-0" aria-hidden="true"></i></a>
      @endif
    </div>
  </div>
</form>

@php $roleMap = User::roleMap(); @endphp

<div class="card">
  @forelse($logs as $log)
  @php
  [$actionClass, $actionText] = match($log->action) {
    'created' => ['status-ok', 'Dibuat'],
    'updated' => ['status-info', 'Diubah'],
    'deleted' => ['status-danger', 'Dihapus'],
    default => ['status-neutral', ucfirst($log->action)],
  };
  $desc = json_decode($log->description, true);

  // Pakai nama yang tersimpan di log agar tetap terbaca setelah user dihapus
  $actorName = $log->user_name ?? 'Guest';

  // Log lama (sebelum kolom entity_type) dianggap User bila menyimpan user_name
  $entity = $log->entity_type ?? (isset($desc['after']['user_name']) ? 'User' : null);
  $targetName = $desc['after']['user_name'] ?? 'N/A';

  $fmt = function ($key, $value) use ($roleMap) {
    if ($value === null || $value === '') return '—';
    if ($key === 'role_id') return $roleMap[$value] ?? $value;
    if (in_array($key, ['created_at', 'updated_at'])) {
      return \Carbon\Carbon::parse($value)->setTimezone(config('app.timezone'))->format('d-m-Y H:i:s');
    }
    return $value;
  };
  @endphp

  <div class="log-item">
    <span class="avatar" aria-hidden="true">{{ mb_substr($actorName, 0, 1) }}</span>
    <div class="log-body">
      <div class="d-flex flex-wrap align-items-center gap-2">
        <strong>{{ $actorName }}</strong>
        <span class="status {{ $actionClass }}">{{ $actionText }}</span>
        <span class="text-body-secondary">{{ $entity ?? 'Target' }}: <span class="text-body fw-medium">{{ $log->entity_label ?? '—' }}</span> <span class="tabular">{{ $log->entity_id ? "(#{$log->entity_id})" : '' }}</span></span>
      </div>
      <div class="log-meta mt-1">
        <time datetime="{{ $log->created_at->toIso8601String() }}" title="{{ $log->created_at->format('d M Y, H:i') }}">{{ $log->created_at->locale('id')->diffForHumans() }}</time>
        ·
        <button class="btn btn-link btn-sm p-0 align-baseline text-body-secondary" type="button" data-bs-toggle="collapse"
          data-bs-target="#desc-{{ $log->audit_log_user_id }}" aria-expanded="false" aria-controls="desc-{{ $log->audit_log_user_id }}">
          Lihat detail
        </button>
      </div>

      <div class="collapse" id="desc-{{ $log->audit_log_user_id }}">
        <ul class="log-changes">
          @if($entity)
          <li><strong>Jenis:</strong> {{ $entity }}</li>
          @endif
          @if(is_array($desc) && isset($desc['before']) && isset($desc['after']))
          @if($entity === 'User')
          <li><strong>User yang diubah:</strong> {{ $targetName }}</li>
          @endif

          @foreach($desc['after'] as $key => $new)
          {{-- user_name di 'after' hanya penanda target, kecuali memang ikut berubah --}}
          @continue($key === 'user_name' && !array_key_exists('user_name', $desc['before']))
          <li>
            <strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong>
            @if($key === 'password')
            [changed]
            @else
            {{ $fmt($key, $desc['before'][$key] ?? null) }} → {{ $fmt($key, $new) }}
            @endif
          </li>
          @endforeach
          @else
          @foreach((array) $desc as $key => $value)
          @if($key === 'password')
          <li><strong>Password:</strong> [HIDDEN]</li>
          @else
          <li>
            <strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong>
            {{ in_array($key, ['created_at','updated_at'])
                    ? \Carbon\Carbon::parse($value)->format('d-m-Y H:i:s')
                    : $value }}
          </li>
          @endif
          @endforeach
          @endif
        </ul>
      </div>
    </div>
  </div>
  @empty
  <div class="empty-state"><i class="bi bi-clock-history" aria-hidden="true"></i>Belum ada aktivitas yang cocok.</div>
  @endforelse
</div>

@if ($logs->hasPages())
<div class="mt-3">
  {{ $logs->withQueryString()->links() }}
</div>
@endif
@endsection
