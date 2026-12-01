@extends('layout.master')

@section('title', 'Dashboard')

@section('konten')
<div class="page-header">
    <div>
        <h1>Dashboard</h1>
        <p>Selamat datang, <strong>{{ auth()->user()?->user_name ?? 'Guest' }}</strong> · {{ auth()->user()?->role?->role_name ?? '-' }}</p>
    </div>
    <a href="{{ route('produk.index') }}" class="btn btn-light"><i class="bi bi-box-seam" aria-hidden="true"></i>Lihat produk</a>
</div>

@if (session('error'))
<div class="alert alert-danger" role="alert">{{ session('error') }}</div>
@endif

@php
$batas = \App\Models\Produk::STOK_MENIPIS;
$stats = [
    ['label' => 'Total Barang', 'value' => $totalBarang ?? 0, 'hint' => 'Semua jenis barang', 'icon' => 'bi-box-seam', 'class' => 'status-neutral'],
    ['label' => 'Stok Aman', 'value' => $stokBanyak ?? 0, 'hint' => "Lebih dari {$batas} unit", 'icon' => 'bi-check2-circle', 'class' => 'status-ok'],
    ['label' => 'Hampir Habis', 'value' => $stokHampirHabis ?? 0, 'hint' => "1–{$batas} unit tersisa", 'icon' => 'bi-exclamation-triangle', 'class' => 'status-warn'],
    ['label' => 'Stok Kosong', 'value' => $stokKosong ?? 0, 'hint' => '0 unit, perlu diisi ulang', 'icon' => 'bi-x-circle', 'class' => 'status-danger'],
];
@endphp

<div class="row g-3">
    @foreach ($stats as $s)
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card">
            <div class="stat-label">
                <span class="stat-icon {{ $s['class'] }}" aria-hidden="true"><i class="bi {{ $s['icon'] }}"></i></span>
                {{ $s['label'] }}
            </div>
            <div class="stat-value">{{ $s['value'] }}</div>
            <div class="stat-hint">{{ $s['hint'] }}</div>
        </div>
    </div>
    @endforeach
</div>
@endsection
