{{-- resources/views/checkout/create.blade.php --}}
@extends('layouts.app')
@section('title','Thanh toán')

@section('content')
@php
    // Lấy tổng tiền để dùng cho MoMo / PayPal
    $totals = app(\App\Http\Controllers\CartController::class)->cartTotals();
@endphp

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 grid gap-8 lg:grid-cols-3">

  {{-- LEFT: Form địa chỉ + COD --}}
  <div class="lg:col-span-2 space-y-6">
    {{-- Form ĐẶT HÀNG (COD) --}}
    <form action="{{ route('checkout.place') }}" method="POST" class="space-y-6">
      @csrf
      <div class="rounded-2xl border border-gray-200 bg-white p-6">
        <h2 class="text-lg font-semibold text-gray-900">Địa chỉ giao hàng</h2>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label class="block text-sm text-gray-700">Họ tên</label>
            <input name="ship_name" value="{{ old('ship_name', $default['ship_name'] ?? '') }}" required
                   class="mt-1 w-full rounded-md border-gray-300" />
            @error('ship_name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>
          <div>
            <label class="block text-sm text-gray-700">Điện thoại</label>
            <input name="ship_phone" value="{{ old('ship_phone', $default['ship_phone'] ?? '') }}" required
                   class="mt-1 w-full rounded-md border-gray-300" />
            @error('ship_phone') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>
          <div>
            <label class="block text-sm text-gray-700">Tỉnh/Thành</label>
            <input name="ship_province" value="{{ old('ship_province', $default['ship_province'] ?? '') }}" required
                   class="mt-1 w-full rounded-md border-gray-300" />
            @error('ship_province') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>
          <div>
            <label class="block text-sm text-gray-700">Quận/Huyện</label>
            <input name="ship_district" value="{{ old('ship_district', $default['ship_district'] ?? '') }}" required
                   class="mt-1 w-full rounded-md border-gray-300" />
            @error('ship_district') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>
          <div>
            <label class="block text-sm text-gray-700">Phường/Xã</label>
            <input name="ship_ward" value="{{ old('ship_ward', $default['ship_ward'] ?? '') }}" required
                   class="mt-1 w-full rounded-md border-gray-300" />
            @error('ship_ward') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>
          <div class="sm:col-span-2">
            <label class="block text-sm text-gray-700">Địa chỉ (số nhà, đường)</label>
            <input name="ship_street" value="{{ old('ship_street', $default['ship_street'] ?? '') }}" required
                   class="mt-1 w-full rounded-md border-gray-300" />
            @error('ship_street') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>
          <div class="sm:col-span-2">
            <label class="block text-sm text-gray-700">Ghi chú</label>
            <textarea name="ship_note" rows="3" class="mt-1 w-full rounded-md border-gray-300">{{ old('ship_note', $default['ship_note'] ?? '') }}</textarea>
            @error('ship_note') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
          </div>

          <label class="sm:col-span-2 inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="save_default" value="1" @checked(old('save_default', $default['save_default'] ?? false))>
            Lưu làm địa chỉ mặc định
          </label>
        </div>
      </div>

      {{-- Hành động: quay lại giỏ + Đặt hàng COD --}}
      <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('cart.index') }}" class="rounded-md border px-4 py-2 text-sm">← Giỏ hàng</a>

        <button type="submit"
                class="rounded-md bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
          Đặt hàng (COD)
        </button>
      </div>
    </form>

    {{-- ====== Các phương thức thanh toán online (ngoài form COD) ====== --}}
    <div class="rounded-lg bg-gray-50 p-3 space-y-2">
      <p class="text-xs font-semibold text-gray-500 uppercase">Hoặc thanh toán online</p>

      <div class="flex flex-wrap gap-2">
        {{-- MoMo --}}
        <form action="{{ route('momo.pay') }}" method="POST">
          @csrf
          <input type="hidden" name="amount" value="{{ $totals['total'] ?? 0 }}">
          <button type="submit"
                  class="inline-flex items-center gap-2 rounded-md bg-pink-500 px-4 py-2 text-xs font-medium text-white hover:bg-pink-600">
            <span>Ví MoMo</span>
          </button>
        </form>

        {{-- PayPal --}}
        <form action="{{ route('paypal.create') }}" method="POST">
          @csrf
          <input type="hidden" name="amount" value="{{ $totals['total'] ?? 0 }}">
          <button type="submit"
                  class="inline-flex items-center gap-2 rounded-md bg-[#0070BA] px-4 py-2 text-xs font-medium text-white hover:bg-[#005C95]">
            <span>PayPal</span>
          </button>
        </form>

        {{-- Thanh toán bằng thẻ (qua PayPal) --}}
        <form action="{{ route('paypal.create') }}" method="POST">
          @csrf
          <input type="hidden" name="amount" value="{{ $totals['total'] ?? 0 }}">
          <input type="hidden" name="pay_with" value="card">
          <button type="submit"
                  class="inline-flex items-center gap-2 rounded-md bg-white px-4 py-2 text-xs font-medium text-gray-700 border border-gray-200 hover:border-indigo-200 hover:text-indigo-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-indigo-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <rect x="2.75" y="5.75" width="18.5" height="12.5" rx="2" ry="2" />
              <line x1="2.75" y1="9.75" x2="21.25" y2="9.75" />
            </svg>
            <span>Thanh toán bằng thẻ</span>
          </button>
        </form>
      </div>
    </div>
  </div>

  {{-- RIGHT: Tóm tắt đơn + Mã giảm giá --}}
  <aside class="rounded-2xl border border-gray-200 bg-white">
    <div class="border-b p-5">
      <h2 class="text-sm font-semibold text-gray-900">Đơn hàng của bạn</h2>
    </div>

    @if(empty($items))
      <div class="p-5 text-sm text-gray-600">Không có sản phẩm.</div>
    @else
      <div class="divide-y">
        @foreach($items as $it)
          <div class="p-5 flex items-start gap-4">
            <div class="h-16 w-16 flex-shrink-0 overflow-hidden rounded bg-gray-100 ring-1 ring-gray-200">
              @if(!empty($it['image']))
                <img src="{{ $it['image'] }}" class="h-full w-full object-cover" alt="">
              @endif
            </div>
            <div class="min-w-0 flex-1">
              <a href="{{ $it['url'] }}" class="line-clamp-2 text-sm font-medium text-gray-900 hover:underline">
                {{ $it['name'] }}
              </a>
              <div class="mt-1 text-xs text-gray-600">SL: {{ $it['qty'] }}</div>
            </div>
            <div class="min-w-[110px] text-right text-sm font-semibold">
              {{ number_format($it['total'],0,',','.') }} ₫
            </div>
          </div>
        @endforeach
      </div>

      {{-- MÃ GIẢM GIÁ --}}
      <div class="border-t p-5">
        @if (session('success'))
          <div class="mb-3 rounded bg-green-50 text-green-700 px-3 py-2 text-xs">{{ session('success') }}</div>
        @endif
        @if ($errors->has('code'))
          <div class="mb-3 rounded bg-red-50 text-red-700 px-3 py-2 text-xs">{{ $errors->first('code') }}</div>
        @endif

        <form action="{{ route('cart.applyCoupon') }}" method="POST" class="mb-3">
          @csrf
          <label class="block text-sm font-medium text-gray-700 mb-1">Mã giảm giá</label>
          <div class="flex gap-2">
            <input type="text" name="code" placeholder="Nhập mã (VD: T1SALE20)"
                   class="flex-1 rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            <button type="submit"
                    class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
              Áp dụng
            </button>
          </div>
        </form>

        @if(session('coupon'))
          @php $coupon = \App\Models\Coupon::where('code', session('coupon.code'))->first(); @endphp
          @if($coupon)
            <div class="mb-2 flex items-center justify-between text-sm">
              <span>Mã <strong>{{ $coupon->code }}</strong></span>
              <form action="{{ route('cart.removeCoupon') }}" method="POST">
                @method('DELETE') @csrf
                <button class="text-red-500 text-xs hover:underline">Gỡ</button>
              </form>
            </div>
          @endif
        @endif

        <div class="mt-3 space-y-1 text-sm">
          <div class="flex justify-between">
            <span class="text-gray-700">Tạm tính</span>
            <span class="font-semibold text-gray-900">{{ number_format($totals['subtotal'] ?? 0,0,',','.') }} ₫</span>
          </div>

          @if(!empty($totals['discount']) && ($totals['discount'] ?? 0) > 0)
            <div class="flex justify-between text-red-600">
              <span>Giảm giá</span>
              <span>-{{ number_format($totals['discount'],0,',','.') }} ₫</span>
            </div>
          @endif

          <div class="flex justify-between font-semibold border-t pt-2 text-base">
            <span>Thành tiền</span>
            <span>{{ number_format($totals['total'] ?? 0,0,',','.') }} ₫</span>
          </div>
        </div>
      </div>
    @endif
  </aside>
</div>
@endsection
