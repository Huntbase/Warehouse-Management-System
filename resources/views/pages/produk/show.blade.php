@extends('layout.master')

@section('title', 'Produk')

@section('konten')
@php $canManage = in_array(auth()->user()->role_id, [1, 2]); @endphp

<div class="page-header">
  <div>
    <h1>Produk</h1>
    <p>{{ $data_produk->total() }} barang{{ request('keyword') ? ' cocok dengan "'.request('keyword').'"' : ' di gudang' }}</p>
  </div>
  @if ($canManage)
  <a href="{{ route('produk.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i>Tambah Produk</a>
  @endif
</div>

@if (session('pesan'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
  <i class="bi bi-check-circle me-1" aria-hidden="true"></i>{{ session('pesan') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
</div>
@endif

<div class="card">
  <div class="card-toolbar">
    <h2>Daftar Produk</h2>
    <form class="search-form" role="search">
      <input type="search" class="form-control" value="{{ request('keyword') }}" placeholder="Cari nama barang" name="keyword" aria-label="Cari produk">
      <button class="btn btn-light" type="submit" aria-label="Cari"><i class="bi bi-search m-0" aria-hidden="true"></i></button>
      @if (request('keyword') != '')
      <a href="{{ route('produk.index') }}" class="btn btn-light">Reset</a>
      @endif
    </form>
  </div>

  <div class="table-responsive">
    <table class="table table-hover">
      <thead>
        <tr>
          <th scope="col" class="num d-none d-md-table-cell" style="width:56px">No</th>
          <th scope="col">Nama Barang</th>
          <th scope="col" class="d-none d-md-table-cell">Kategori</th>
          <th scope="col" class="num">Unit</th>
          <th scope="col">Status</th>
          <th scope="col" class="d-none d-xl-table-cell">Dibuat</th>
          <th scope="col" class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($data_produk as $item)
        <tr>
          <td class="num text-body-secondary d-none d-md-table-cell">{{ $data_produk->firstItem() + $loop->index }}</td>
          <td>
            <a href="{{ route('produk.show', $item->barang_id) }}" class="row-link">{{ $item->nama_barang }}</a>
            <div class="small text-body-secondary d-md-none">{{ $item->category }}</div>
          </td>
          <td class="d-none d-md-table-cell">{{ $item->category }}</td>
          <td class="num">{{ number_format($item->unit, 0, ',', '.') }}</td>
          <td>@include('partials.stock-status', ['unit' => $item->unit])</td>
          <td class="text-body-secondary text-nowrap d-none d-xl-table-cell">{{ $item->created_at->format('d M Y') }}</td>
          <td class="text-end text-nowrap">
            @if ($canManage)
            <a href="{{ route('produk.edit', $item->barang_id) }}" class="btn btn-light btn-icon" aria-label="Edit {{ $item->nama_barang }}" title="Edit"><i class="bi bi-pencil" aria-hidden="true"></i></a>
            <button type="button" class="btn btn-outline-danger btn-icon" data-bs-toggle="modal" data-bs-target="#hapus{{ $item->barang_id }}" aria-label="Hapus {{ $item->nama_barang }}" title="Hapus"><i class="bi bi-trash" aria-hidden="true"></i></button>
            @else
            <a href="{{ route('produk.show', $item->barang_id) }}" class="btn btn-light btn-sm">Detail</a>
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" class="empty-state">
            <i class="bi bi-inbox" aria-hidden="true"></i>
            {{ request('keyword') ? 'Tidak ada barang yang cocok dengan pencarian.' : 'Belum ada barang.' }}
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@if ($data_produk->hasPages())
<div class="mt-3">{{ $data_produk->links() }}</div>
@endif

@if ($canManage)
@foreach ($data_produk as $item)
<div class="modal fade" id="hapus{{ $item->barang_id }}" tabindex="-1" aria-labelledby="hapusLabel{{ $item->barang_id }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form action="{{ route('produk.destroy', $item->barang_id) }}" method="POST" class="modal-content">
      @csrf
      @method('DELETE')
      <div class="modal-header">
        <h2 class="modal-title" id="hapusLabel{{ $item->barang_id }}">Hapus produk?</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <strong>{{ $item->nama_barang }}</strong> akan dihapus permanen dari daftar.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger">Hapus</button>
      </div>
    </form>
  </div>
</div>
@endforeach
@endif
@endsection
