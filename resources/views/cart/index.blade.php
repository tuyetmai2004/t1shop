@extends('layouts.app')
@section('title','Shopping Cart')

@section('content')
<div class="bg-white">
  <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    @php
      $items      = $items      ?? session('cart', []); // [id => ['price','qty','name','image','url']]
      $subtotal   = $subtotal   ?? collect($items)->sum(fn($r) => (int)($r['price'] ?? 0) * (int)($r['qty'] ?? 1));
      $shipping   = $subtotal > 0 ? 5000 : 0;
      $tax        = (int) round($subtotal * 0.084);
      $total      = $subtotal + $shipping + $tax;
      $ppClient   = config('services.paypal.client_id');
      $ppCurrency = config('services.paypal.currency', 'USD');

      $back = url()->previous();
      $safeBack = \Illuminate\Support\Str::startsWith($back, url('/')) ? $back : route('products.index');
    @endphp

    <div class="mb-6 flex items-center justify-between gap-4">
      <h1 class="text-2xl font-semibold text-gray-900">Shopping Cart</h1>
      <a href="{{ $safeBack }}"
         class="inline-flex items-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:border-gray-300 hover:bg-gray-50">
        <svg class="mr-2 h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
          <path d="M12.79 5.23a.75.75 0 010 1.06L9.08 10l3.7 3.71a.75.75 0 11-1.06 1.06l-4.24-4.24a.75.75 0 010-1.06l4.24-4.24a.75.75 0 011.06 0z"/>
        </svg>
        Tiếp tục mua sắm
      </a>
    </div>

    @if(empty($items))
      <div class="rounded-2xl border border-gray-200 bg-gray-50 p-10 text-center">
        <p class="text-gray-600">Giỏ hàng đang trống.</p>
        <a href="{{ route('products.index') }}"
           class="mt-4 inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
          Tiếp tục mua sắm
        </a>
      </div>
    @else

      <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        {{-- LEFT: items --}}
        <section class="lg:col-span-2">
          <div class="divide-y divide-gray-200 rounded-2xl border border-gray-200 bg-white">
            @foreach($items as $id => $row)
              @php
                $qty   = (int)($row['qty'] ?? 1);
                $price = (int)($row['price'] ?? 0);
                $line  = $price * $qty;
                $img   = $row['image'] ?? asset('images/no-image.png');
                $url   = $row['url']   ?? route('products.show', $id);
                $name  = $row['name']  ?? ('Sản phẩm #'.$id);
              @endphp
              <div class="p-5">
                <div class="flex items-start gap-5">
                  <a href="{{ $url }}" class="block h-24 w-24 flex-shrink-0 overflow-hidden rounded-lg bg-gray-100 ring-1 ring-gray-200">
                    <img src="{{ $img }}" class="h-full w-full object-cover" alt="">
                  </a>

                  <div class="min-w-0 flex-1">
                    <div class="flex items-start justify-between gap-4">
                      <div class="min-w-0">
                        <a href="{{ $url }}" class="line-clamp-2 text-sm font-medium text-gray-900 hover:underline">
                          {{ $name }}
                        </a>
                        <div class="mt-1 text-sm font-medium text-gray-900">
                          {{ number_format($price,0,',','.') }} ₫
                        </div>
                      </div>

                      {{-- Remove --}}
                      <form action="{{ route('cart.remove', $id) }}" method="POST" onsubmit="return confirm('Xoá sản phẩm này?')">
                        @csrf @method('DELETE')
                        <button class="rounded p-1 text-gray-400 hover:bg-gray-50 hover:text-gray-600" aria-label="Remove">×</button>
                      </form>
                    </div>

                    <div class="mt-3 flex items-center justify-between">
                      {{-- Qty --}}
                      <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center gap-2">
                        @csrf @method('PATCH')
                        <label for="qty-{{ $id }}" class="text-sm text-gray-600">Qty</label>
                        <select id="qty-{{ $id }}" name="qty"
                                class="w-[68px] rounded-md border-gray-300 py-1.5 pl-2 pr-7 text-sm"
                                onchange="this.form.submit()">
                          @for($i=0; $i<=10; $i++)
                            <option value="{{ $i }}" {{ $qty===$i ? 'selected' : '' }}>{{ $i }}</option>
                          @endfor
                        </select>
                      </form>

                      <div class="min-w-[110px] text-right font-semibold text-gray-900">
                        {{ number_format($line,0,',','.') }} ₫
                      </div>
                    </div>

                    <div class="mt-3 flex items-center gap-2 text-xs text-gray-500">
                      <svg class="h-4 w-4 text-emerald-500" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.778 7.778a1 1 0 01-1.414 0L3.293 11.95a1 1 0 111.414-1.414l3.1 3.1 7.07-7.07a1 1 0 011.414 0z" clip-rule="evenodd"/>
                      </svg>
                      In stock
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </section>

        {{-- RIGHT: Summary + Payment --}}
        <aside class="rounded-2xl border border-gray-200 bg-gray-50 p-5">
          <h2 class="text-sm font-semibold text-gray-900">Order summary</h2>

          <dl class="mt-4 space-y-3 text-sm">
            <div class="flex items-center justify-between">
              <dt class="text-gray-600">Subtotal</dt>
              <dd class="font-medium text-gray-900">{{ number_format($subtotal,0,',','.') }} ₫</dd>
            </div>
            <div class="flex items-center justify-between">
              <dt class="text-gray-600">Shipping estimate</dt>
              <dd class="font-medium text-gray-900">{{ number_format($shipping,0,',','.') }} ₫</dd>
            </div>
            <div class="flex items-center justify-between">
              <dt class="text-gray-600">Tax estimate</dt>
              <dd class="font-medium text-gray-900">{{ number_format($tax,0,',','.') }} ₫</dd>
            </div>
            <div class="mt-2 border-t border-gray-200 pt-3 flex items-center justify-between">
              <dt class="text-sm font-semibold text-gray-900">Order total</dt>
              <dd class="text-base font-bold text-gray-900">{{ number_format($total,0,',','.') }} ₫</dd>
            </div>
          </dl>

          <div class="mt-5 space-y-3">

            {{-- Nút chính: sang form checkout --}}
            <a href="{{ route('checkout') }}"
               class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
              Thanh toán
            </a>

            {{-- ✅ Thanh toán bằng MoMo (thêm mới) --}}
            <form action="{{ route('momo.pay') }}" method="POST">
              @csrf
              {{-- MomoController đang tự tính từ session, hidden này không bắt buộc nhưng để sẵn cũng được --}}
              <input type="hidden" name="amount" value="{{ $total }}">
              <button type="submit"
                      class="inline-flex w-full items-center justify-center rounded-lg bg-pink-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-pink-600">
                Thanh toán bằng MoMo
              </button>
            </form>

            {{-- PayPal Smart Buttons (nếu bạn dùng song song) --}}
            <div class="rounded-lg border border-dashed border-gray-300 p-3">
              <div id="paypal-button-container" data-local-order-id=""></div>
              @if(empty($ppClient))
                <p class="mt-2 text-xs text-red-600">
                  Thiếu PAYPAL_CLIENT_ID trong .env hoặc chưa clear cache (php artisan optimize:clear).
                </p>
              @endif
            </div>

            <a href="{{ $safeBack }}"
               class="inline-flex w-full items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 hover:border-gray-300 hover:bg-gray-50">
              ← Tiếp tục mua sắm
            </a>

            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Xoá toàn bộ giỏ hàng?')">
              @csrf @method('DELETE')
              <button class="inline-flex w-full items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 hover:border-gray-300">
                Xoá toàn bộ giỏ hàng
              </button>
            </form>
          </div>
        </aside>
      </div>
    @endif

  </div>
