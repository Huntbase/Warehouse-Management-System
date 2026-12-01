{{-- Dipakai halaman tambah & edit produk. $produk null saat tambah. --}}
@php $categories = ['Makanan', 'Minuman', 'Elektronik', 'Alat Rumah Tangga']; @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label for="nama_barang" class="form-label">Nama Barang</label>
        <input type="text" id="nama_barang" name="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror"
            value="{{ old('nama_barang', $produk?->nama_barang) }}" required>
        @error('nama_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="category" class="form-label">Kategori</label>
        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
            <option value="">Pilih kategori</option>
            @foreach ($categories as $c)
            <option value="{{ $c }}" @selected(old('category', $produk?->category) == $c)>{{ $c }}</option>
            @endforeach
        </select>
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="unit" class="form-label">Jumlah Unit</label>
        <input type="number" id="unit" name="unit" min="0" step="1" inputmode="numeric"
            class="form-control @error('unit') is-invalid @enderror" value="{{ old('unit', $produk?->unit) }}"
            aria-describedby="unitHelp" required>
        @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div id="unitHelp" class="form-text">Bilangan bulat, minimal 0. Stok 1–{{ \App\Models\Produk::STOK_MENIPIS }} ditandai "Hampir habis".</div>
    </div>
</div>
