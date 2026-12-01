{{-- Ambang sama dengan DashboardController: >10 aman, 1–10 hampir habis, 0 kosong --}}
@if ($unit > 10)
<span class="status status-ok">Aman</span>
@elseif ($unit > 0)
<span class="status status-warn">Hampir habis</span>
@else
<span class="status status-danger">Kosong</span>
@endif
