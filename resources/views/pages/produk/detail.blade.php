@extends('layout.master')

@section('title', $produk->nama_barang)

@section('konten')
<div class="page-header">
    <div>
        <a href="{{ route('produk.index') }}" class="small text-body-secondary text-decoration-none"><i class="bi bi-arrow-left" aria-hidden="true"></i> Produk</a>
        <h1 class="mt-1">{{ $produk->nama_barang }}</h1>
    </div>
    @if (in_array(auth()->user()->role_id, [1, 2]))
    <a href="{{ route('produk.edit', $produk->barang_id) }}" class="btn btn-light"><i class="bi bi-pencil" aria-hidden="true"></i>Edit</a>
    @endif
</div>

<div class="card" style="max-width: 760px">
    <div class="card-body p-4">
        <dl class="detail-list">
            <dt>Kategori</dt>
            <dd>{{ $produk->category }}</dd>

            <dt>Jumlah Unit</dt>
            <dd class="tabular fs-5 fw-semibold">{{ number_format($produk->unit, 0, ',', '.') }}</dd>

            <dt>Status Stok</dt>
            <dd>@include('partials.stock-status', ['unit' => $produk->unit])</dd>

            <dt>Dibuat</dt>
            <dd>{{ $produk->created_at->format('d M Y, H:i') }}</dd>

            <dt>Terakhir diubah</dt>
            <dd>{{ $produk->updated_at ? $produk->updated_at->format('d M Y, H:i') : '-' }}</dd>
        </dl>
    </div>
</div>
@endsection
