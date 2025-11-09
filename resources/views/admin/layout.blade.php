<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>@yield('title','Admin')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  @vite(['resources/css/app.css','resources/js/app.js'])
  {{-- Nếu bạn CHƯA cấu hình Tailwind/Vite, tạm bật dòng dưới để test nhanh rồi bỏ đi:
  <script src="https://cdn.tailwindcss.com"></script> --}}
</head>
<body class="min-h-screen bg-gray-50 text-gray-800">
  <div x-data="{open:true}" class="min-h-screen flex"
       x-cloak x-init="if (window.innerWidth < 1024) open=false">

    {{-- Sidebar --}}
    <aside :class="open ? 'translate-x-0' : '-translate-x-full'"
           class="fixed z-40 lg:translate-x-0 lg:static transition-transform w-64 bg-white border-r h-screen p-4 flex flex-col">
      <div class="flex items-center justify-between mb-6">
        <a href="{{ route('admin.dashboard') }}" class="font-bold text-lg">T1 Admin</a>
        <button class="lg:hidden p-2" @click="open=false">✕</button>
      </div>

      @php
        $is = fn($p)=> request()->routeIs($p) ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50';
      @endphp
      <nav class="space-y-1 text-sm flex-1">
        <a class="block px-3 py-2 rounded {{ $is('admin.dashboard') }}"
           href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
        <a class="block px-3 py-2 rounded {{ $is('admin.products.*') }}"
           href="{{ route('admin.products.index') }}">🛍️ Sản phẩm</a>
        <a class="block px-3 py-2 rounded {{ $is('admin.categories.*') }}"
           href="{{ route('admin.categories.index') }}">🏷️ Danh mục</a>
        <a class="block px-3 py-2 rounded {{ $is('admin.orders.*') }}"
           href="{{ route('admin.orders.index') }}">📦 Đơn hàng</a>
            {{-- ➕ Mã giảm giá --}}
  <a class="block px-3 py-2 rounded {{ $is('admin.coupons.*') }}"
     href="{{ route('admin.coupons.index') }}">🎟️ Mã giảm giá</a>
        <a class="block px-3 py-2 rounded {{ $is('admin.users.*') }}"
           href="{{ route('admin.users.index') }}">👤 Người dùng</a>
      </nav>

      {{-- Sidebar footer: nút Đăng xuất --}}
      @auth
      <form method="POST" action="{{ route('logout') }}" class="pt-3 border-t">
        @csrf
        <button type="submit"
          class="w-full px-3 py-2 border rounded bg-gray-900 text-white text-sm hover:opacity-90">
          Đăng xuất
        </button>
      </form>
      @endauth
    </aside>

    {{-- Main --}}
    <div class="flex-1 lg:ml-0 ml-0">
      <header class="bg-white border-b h-14 flex items-center justify-between px-4">
        <div class="flex items-center gap-2">
          <button class="lg:hidden p-2" @click="open=true">☰</button>
          <div class="font-medium">@yield('page_title','Tổng quan')</div>
        </div>

        {{-- Khu user: Profile + Logout --}}
        <div class="flex items-center gap-3">
          @auth
            <div class="relative" x-data="{u:false}">
              <button @click="u=!u" class="flex items-center gap-2">
                <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-sm font-semibold">
                  {{ Str::of(auth()->user()->name ?? 'A')->trim()->substr(0,1)->upper() }}
                </div>
                <span class="text-sm hidden sm:block">{{ auth()->user()->name }}</span>
              </button>
              <div x-show="u" x-transition @click.outside="u=false"
                   class="absolute right-0 mt-2 w-56 bg-white border rounded-md shadow-lg overflow-hidden">
                <div class="px-4 py-3">
                  <div class="text-sm font-medium truncate">{{ auth()->user()->name }}</div>
                  <div class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</div>
                </div>
                <div class="border-t">
                  <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-gray-50">
                    Hồ sơ
                  </a>
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-sm hover:bg-gray-50">
                      Đăng xuất
                    </button>
                  </form>
                </div>
              </div>
            </div>
          @else
            <a href="{{ route('login') }}" class="text-sm underline">Đăng nhập</a>
          @endauth
        </div>
      </header>

      <main class="p-6">
        @if(session('ok'))   <div class="mb-4 p-3 rounded bg-green-100">{{ session('ok') }}</div> @endif
        @if(session('err'))  <div class="mb-4 p-3 rounded bg-red-100">{{ session('err') }}</div>  @endif
        @yield('content')
      </main>
    </div>
  </div>

  {{-- Alpine.js --}}
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
