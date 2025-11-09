@php
  $cartCount = array_sum(session('cart', []));
  $userInitial = auth()->check()
      ? mb_strtoupper(mb_substr(auth()->user()->name ?? auth()->user()->email, 0, 1))
      : '';
@endphp

<nav class="relative bg-white shadow dark:bg-[#0A0A0A]">
  <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
    {{-- Brand --}}
    <a href="{{ url('/') }}" class="flex items-center gap-2">
      @if(file_exists(public_path('logo.svg')))
        <img src="{{ asset('logo.svg') }}" alt="{{ config('app.name','T1Shop') }}" class="h-7 w-auto">
      @else
        <span class="text-xl font-bold text-red-600">T1Shop</span>
      @endif
    </a>

    {{-- Search (desktop) --}}
    <form action="{{ route('products.search') }}" method="GET"
          class="relative hidden w-full max-w-md md:block">
      <input
        type="search" name="q" value="{{ request('q','') }}"
        placeholder="Tìm sản phẩm (tên / mô tả)…"
        class="w-full rounded-xl border border-gray-200 bg-white/90 px-4 py-2 pr-10 text-sm text-gray-800 placeholder:text-gray-400
               focus:border-red-300 focus:outline-none focus:ring-2 focus:ring-red-200
               dark:border-gray-700 dark:bg-gray-900/70 dark:text-gray-100 dark:placeholder:text-gray-400">
      <button class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-500 hover:text-red-600 dark:text-gray-400 dark:hover:text-red-400"
              aria-label="Tìm kiếm">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                d="m21 21-4.35-4.35M10 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16Z"/>
        </svg>
      </button>
    </form>

    {{-- Links (desktop) --}}
    <ul class="hidden items-center gap-6 md:flex">
      <li>
        <a href="{{ url('/') }}"
           class="{{ request()->is('/') ? 'text-red-600 font-medium' : 'text-gray-700 hover:text-red-600 dark:text-gray-300 dark:hover:text-red-400' }}">
          Home
        </a>
      </li>
      <li>
        <a href="{{ url('/products') }}"
           class="{{ request()->is('products*') && !request()->routeIs('products.sale') ? 'text-red-600 font-medium' : 'text-gray-700 hover:text-red-600 dark:text-gray-300 dark:hover:text-red-400' }}">
          Shop
        </a>
      </li>

      {{-- NEW: Sale (desktop) --}}
      @if (Route::has('products.sale'))
        <li>
          <a href="{{ route('products.sale') }}"
             class="{{ request()->routeIs('products.sale') ? 'text-red-600 font-medium' : 'text-gray-700 hover:text-red-600 dark:text-gray-300 dark:hover:text-red-400' }}">
            Sale
            <span class="ml-1 inline-block rounded bg-red-600/90 px-1.5 py-0.5 text-[10px] font-semibold text-white align-middle">HOT</span>
          </a>
        </li>
      @endif

      <li>
        <a href="{{ route('categories.index') }}"
           class="{{ request()->is('categories*') ? 'text-red-600 font-medium' : 'text-gray-700 hover:text-red-600 dark:text-gray-300 dark:hover:text-red-400' }}">
          Danh mục
        </a>
      </li>
      <li>
        <a href="{{ url('/contact') }}"
           class="{{ request()->is('contact') ? 'text-red-600 font-medium' : 'text-gray-700 hover:text-red-600 dark:text-gray-300 dark:hover:text-red-400' }}">
          Contact
        </a>
      </li>
      <li>
        <a href="{{ url('/about') }}"
           class="{{ request()->is('about') ? 'text-red-600 font-medium' : 'text-gray-700 hover:text-red-600 dark:text-gray-300 dark:hover:text-red-400' }}">
          About
        </a>
      </li>

      {{-- NEW: AI Test (desktop) --}}
      <li>
        <a href="{{ route('ai.index') }}"
           class="{{ request()->routeIs('ai.*') ? 'text-red-600 font-medium' : 'text-gray-700 hover:text-red-600 dark:text-gray-300 dark:hover:text-red-400' }}">
          🤖 AI Test
        </a>
      </li>
    </ul>

    {{-- Actions --}}
    <div class="flex items-center gap-4">
      {{-- Cart --}}
      <a href="{{ url('/cart') }}" class="relative text-gray-700 hover:text-red-600 dark:text-gray-300 dark:hover:text-red-400" aria-label="Cart">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none">
          <path d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h7.6a2 2 0 0 0 2-1.6L21 7H6"
                stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @if($cartCount > 0)
          <span class="absolute -right-2 -top-2 inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-red-600 px-1 text-xs font-semibold text-white">
            {{ $cartCount }}
          </span>
        @endif
      </a>

      {{-- Auth (desktop) --}}
      @guest
        <div class="hidden items-center gap-2 md:flex">
          <a href="{{ route('login') }}"
             class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm text-gray-700 hover:border-red-300 hover:text-red-600 dark:border-gray-700 dark:text-gray-300 dark:hover:text-red-400">
            Đăng nhập
          </a>
          @if (Route::has('register'))
            <a href="{{ route('register') }}"
               class="rounded-lg bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-500 dark:hover:bg-red-500/90">
              Đăng ký
            </a>
          @endif
        </div>
      @else
        <div class="relative hidden md:block">
          <button type="button" data-toggle-user-menu
                  class="flex items-center gap-2 rounded-full border border-gray-300 px-2 py-1 text-sm hover:border-red-300 dark:border-gray-700">
            <span class="grid h-7 w-7 place-items-center rounded-full bg-red-600 text-xs font-semibold text-white">
              {{ $userInitial }}
            </span>
            <span class="hidden lg:block max-w-[120px] truncate text-gray-700 dark:text-gray-300">{{ auth()->user()->name ?? auth()->user()->email }}</span>
            <svg class="h-4 w-4 text-gray-500 dark:text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
              <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.178l3.71-3.946a.75.75 0 0 1 1.08 1.04l-4.24 4.51a.75.75 0 0 1-1.08 0l-4.24-4.51a.75.75 0 0 1 .02-1.06z" clip-rule="evenodd" />
            </svg>
          </button>

          <div id="userMenu"
               class="absolute right-0 z-20 mt-2 hidden w-48 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-900">
            <a href="{{ route('profile.edit') ?? '#' }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">Trang cá nhân</a>
            @if (Route::has('orders.index'))
              <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800">Đơn hàng</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-gray-800">Đăng xuất</button>
            </form>
          </div>
        </div>
      @endguest

      {{-- Mobile menu button --}}
      <button type="button" class="md:hidden" data-toggle-nav aria-label="Toggle menu">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none">
          <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
      </button>
    </div>
  </div>

  {{-- Mobile menu --}}
  <div id="mobileNav" class="hidden border-top border-gray-200 md:hidden dark:border-gray-700">
    <div class="px-4 py-3">
      <form action="{{ route('products.search') }}" method="GET" class="relative">
        <input
          type="search" name="q" value="{{ request('q','') }}"
          placeholder="Tìm sản phẩm…"
          class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2 pr-10 text-sm text-gray-800 placeholder:text-gray-400
                 focus:border-red-300 focus:outline-none focus:ring-2 focus:ring-red-200
                 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 dark:placeholder:text-gray-400">
        <button class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-500 hover:text-red-600 dark:text-gray-400 dark:hover:text-red-400"
                aria-label="Tìm kiếm">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                  d="m21 21-4.35-4.35M10 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16Z"/>
          </svg>
        </button>
      </form>
    </div>

    <ul class="space-y-1 px-4 pb-2">
      <li>
        <a href="{{ url('/') }}"
           class="block rounded px-2 py-2 {{ request()->is('/') ? 'bg-red-50 text-red-700' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700' }}">
          Home
        </a>
      </li>
      <li>
        <a href="{{ url('/products') }}"
           class="block rounded px-2 py-2 {{ request()->is('products*') && !request()->routeIs('products.sale') ? 'bg-red-50 text-red-700' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700' }}">
          Shop
        </a>
      </li>

      {{-- NEW: Sale (mobile) --}}
      @if (Route::has('products.sale'))
        <li>
          <a href="{{ route('products.sale') }}"
             class="block rounded px-2 py-2 {{ request()->routeIs('products.sale') ? 'bg-red-50 text-red-700' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700' }}">
            Sale
            <span class="ml-1 rounded bg-red-600/90 px-1.5 py-0.5 text-[10px] font-semibold text-white">HOT</span>
          </a>
        </li>
      @endif

      <li>
        <a href="{{ route('categories.index') }}"
           class="block rounded px-2 py-2 {{ request()->is('categories*') ? 'bg-red-50 text-red-700' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700' }}">
          Danh mục
        </a>
      </li>
      <li>
        <a href="{{ url('/contact') }}"
           class="block rounded px-2 py-2 {{ request()->is('contact') ? 'bg-red-50 text-red-700' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700' }}">
          Contact
        </a>
      </li>
      <li>
        <a href="{{ url('/about') }}"
           class="block rounded px-2 py-2 {{ request()->is('about') ? 'bg-red-50 text-red-700' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700' }}">
          About
        </a>
      </li>

      {{-- NEW: AI Test (mobile) --}}
      <li>
        <a href="{{ route('ai.index') }}"
           class="block rounded px-2 py-2 {{ request()->routeIs('ai.*') ? 'bg-red-50 text-red-700' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700' }}">
          🤖 AI Test
        </a>
      </li>
    </ul>

    {{-- Auth (mobile) --}}
    <div class="border-t border-gray-200 px-4 py-3 dark:border-gray-700">
      @guest
        <div class="flex gap-3">
          <a href="{{ route('login') }}" class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-center text-sm text-gray-700 hover:border-red-300 hover:text-red-600 dark:border-gray-700 dark:text-gray-300 dark:hover:text-red-400">Đăng nhập</a>
          @if (Route::has('register'))
            <a href="{{ route('register') }}" class="flex-1 rounded-lg bg-red-600 px-3 py-2 text-center text-sm font-medium text-white hover:bg-red-500">Đăng ký</a>
          @endif
        </div>
      @else
        <div class="mb-2 flex items-center gap-3">
          <span class="grid h-9 w-9 place-items-center rounded-full bg-red-600 text-sm font-semibold text-white">{{ $userInitial }}</span>
          <div class="min-w-0">
            <div class="truncate text-sm font-medium text-gray-900 dark:text-gray-100">{{ auth()->user()->name ?? auth()->user()->email }}</div>
            <div class="text-xs text-gray-500 dark:text-gray-400">Đã đăng nhập</div>
          </div>
        </div>
        <div class="space-y-1">
          <a href="{{ route('profile.edit') ?? '#' }}" class="block rounded px-2 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-800">Trang cá nhân</a>
          @if (Route::has('orders.index'))
            <a href="{{ route('orders.index') }}" class="block rounded px-2 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-800">Đơn hàng</a>
          @endif
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="block w-full rounded px-2 py-2 text-left text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-gray-800">Đăng xuất</button>
          </form>
        </div>
      @endguest
    </div>
  </div>
</nav>

@push('scripts')
<script>
  (function () {
    // Mobile menu
    const btn = document.querySelector('[data-toggle-nav]');
    const panel = document.getElementById('mobileNav');
    if (btn && panel) {
      btn.addEventListener('click', () => panel.classList.toggle('hidden'));
      panel.addEventListener('click', (e) => {
        const a = e.target.closest('a');
        if (a) panel.classList.add('hidden');
      });
    }

    // User dropdown (desktop)
    const userBtn = document.querySelector('[data-toggle-user-menu]');
    const menu = document.getElementById('userMenu');
    if (userBtn && menu) {
      const hide = (e) => {
        if (!menu.contains(e.target) && !userBtn.contains(e.target)) {
          menu.classList.add('hidden');
          document.removeEventListener('click', hide);
        }
      };
      userBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        menu.classList.toggle('hidden');
        if (!menu.classList.contains('hidden')) {
          setTimeout(() => document.addEventListener('click', hide), 0);
        }
      });
    }
  })();
</script>
@endpush
