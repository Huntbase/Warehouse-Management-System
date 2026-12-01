{{-- Ambang sama dengan DashboardController, lihat Produk::STOK_MENIPIS --}}
@if ($unit > \App\Models\Produk::STOK_MENIPIS)
<span class="status status-ok">Aman</span>
@elseif ($unit > 0)
<span class="status status-warn">Hampir habis</span>
@else
<span class="status status-danger">Kosong</span>
@endif
