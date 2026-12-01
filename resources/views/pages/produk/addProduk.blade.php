@extends('layout.master')

@section('title', 'Tambah Produk')

@section('konten')
<div class="page-header">
    <div>
        <h1>Tambah Produk</h1>
        <p>Catat barang baru ke daftar gudang.</p>
    </div>
</div>

<div class="card" style="max-width: 760px">
    <form action="{{ route('produk.store') }}" method="POST" class="card-body p-4">
        @csrf
        @include('pages.produk._form', ['produk' => null])
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Simpan Produk</button>
            <a href="{{ route('produk.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>
@endsection
