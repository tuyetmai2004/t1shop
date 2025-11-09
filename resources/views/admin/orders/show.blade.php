@extends('admin.layout')
@section('title','Đơn hàng #'.$order->id)
@section('page_title','Đơn hàng #'.$order->id)

@section('actions')
  {{-- Cập nhật trạng thái nhanh --}}
  <form method="post" action="{{ route('admin.orders.update',$order) }}" class="flex items-center gap-2">
    @csrf @method('PATCH')
    @php $labels=[0=>'Chờ xử lý',1=>'Đang xử lý',2=>'Đã giao',3=>'Đã hủy',4=>'Hoàn tiền',5=>'Khác']; @endphp
    <select name="status" class="border rounded px-2 py-1">
      @foreach($labels as $k=>$v)
        <option value="{{ $k }}" @selected($order->status==$k)>{{ $v }}</option>
      @endforeach
    </select>
    <button class="px-3 py-1.5 border rounded bg-gray-900 text-white">Cập nhật</button>
  </form>
@endsection

@section('content')
  <div class="grid md:grid-cols-2 gap-4 mb-6">
    <div class="p-4 bg-white border rounded">
      <div class="font-semibold mb-2">Thông tin đơn</div>
      <div>Mã đơn: <b>#{{ $order->id }}</b></div>
      <div>Ngày tạo: {{ $order->created_at?->format('d/m/Y H:i') }}</div>
      <div>Phương thức: {{ ['COD','Chuyển khoản','PayPal','Momo'][$order->payment_method ?? 0] ?? '—' }}</div>
      <div>Tổng tiền: <b>{{ number_format($subtotal ?? 0,0,',','.') }}₫</b></div>
    </div>
    <div class="p-4 bg-white border rounded">
      <div class="font-semibold mb-2">Khách hàng</div>
      <div>{{ $order->user->name ?? 'Khách' }}</div>
      <div class="text-sm text-gray-600">{{ $order->user->email ?? '' }}</div>
      {{-- Thêm địa chỉ/điện thoại nếu bảng của bạn có --}}
    </div>
  </div>

  <div class="overflow-x-auto bg-white border rounded">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="p-2 text-left">Sản phẩm</th>
          <th class="p-2 text-right">SL</th>
          <th class="p-2 text-right">Đơn giá</th>
          <th class="p-2 text-right">Thành tiền</th>
        </tr>
      </thead>
      <tbody>
        @foreach($order->items as $it)
          <tr class="border-t">
            <td class="p-2">{{ $it->product->name ?? 'Sản phẩm đã xoá' }}</td>
            <td class="p-2 text-right">{{ $it->quantity }}</td>
            <td class="p-2 text-right">{{ number_format($it->price,0,',','.') }}₫</td>
            <td class="p-2 text-right">{{ number_format($it->price * $it->quantity,0,',','.') }}₫</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endsection
