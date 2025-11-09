@component('mail::message')
# Cảm ơn bạn đã đặt hàng!

**Mã đơn:** #{{ $order->id }}
**Ngày:** {{ $order->created_at->format('d/m/Y H:i') }}
**Tổng tiền:** {{ number_format($order->total_amount, 0, ',', '.') }} ₫
**Trạng thái:** {{ $order->readable_status ?? 'Pending' }}

@component('mail::panel')
@foreach($items as $it)
- {{ $it->product->name }} × {{ $it->quantity }} — {{ number_format($it->price,0,',','.') }} ₫
@endforeach
@endcomponent

Bạn sẽ nhận được thông báo khi đơn hàng chuyển sang trạng thái giao hàng.

@component('mail::button', ['url' => route('orders.show', $order)])
Xem đơn hàng
@endcomponent

Thân,
**T1Shop**
@endcomponent
