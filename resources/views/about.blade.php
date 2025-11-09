@extends('layouts.app')
@section('title', 'Giới thiệu — T1Shop')

@push('meta')
<meta name="description" content="T1Shop — Fan Store dành cho cộng đồng T1 Việt Nam. Hàng chính hãng, freeship đơn từ 599K, đổi trả 7 ngày, thanh toán MoMo/PayPal.">
@endpush

@section('content')
<div class="bg-zinc-950 text-white">
  <div class="mx-auto max-w-7xl px-4 py-12">

    {{-- HERO --}}
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
      <div>
        <p class="text-red-400 text-sm font-semibold tracking-wider">ABOUT US</p>
        <h1 class="mt-2 text-3xl font-bold sm:text-4xl">T1Shop — Official Fan Store (VN)</h1>
        <p class="mt-4 text-white/80">
          T1Shop ra đời để mang đến trải nghiệm mua sắm dễ dàng cho cộng đồng fan T1 tại Việt Nam:
          sản phẩm đa dạng (jersey, áo thun/hoodie, phụ kiện…), thanh toán an toàn (MoMo, PayPal),
          giao nhanh, đổi trả linh hoạt.
        </p>
        <div class="mt-6 flex gap-3">
          <a href="{{ route('products.index') }}" class="rounded-lg bg-red-600 px-5 py-3 font-medium hover:bg-red-700">Mua sắm ngay</a>
          <a href="{{ route('contact') }}" class="rounded-lg border border-white/20 px-5 py-3 font-medium hover:bg-white/10">Liên hệ</a>
        </div>
      </div>
      <div class="relative">
        <div class="aspect-video w-full overflow-hidden rounded-2xl border border-white/10 bg-cover bg-center"
             style="background-image:url('https://tailwindcss.com/plus-assets/img/ecommerce-images/category-page-01-hero.jpg')">
        </div>
        <div class="pointer-events-none absolute -bottom-3 -right-3 hidden h-24 w-24 rounded-full bg-red-600/70 blur-2xl md:block"></div>
      </div>
    </div>

    {{-- USP / Lợi ích --}}
    <div class="mt-12 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <div class="rounded-2xl border border-white/10 p-5">
        <p class="text-lg font-semibold">Freeship 599K</p>
        <p class="mt-1 text-white/70">Miễn phí vận chuyển cho đơn từ 599.000đ.</p>
      </div>
      <div class="rounded-2xl border border-white/10 p-5">
        <p class="text-lg font-semibold">Đổi trả 7 ngày</p>
        <p class="mt-1 text-white/70">Đổi kích cỡ/size hoặc lỗi sản xuất trong 7 ngày.</p>
      </div>
      <div class="rounded-2xl border border-white/10 p-5">
        <p class="text-lg font-semibold">Thanh toán an toàn</p>
        <p class="mt-1 text-white/70">MoMo / PayPal / COD tuỳ chọn.</p>
      </div>
      <div class="rounded-2xl border border-white/10 p-5">
        <p class="text-lg font-semibold">Hỗ trợ nhanh</p>
        <p class="mt-1 text-white/70">Inbox fanpage hoặc email, phản hồi trong giờ làm việc.</p>
      </div>
    </div>

    {{-- Số liệu niềm tin --}}
    <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-4">
      <div class="rounded-xl bg-white/5 p-6 text-center">
        <p class="text-3xl font-extrabold">2K+</p>
        <p class="mt-1 text-white/70 text-sm">Khách hàng</p>
      </div>
      <div class="rounded-xl bg-white/5 p-6 text-center">
        <p class="text-3xl font-extrabold">4.9/5</p>
        <p class="mt-1 text-white/70 text-sm">Mức hài lòng</p>
      </div>
      <div class="rounded-xl bg-white/5 p-6 text-center">
        <p class="text-3xl font-extrabold">100+</p>
        <p class="mt-1 text-white/70 text-sm">Mẫu sản phẩm</p>
      </div>
      <div class="rounded-xl bg-white/5 p-6 text-center">
        <p class="text-3xl font-extrabold">24–48h</p>
        <p class="mt-1 text-white/70 text-sm">Xử lý đơn</p>
      </div>
    </div>

    {{-- Timeline --}}
    <div class="mt-12 rounded-2xl border border-white/10 p-6">
      <h2 class="text-xl font-semibold">Hành trình</h2>
      <ol class="mt-4 space-y-4">
        <li>
          <div class="flex items-start gap-3">
            <div class="mt-1 h-2 w-2 rounded-full bg-red-500"></div>
            <div>
              <p class="font-medium">2024 · Thành lập</p>
              <p class="text-white/70">Ra mắt T1Shop với bộ sưu tập áo thun/hoodie đầu tiên.</p>
            </div>
          </div>
        </li>
        <li>
          <div class="flex items-start gap-3">
            <div class="mt-1 h-2 w-2 rounded-full bg-red-500"></div>
            <div>
              <p class="font-medium">2025 · Mở rộng</p>
              <p class="text-white/70">Bổ sung jersey, phụ kiện; tích hợp thanh toán MoMo/PayPal.</p>
            </div>
          </div>
        </li>
      </ol>
    </div>

    {{-- Chính sách & Liên hệ --}}
    <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-3">
      <div class="rounded-2xl border border-white/10 p-6">
        <h3 class="font-semibold">Chính sách giao hàng</h3>
        <p class="mt-2 text-white/70">Thời gian & phí ship theo khu vực, miễn phí từ 599K.</p>
        <a href="#" class="mt-3 inline-block text-red-400 hover:underline">Xem chi tiết</a>
      </div>
      <div class="rounded-2xl border border-white/10 p-6">
        <h3 class="font-semibold">Đổi trả & hoàn tiền</h3>
        <p class="mt-2 text-white/70">Đổi size/hàng lỗi trong 7 ngày, hướng dẫn chi tiết.</p>
        <a href="#" class="mt-3 inline-block text-red-400 hover:underline">Xem chi tiết</a>
      </div>
      <div class="rounded-2xl border border-white/10 p-6">
        <h3 class="font-semibold">Liên hệ hỗ trợ</h3>
        <p class="mt-2 text-white/70">Hotline: 0901 xxx xxx · Email: support@t1shop.com</p>
        <a href="{{ route('contact') }}" class="mt-3 inline-block rounded-lg bg-white/10 px-4 py-2 hover:bg-white/20">Gửi tin nhắn</a>
      </div>
    </div>

    {{-- Liên kết Facebook demo --}}
    <div class="mt-12 rounded-2xl border border-white/10 p-6">
      <h3 class="text-xl font-semibold mb-3">Kết nối với chúng tôi</h3>
      <p class="text-white/70">Theo dõi trên Facebook để xem sản phẩm & cập nhật mới nhất.</p>
      <a href="https://www.facebook.com/profile.php?id=100080279744178"
         target="_blank" rel="noopener"
         class="mt-4 inline-flex items-center gap-2 rounded-lg bg-blue-600 px-5 py-3 font-medium text-white hover:bg-blue-700">
        {{-- Icon Facebook --}}
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
          <path d="M22 12.06C22 6.49 17.52 2 12 2S2 6.49 2 12.06c0 4.99 3.66 9.13 8.44 9.94v-7.03H7.9v-2.91h2.54V9.41c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.23.2 2.23.2v2.45h-1.25c-1.23 0-1.62.77-1.62 1.56v1.87h2.76l-.44 2.91h-2.32V22c4.78-.81 8.44-4.95 8.44-9.94Z"/>
        </svg>
        Facebook
      </a>
    </div>

  </div>
</div>
@endsection
