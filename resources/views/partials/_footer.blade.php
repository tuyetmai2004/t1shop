{{-- resources/views/partials/footer.blade.php --}}
@php
  $appName = config('app.name', 'T1Shop');
@endphp

<footer class="border-t border-gray-200 bg-white">
  <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
      {{-- Brand + About --}}
      <div>
        <a href="{{ url('/') }}" class="flex items-center gap-2">
          @if(file_exists(public_path('logo.svg')))
            <img src="{{ asset('logo.svg') }}" alt="{{ $appName }} logo" class="h-8 w-auto">
          @else
            <span class="text-xl font-bold text-gray-900">{{ $appName }}</span>
          @endif
        </a>
        <p class="mt-4 text-sm text-gray-600">
          {{ $appName }} – Cửa hàng thời trang & phụ kiện. Giao nhanh, đổi trả dễ, hỗ trợ tận tâm.
        </p>

        <ul class="mt-4 space-y-2 text-sm text-gray-600">
          <li><span class="font-medium text-gray-800">Hotline:</span> 0702 755 984</li>
          <li><span class="font-medium text-gray-800">Email:</span> {{ config('mail.from.address', 'hello@example.com') }}</li>
          <li><span class="font-medium text-gray-800">Địa chỉ:</span> 05 Lạc Long Quân, Liên Chiểu, Đà Nẵng</li>
        </ul>

        {{-- Socials --}}
        <div class="mt-4 flex items-center gap-3">
          <a href="#" class="inline-flex rounded-md p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-700" aria-label="Facebook">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 9H15V6h-1.5C11.57 6 10 7.57 10 9.5V11H8v3h2v6h3v-6h2.1l.4-3H13v-1.5c0-.28.22-.5.5-.5Z"/></svg>
          </a>
          <a href="#" class="inline-flex rounded-md p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-700" aria-label="Instagram">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5Zm0 2a3 3 0 00-3 3v10a3 3 0 003 3h10a3 3 0 003-3V7a3 3 0 00-3-3H7Zm5 3a6 6 0 110 12 6 6 0 010-12Zm0 2.5a3.5 3.5 0 100 7 3.5 3.5 0 000-7ZM18 6.5a1 1 0 110 2 1 1 0 010-2Z"/></svg>
          </a>
          <a href="#" class="inline-flex rounded-md p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-700" aria-label="Tiktok">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M16 3c.7 1.6 2.1 2.9 3.8 3.3V9a7.7 7.7 0 01-3.8-1.2v5.6a6.2 6.2 0 11-6.2-6.2c.5 0 1 .05 1.4.16V9a3.8 3.8 0 103.8 3.8V3h1Z"/></svg>
          </a>
          <a href="#" class="inline-flex rounded-md p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-700" aria-label="YouTube">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M23 8.6a4 4 0 00-2.8-2.8C18.7 5.3 12 5.3 12 5.3s-6.7 0-8.2.5A4 4 0 001 8.6 41 41 0 001 12a41 41 0 000 3.4 4 4 0 002.8 2.8c1.5.5 8.2.5 8.2.5s6.7 0 8.2-.5A4 4 0 0023 15.4 41 41 0 0023 12a41 41 0 000-3.4ZM10 14.7V9.3l5 2.7-5 2.7Z"/></svg>
          </a>
        </div>
      </div>

      {{-- Shop links --}}
      <div>
        <h3 class="text-sm font-semibold text-gray-900">Danh mục</h3>
        <ul class="mt-4 space-y-2 text-sm text-gray-600">
          <li><a href="{{ url('/products') }}" class="hover:text-gray-900">Tất cả sản phẩm</a></li>
          <li><a href="{{ url('/collections/new') }}" class="hover:text-gray-900">Hàng mới về</a></li>
          <li><a href="{{ url('/collections/best-sellers') }}" class="hover:text-gray-900">Bán chạy</a></li>
          <li><a href="{{ url('/collections/sale') }}" class="hover:text-gray-900">Giảm giá</a></li>
        </ul>
      </div>

      {{-- Help --}}
      <div>
        <h3 class="text-sm font-semibold text-gray-900">Hỗ trợ</h3>
        <ul class="mt-4 space-y-2 text-sm text-gray-600">
          <li><a href="{{ url('/help/shipping') }}" class="hover:text-gray-900">Vận chuyển & giao hàng</a></li>
          <li><a href="{{ url('/help/returns') }}" class="hover:text-gray-900">Đổi trả & hoàn tiền</a></li>
          <li><a href="{{ url('/help/payment') }}" class="hover:text-gray-900">Hình thức thanh toán</a></li>
          <li><a href="{{ url('/contact') }}" class="hover:text-gray-900">Liên hệ</a></li>
        </ul>
      </div>

      {{-- Newsletter --}}
      <div>
        <h3 class="text-sm font-semibold text-gray-900">Nhận ưu đãi</h3>
        <p class="mt-4 text-sm text-gray-600">Đăng ký để nhận mã giảm giá & tin mới.</p>
        <form class="mt-4 flex gap-2" method="POST" action="{{ url('/newsletter/subscribe') }}">
          @csrf
          <label for="newsletter_email" class="sr-only">Email</label>
          <input id="newsletter_email" name="email" type="email" required placeholder="you@example.com"
                 class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
          <button type="submit"
                  class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            Đăng ký
          </button>
        </form>

        {{-- Payments --}}
        <div class="mt-6">
          <p class="text-sm font-semibold text-gray-900">Thanh toán</p>
          <div class="mt-3 flex items-center gap-3 text-gray-500">
            {{-- Visa --}}
            <svg class="h-6 w-auto" viewBox="0 0 48 16" fill="currentColor" aria-hidden="true"><rect width="48" height="16" rx="2" class="text-gray-200"/><text x="8" y="11" class="fill-gray-600" font-size="8" font-weight="700">VISA</text></svg>
            {{-- MasterCard --}}
            <svg class="h-6 w-auto" viewBox="0 0 48 16" fill="none" aria-hidden="true">
              <rect width="48" height="16" rx="2" fill="#e5e7eb"/><circle cx="20" cy="8" r="5" fill="#ef4444"/><circle cx="28" cy="8" r="5" fill="#f59e0b" fill-opacity=".9"/>
            </svg>
            {{-- COD --}}
            <span class="rounded bg-gray-200 px-2 py-1 text-xs font-medium text-gray-700">COD</span>
          </div>
        </div>
      </div>
    </div>

    {{-- Bottom bar --}}
    <div class="mt-10 border-t border-gray-200 pt-6 text-sm text-gray-600">
      <div class="flex flex-col items-center justify-between gap-3 sm:flex-row">
        <p>© {{ now()->year }} {{ $appName }}. All rights reserved.</p>
        <ul class="flex items-center gap-4">
          <li><a href="{{ url('/pages/privacy') }}" class="hover:text-gray-900">Chính sách bảo mật</a></li>
          <li><a href="{{ url('/pages/terms') }}" class="hover:text-gray-900">Điều khoản sử dụng</a></li>
          <li><a href="{{ url('/sitemap.xml') }}" class="hover:text-gray-900">Sitemap</a></li>
        </ul>
      </div>
    </div>
  </div>

  {{-- Back to top --}}
  <button id="backToTop"
          class="fixed bottom-6 right-6 hidden rounded-full bg-gray-900 p-3 text-white shadow-lg hover:bg-gray-800 focus:outline-none"
          aria-label="Lên đầu trang">
    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M10 4l6 6H4l6-6Zm0 4l6 6H4l6-6Z"/></svg>
  </button>
</footer>

@push('scripts')
<script>
  (function(){
    const btn = document.getElementById('backToTop');
    if(!btn) return;
    const toggle = () => {
      if (window.scrollY > 300) btn.classList.remove('hidden');
      else btn.classList.add('hidden');
    };
    window.addEventListener('scroll', toggle, { passive: true });
    toggle();
    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  })();
</script>
@endpush
