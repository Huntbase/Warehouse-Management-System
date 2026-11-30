@extends('layout.master')

@php
use App\Models\User;
@endphp

@section('konten')
<div class="container py-3">
  <h3 class="mb-4">Audit Log (Feed Modern dengan Avatar)</h3>

  <!-- Filter -->
  <form method="GET" class="row g-3 mb-3">
    <div class="col-md-4">
      <input type="text" name="user" value="{{ request('user') }}" class="form-control" placeholder="Cari berdasarkan user">
    </div>
    <div class="col-md-3">
      <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
    </div>
    <div class="col-md-3">
      <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
    </div>
    <div class="col-md-2">
      <button type="submit" class="btn btn-primary w-100">Filter</button>
    </div>
  </form>

  @php $roleMap = User::roleMap(); @endphp
  <!-- Audit Log Feed -->
  @foreach($logs as $log)
  @php
  $actionClass = match($log->action) {
  'created' => 'badge bg-success',
  'updated' => 'badge bg-primary',
  'deleted' => 'badge bg-danger',
  default => 'badge bg-secondary'
  };
  $actionIcon = match($log->action) {
  'created' => 'bi-plus-circle',
  'updated' => 'bi-pencil-square',
  'deleted' => 'bi-trash',
  default => 'bi-info-circle'
  };
  $desc = json_decode($log->description, true);

  // Nama & avatar yang melakukan aksi (Admin yang login)
  // Pakai nama yang tersimpan di log agar tetap terbaca setelah user dihapus
  $actorName = $log->user_name ?? 'Guest';
  $actorAvatar = 'https://ui-avatars.com/api/?name='.urlencode($actorName);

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

  <div class="card mb-2 shadow-sm">
    <div class="card-body d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center gap-2">
        <img src="{{ $actorAvatar }}" alt="avatar" class="rounded-circle" width="40" height="40">
        <div>
          <strong>{{ $actorName }}</strong>
          <span class="{{ $actionClass }}">
            <i class="bi {{ $actionIcon }}"></i> {{ ucfirst($log->action) }}
          </span>
          <div class="small text-muted">{{ $entity ?? 'Target' }}: {{ $log->entity_label ?? '—' }} {{ $log->entity_id ? "(#{$log->entity_id})" : '' }}</div>
        </div>
      </div>
      <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
      <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#desc-{{ $log->audit_log_user_id }}">
        Detail
      </button>
    </div>

    <div class="collapse mb-3" id="desc-{{ $log->audit_log_user_id }}">
      <ul class="mb-2 mt-2 ms-4">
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

  @endforeach

  <!-- Pagination -->
  <div class="mt-3">
    {{ $logs->withQueryString()->links() }}
  </div>
</div>
@endsection