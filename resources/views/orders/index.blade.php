{{-- resources/views/orders/index.blade.php --}}
@extends('layouts.app')
@section('title','Đơn của tôi')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
  <h1 class="mb-6 text-2xl font-semibold text-gray-900">Đơn của tôi</h1>

  @if($orders->isEmpty())
    <div class="rounded-lg border border-gray-200 bg-white p-6 text-sm text-gray-600">
      Bạn chưa có đơn hàng nào.
      <a class="text-indigo-600 hover:underline" href="{{ route('home') }}">Tiếp tục mua sắm →</a>
    </div>
  @else
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">
      <table class="min-w-full divide-y divide-gray-200 text-sm">
        <thead class="bg-gray-50">
          <tr class="text-left text-gray-700">
            <th class="px-4 py-2">Mã đơn</th>
            <th class="px-4 py-2">Ngày đặt</th>
            <th class="px-4 py-2">Trạng thái</th>
            <th class="px-4 py-2 text-right">Tổng tiền</th>
            <th class="px-4 py-2"></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          @foreach($orders as $o)
            <tr>
              <td class="px-4 py-2 font-medium text-gray-900">#{{ $o->id }}</td>
              <td class="px-4 py-2">{{ optional($o->order_date)->format('d/m/Y H:i') ?: '—' }}</td>
              <td class="px-4 py-2">
                {{ method_exists($o, 'getStatusLabelAttribute') ? $o->status_label : $o->status }}
              </td>
              <td class="px-4 py-2 text-right">
                {{ number_format((int)$o->total_amount, 0, ',', '.') }} ₫
              </td>
              <td class="px-4 py-2 text-right">
                <a href="{{ route('orders.show', $o) }}"
                   class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-700">
                  Xem chi tiết
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      {{ $orders->links() }}
    </div>
  @endif
</div>
@endsection