</div>

{{-- PayPal SDK + wiring --}}
@if(!empty($ppClient))
  <script src="https://www.paypal.com/sdk/js?client-id={{ $ppClient }}&currency={{ $ppCurrency }}"></script>
  <script>
    (function () {
      const CSRF = '{{ csrf_token() }}';
      const container = document.getElementById('paypal-button-container');

      paypal.Buttons({
        createOrder: () => {
          return fetch('{{ route('paypal.create') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({})
          })
          .then(res => res.json())
          .then(data => {
            if (data && data.id) {
              container.dataset.localOrderId = data.local_order_id || '';
              return data.id;
            }
            throw new Error('Create order failed');
          });
        },
        onApprove: (data) => {
          const localId = container.dataset.localOrderId || null;
          return fetch('{{ route('paypal.capture') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ paypal_order_id: data.orderID, local_order_id: localId })
          })
          .then(res => res.json())
          .then(result => {
            if (result && result.ok && result.redirect) {
              window.location.href = result.redirect;
            } else {
              alert('Thanh toán chưa hoàn tất.');
              console.log(result);
            }
          });
        },
        onError: (err) => {
          console.error('PayPal Buttons error', err);
          alert('Có lỗi khi khởi tạo PayPal.');
        }
      }).render('#paypal-button-container');
    })();
  </script>
@endif
@endsection
