@extends('layout.master')

@section('title', 'Edit Produk')

@section('konten')
<div class="page-header">
    <div>
        <h1>Edit Produk</h1>
        <p>{{ $data->nama_barang }}</p>
    </div>
</div>

<div class="card" style="max-width: 760px">
    <form action="{{ route('produk.update', $data->barang_id) }}" method="POST" class="card-body p-4">
        @method('PUT')
        @csrf
        @include('pages.produk._form', ['produk' => $data])
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('produk.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>
@endsection
