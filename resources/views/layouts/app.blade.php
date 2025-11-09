<!doctype html>
<html lang="vi">
<head>
  {{-- <title>, meta, @vite, @stack('styles') ... --}}
  @include('partials._head')
</head>
<body class="min-h-screen flex flex-col bg-white text-slate-800 antialiased">
  @include('partials._navbar')

  <main class="flex-1">
    @include('partials._flash')
    @yield('content')
  </main>

  @include('partials._footer')
  @include('partials._scripts') {{-- file này có thể chứa @stack('scripts') --}}
</body>
</html>
