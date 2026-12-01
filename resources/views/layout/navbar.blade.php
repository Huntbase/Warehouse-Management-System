@php
  $me = auth()->user();
  $roleId = $me?->role_id;
@endphp
<nav class="app-sidebar" aria-label="Menu utama">
  <a href="{{ route('dashboard') }}" class="brand" title="Warehouse">
    <img src="{{ asset('images/warehouse.png') }}" alt="" aria-hidden="true">
    <span class="brand-name">Warehouse</span>
  </a>

  <form action="{{ route('produk.index') }}" method="GET" role="search" class="sidebar-search">
    <i class="bi bi-search" aria-hidden="true"></i>
    <input type="search" name="keyword" placeholder="Cari produk..." aria-label="Cari produk"
      value="{{ request()->routeIs('produk.index') ? request('keyword') : '' }}">
    <button type="button" class="search-expand" aria-label="Cari produk" title="Cari produk">
      <i class="bi bi-search" aria-hidden="true"></i>
    </button>
  </form>

  <div class="nav-section">Menu</div>
  <ul class="app-nav">
    <li>
      <a href="{{ route('dashboard') }}" class="nav-item-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
        @if(request()->routeIs('dashboard')) aria-current="page" @endif title="Dashboard">
        <i class="bi bi-grid" aria-hidden="true"></i><span class="nav-label">Dashboard</span>
      </a>
    </li>
    <li>
      <a href="{{ route('produk.index') }}" class="nav-item-link {{ request()->routeIs('produk.*') ? 'active' : '' }}"
        @if(request()->routeIs('produk.*')) aria-current="page" @endif title="Produk">
        <i class="bi bi-box-seam" aria-hidden="true"></i><span class="nav-label">Produk</span>
      </a>
    </li>
    @if(in_array($roleId, [1, 2]))
    <li>
      <a href="{{ route('auditLog.index') }}" class="nav-item-link {{ request()->routeIs('auditLog.*') ? 'active' : '' }}"
        @if(request()->routeIs('auditLog.*')) aria-current="page" @endif title="Audit Log">
        <i class="bi bi-clock-history" aria-hidden="true"></i><span class="nav-label">Audit Log</span>
      </a>
    </li>
    @endif
    @if($roleId == 1)
    <li>
      <a href="{{ route('Data_users.index') }}" class="nav-item-link {{ request()->routeIs('Data_users.*') ? 'active' : '' }}"
        @if(request()->routeIs('Data_users.*')) aria-current="page" @endif title="User & Role">
        <i class="bi bi-people" aria-hidden="true"></i><span class="nav-label">User &amp; Role</span>
      </a>
    </li>
    @endif
  </ul>

  <div class="sidebar-bottom">
    @if($me)
    <div class="sidebar-user" title="{{ $me->user_name }}">
      <span class="avatar" aria-hidden="true">{{ mb_substr($me->user_name, 0, 1) }}</span>
      <span class="nav-label">
        <strong>{{ $me->user_name }}</strong>
        <small>{{ $me->role?->role_name ?? '-' }}</small>
      </span>
    </div>
    @endif

    <button type="button" class="nav-item-link" id="theme-toggle" title="Ganti tema">
      <i class="bi bi-moon" aria-hidden="true"></i><span class="nav-label">Mode gelap</span>
    </button>
    <button type="button" class="nav-item-link collapse-toggle" id="sidebar-toggle" title="Ciutkan sidebar" aria-expanded="true">
      <i class="bi bi-layout-sidebar" aria-hidden="true"></i><span class="nav-label">Ciutkan menu</span>
    </button>
    <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button type="submit" class="nav-item-link" title="Logout">
        <i class="bi bi-box-arrow-right" aria-hidden="true"></i><span class="nav-label">Logout</span>
      </button>
    </form>
  </div>
</nav>

<script>
  (function() {
    const root = document.documentElement;
    const save = (k, v) => { try { localStorage.setItem(k, v); } catch (e) {} };

    // Tema terang/gelap memakai data-bs-theme bawaan Bootstrap 5.3
    const themeBtn = document.getElementById('theme-toggle');
    const syncTheme = () => {
      const dark = root.getAttribute('data-bs-theme') === 'dark';
      themeBtn.querySelector('.bi').className = 'bi ' + (dark ? 'bi-sun' : 'bi-moon');
      themeBtn.querySelector('.nav-label').textContent = dark ? 'Mode terang' : 'Mode gelap';
      themeBtn.setAttribute('aria-pressed', dark);
    };
    themeBtn.addEventListener('click', () => {
      const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-bs-theme', next);
      save('theme', next);
      syncTheme();
    });
    syncTheme();

    // Ciutkan / lebarkan sidebar (desktop)
    const sideBtn = document.getElementById('sidebar-toggle');
    const syncSide = () => {
      const collapsed = root.classList.contains('sidebar-collapsed');
      sideBtn.setAttribute('aria-expanded', !collapsed);
      sideBtn.querySelector('.bi').className = 'bi ' + (collapsed ? 'bi-layout-sidebar-inset' : 'bi-layout-sidebar');
      sideBtn.title = collapsed ? 'Lebarkan sidebar' : 'Ciutkan sidebar';
    };
    sideBtn.addEventListener('click', () => {
      root.classList.toggle('sidebar-collapsed');
      save('sidebar', root.classList.contains('sidebar-collapsed') ? 'collapsed' : 'open');
      syncSide();
    });
    syncSide();

    // Tombol cari saat sidebar ciut: di desktop lebarkan sidebar, di HP buka halaman produk
    document.querySelector('.search-expand').addEventListener('click', () => {
      if (window.matchMedia('(max-width: 767.98px)').matches) {
        window.location.href = @json(route('produk.index'));
        return;
      }
      root.classList.remove('sidebar-collapsed');
      save('sidebar', 'open');
      syncSide();
      document.querySelector('.sidebar-search input').focus();
    });
  })();
</script>
