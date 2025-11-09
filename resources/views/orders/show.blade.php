{{-- resources/views/orders/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Chi tiết đơn #'.$order->id)

@section('content')
<div class="bg-white">
  <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    @php
      $details = isset($details)
        ? $details
        : ($order->relationLoaded('items') ? $order->items : $order->items()->with('product')->get());

      $statusText  = method_exists($order,'getStatusLabelAttribute') ? ($order->status_label ?? '') : (string)($order->status ?? '');
      $payText     = method_exists($order,'getPaymentLabelAttribute') ? ($order->payment_label ?? '') : (string)($order->payment_method ?? '');
      $totalAmount = (float) ($order->total_amount ?? 0);

      $user      = auth()->user();
      $isOwner   = $user && $order->user_id === $user->id;
      $isAdmin   = $user && (method_exists($user,'isAdmin') ? $user->isAdmin() : (bool)($user->is_admin ?? false));
      $isPending = (int)$order->status === \App\Models\Order::STATUS_PENDING;
      $canCancel = $isPending && ($isOwner || $isAdmin);
    @endphp

    {{-- style sao cho form đánh giá (dùng 1 lần ở đầu file) --}}
    <style>
      .rating { display:inline-flex; flex-direction:row-reverse; gap:.25rem }
      .rating > input { display:none }
      .rating > label { font-size:1.25rem; cursor:pointer }
      .rating > label::before { content:"★"; }
      .rating > label { color:#d1d5db }               /* gray-300 */
      .rating > input:checked ~ label { color:#f59e0b } /* amber-500 */
      .rating > label:hover, .rating > label:hover ~ label { color:#f59e0b }
    </style>

    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <h1 class="text-2xl font-semibold text-gray-900">Đơn hàng #{{ $order->id }}</h1>

      <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('orders.mine') }}"
           class="inline-flex items-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 hover:border-gray-300 hover:bg-gray-50">
          ← Đơn của tôi
        </a>

        @if($canCancel)
          <form action="{{ route('orders.cancel', $order) }}" method="POST"
                onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn này?');">
            @csrf
            @method('PATCH')
            <button type="submit"
                    class="inline-flex items-center rounded-lg border border-red-200 bg-white px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50 hover:border-red-300">
              Hủy đơn
            </button>
          </form>
        @endif

        <a href="{{ route('home') }}"
           class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
          Tiếp tục mua sắm
        </a>
      </div>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

      {{-- Tóm tắt đơn --}}
      <aside class="rounded-2xl border border-gray-200 bg-gray-50 p-5 lg:order-last">
        <h2 class="text-sm font-semibold text-gray-900">Tóm tắt</h2>
        <dl class="mt-4 space-y-3 text-sm">
          <div class="flex items-center justify-between">
            <dt class="text-gray-600">Mã đơn</dt>
            <dd class="font-medium text-gray-900">#{{ $order->id }}</dd>
          </div>
          <div class="flex items-center justify-between">
            <dt class="text-gray-600">Ngày đặt</dt>
            <dd class="font-medium text-gray-900">
              {{ optional($order->order_date)->format('d/m/Y H:i') ?: '—' }}
            </dd>
          </div>
          <div class="flex items-center justify-between">
            <dt class="text-gray-600">Trạng thái</dt>
            <dd class="font-medium text-gray-900">{{ $statusText }}</dd>
          </div>
          <div class="flex items-center justify-between">
            <dt class="text-gray-600">Thanh toán</dt>
            <dd class="font-medium text-gray-900">{{ $payText }}</dd>
          </div>
          <div class="mt-2 border-t border-gray-200 pt-3 flex items-center justify-between">
            <dt class="text-sm font-semibold text-gray-900">Tổng tiền</dt>
            <dd class="text-base font-bold text-gray-900">
              {{ number_format($totalAmount, 0, ',', '.') }} ₫
            </dd>
          </div>
        </dl>
      </aside>

      {{-- Danh sách sản phẩm --}}
      <section class="lg:col-span-2">
        <div class="rounded-2xl border border-gray-200 bg-white">
          <div class="border-b border-gray-200 p-5">
            <h2 class="text-sm font-semibold text-gray-900">Sản phẩm trong đơn</h2>
          </div>

          @if($details->isEmpty())
            <div class="p-6 text-sm text-gray-600">Đơn hàng chưa có chi tiết.</div>
          @else
            <div class="divide-y divide-gray-200">
              @foreach($details as $d)
                @php
                  $qty   = (int) ($d->qty ?? $d->quantity ?? 0);
                  $price = (float) ($d->price ?? 0);
                  $line  = (float) ($d->line_total ?? ($price * $qty));

                  $product = $d->relationLoaded('product')
                    ? $d->product
                    : (method_exists($d,'product') ? $d->product()->first() : null);

                  $name = $product->name ?? $d->name ?? ('Sản phẩm #'.$d->product_id);
                  $slug = $product->slug ?? null;
                  $url  = $product ? route('products.show', $slug ?? $product->id) : '#';
                  $img  = $product->image_url ?? $product->image ?? asset('images/no-image.png');

                  // trạng thái đã giao
                  $delivered = method_exists($order,'isDelivered') ? $order->isDelivered()
                                : ((int)$order->status === \App\Models\Order::STATUS_DELIVERED);
                @endphp

                <div class="p-5">
                  <div class="flex items-start gap-5">
                    <a href="{{ $url }}" class="block h-20 w-20 flex-shrink-0 overflow-hidden rounded-lg bg-gray-100 ring-1 ring-gray-200">
                      <img src="{{ $img }}" class="h-full w-full object-cover" alt="{{ $name }}">
                    </a>

                    <div class="min-w-0 flex-1">
                      <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                          <a href="{{ $url }}" class="line-clamp-2 text-sm font-medium text-gray-900 hover:underline">
                            {{ $name }}
                          </a>

                          <div class="mt-1 text-xs text-gray-600">
                            Số lượng:
                            <span class="font-semibold text-gray-900">{{ $qty }}</span>
                          </div>

                          <div class="mt-1 text-sm font-medium text-gray-900">
                            {{ number_format($price, 0, ',', '.') }} ₫
                          </div>

                          {{-- FORM ĐÁNH GIÁ: hiện khi đơn đã giao & user đủ quyền theo Policy --}}
                          @if($product && $delivered)
                            @can('create', [\App\Models\Review::class, $product])
                              <details class="mt-3">
                                <summary class="cursor-pointer inline-block px-3 py-1 bg-indigo-600 text-white rounded text-xs sm:text-sm">
                                  Đánh giá sản phẩm
                                </summary>

                                <form method="POST" action="{{ route('products.reviews.store', $product) }}"
                                      class="mt-3 space-y-2 bg-gray-50 p-3 rounded border">
                                  @csrf
                                  <input type="hidden" name="order_id" value="{{ $order->id }}">

                                  <label class="block text-sm mb-1">Chấm sao</label>
                                  <div class="rating">
                                    @for($i=5;$i>=1;$i--)
                                      <input type="radio" id="star{{$product->id}}-{{$i}}" name="rating"
                                             value="{{$i}}" {{ $i===5 ? 'checked' : '' }}>
                                      <label for="star{{$product->id}}-{{$i}}"></label>
                                    @endfor
                                  </div>

                                  <input type="text" name="title" placeholder="Tiêu đề (không bắt buộc)"
                                         class="w-full border rounded p-2">

                                  <textarea name="body" rows="3"
                                            placeholder="Cảm nhận của bạn (không bắt buộc)"
                                            class="w-full border rounded p-2"></textarea>

                                  <button class="px-3 py-1 bg-green-600 text-white rounded text-sm">
                                    Gửi đánh giá
                                  </button>
                                </form>
                              </details>
                            @elsecan('create', [\App\Models\Review::class, $product])
                              {{-- fallback không cần --}}
                            @else
                              {{-- đã đánh giá hoặc chưa đủ điều kiện --}}
                              <div class="mt-2 text-xs text-gray-500">Bạn đã đánh giá hoặc chưa đủ điều kiện.</div>
                            @endcan
                          @endif
                          {{-- /FORM ĐÁNH GIÁ --}}
                        </div>

                        <div class="min-w-[110px] text-right font-semibold text-gray-900">
                          {{ number_format($line, 0, ',', '.') }} ₫
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          @endif
        </div>
      </section>

    </div>

  </div>
</div>
@endsection
