<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Warehouse') · Warehouse Management</title>
  {{-- Tema & status sidebar dipasang sebelum CSS dimuat agar tidak berkedip --}}
  <script>
    (function() {
      var root = document.documentElement, saved = null, collapsed = null;
      try { saved = localStorage.getItem('theme'); collapsed = localStorage.getItem('sidebar'); } catch (e) {}
      var dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
      root.setAttribute('data-bs-theme', dark ? 'dark' : 'light');
      if (collapsed === 'collapsed') root.classList.add('sidebar-collapsed');
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
  @include('layout.navbar')

  <div class="app-main">
    <main class="app-content">
      @yield('konten')
    </main>

    @include('layout.footer')
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>

</html>
