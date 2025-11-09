{{-- resources/views/admin/orders/index.blade.php --}}
@extends('admin.layout') {{-- đổi thành 'layouts.admin' nếu layout ở /views/layouts/admin.blade.php --}}
@section('title','Đơn hàng')
@section('page_title','Đơn hàng')

{{-- Ô tìm kiếm trên header (khớp layout) --}}
@section('header_search')
  <form method="get" class="flex flex-wrap items-center gap-2">
    <input name="q" value="{{ $q ?? request('q') }}" placeholder="Tìm ID / tên / email…"
           class="border rounded-md px-3 py-1.5 w-64 focus:outline-none focus:ring-2 focus:ring-gray-300">

    @php
      $labelsSelect = [ ''=>'Tất cả', 0=>'Chờ xử lý', 1=>'Đang xử lý', 2=>'Đã giao', 3=>'Đã hủy', 4=>'Hoàn tiền', 5=>'Khác' ];
    @endphp
    <select name="status" class="border rounded-md px-3 py-1.5">
      @foreach($labelsSelect as $k=>$v)
        <option value="{{ $k }}" @selected((string)($status ?? '') === (string)$k)>{{ $v }}</option>
      @endforeach
    </select>

    <select name="per" class="border rounded-md px-3 py-1.5">
      @foreach([10,20,30,50,100] as $n)
        <option value="{{ $n }}" @selected((int)($per ?? 20)===$n)>{{ $n }}/trang</option>
      @endforeach
    </select>

    <button class="px-3 py-1.5 border rounded-md">Lọc</button>

    @if(request()->hasAny(['q','status','per']))
      <a href="{{ route('admin.orders.index') }}" class="px-3 py-1.5 text-sm underline">Xoá lọc</a>
    @endif
  </form>
@endsection

@section('content')
  <div class="overflow-x-auto bg-white border rounded">
    <table class="min-w-full text-sm table-fixed">
      <colgroup>
        <col class="w-20">     {{-- # --}}
        <col>                  {{-- Khách hàng --}}
        <col class="w-36">     {{-- Tổng tiền --}}
        <col class="w-40">     {{-- Trạng thái --}}
        <col class="w-40">     {{-- Ngày tạo --}}
        <col class="w-[18rem]"> {{-- Thao tác --}}
        <col class="w-28">     {{-- Xem --}}
      </colgroup>

      <thead class="bg-gray-50">
        <tr class="text-left text-gray-700">
          <th class="p-2">#</th>
          <th class="p-2">Khách hàng</th>
          <th class="p-2">Tổng tiền</th>
          <th class="p-2">Trạng thái</th>
          <th class="p-2">Ngày tạo</th>
          <th class="p-2 text-right">Thao tác</th>
          <th class="p-2 text-right">Xem</th>
        </tr>
      </thead>

      <tbody>
        @php
          $labels = [0=>'Chờ xử lý',1=>'Đang xử lý',2=>'Đã giao',3=>'Đã hủy',4=>'Hoàn tiền',5=>'Khác'];
          $badge  = [
            0=>'bg-amber-50 text-amber-700 border-amber-200',
            1=>'bg-blue-50 text-blue-700 border-blue-200',
            2=>'bg-emerald-50 text-emerald-700 border-emerald-200',
            3=>'bg-rose-50 text-rose-700 border-rose-200',
            4=>'bg-purple-50 text-purple-700 border-purple-200',
            5=>'bg-gray-50 text-gray-700 border-gray-200',
          ];
        @endphp

        @forelse($orders as $o)
          <tr class="border-t hover:bg-gray-50">
            <td class="p-2">#{{ $o->id }}</td>
            <td class="p-2">
              <div class="font-medium truncate">{{ $o->user->name ?? 'Khách' }}</div>
              <div class="text-xs text-gray-500 truncate">{{ $o->user->email ?? '' }}</div>
            </td>
            <td class="p-2 tabular-nums">{{ number_format((float)($o->total_amount ?? 0), 0, ',', '.') }}₫</td>
            <td class="p-2">
              <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs border
                           {{ $badge[$o->status] ?? 'bg-gray-50 text-gray-700 border-gray-200' }}">
                {{ $labels[$o->status] ?? $o->status }}
              </span>
            </td>
            <td class="p-2 text-gray-600">{{ optional($o->created_at)->format('d/m/Y H:i') }}</td>

            {{-- THAO TÁC --}}
            <td class="p-2">
              <div class="flex flex-wrap gap-2 justify-end">

                @if($o->status === \App\Models\Order::STATUS_PENDING) {{-- Chờ xử lý --}}
                  {{-- Duyệt --}}
                  <form method="POST" action="{{ route('admin.orders.update', $o) }}" class="inline">
                    @csrf @method('PATCH')
                    <input type="hidden" name="action" value="confirm">
                    <button class="px-3 py-1.5 text-xs rounded-md bg-slate-50 text-slate-700 ring-1 ring-slate-200 hover:bg-slate-100">
                      Duyệt
                    </button>
                  </form>
                  {{-- Hủy --}}
                  <form method="POST" action="{{ route('admin.orders.update', $o) }}" class="inline"
                        onsubmit="return confirm('Hủy đơn này?')">
                    @csrf @method('PATCH')
                    <input type="hidden" name="action" value="cancel">
                    <button class="px-3 py-1.5 text-xs rounded-md bg-rose-50 text-rose-700 ring-1 ring-rose-200 hover:bg-rose-100">
                      Hủy
                    </button>
                  </form>

                @elseif($o->status === \App\Models\Order::STATUS_PROCESSING) {{-- Đang xử lý --}}
                  {{-- Đã giao / Hoàn tất --}}
                  <form method="POST" action="{{ route('admin.orders.update', $o) }}" class="inline">
                    @csrf @method('PATCH')
                    <input type="hidden" name="action" value="done">
                    <button class="px-3 py-1.5 text-xs rounded-md bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200 hover:bg-emerald-100">
                      Đã giao
                    </button>
                  </form>
                  {{-- Hủy --}}
                  <form method="POST" action="{{ route('admin.orders.update', $o) }}" class="inline"
                        onsubmit="return confirm('Hủy đơn này?')">
                    @csrf @method('PATCH')
                    <input type="hidden" name="action" value="cancel">
                    <button class="px-3 py-1.5 text-xs rounded-md bg-rose-50 text-rose-700 ring-1 ring-rose-200 hover:bg-rose-100">
                      Hủy
                    </button>
                  </form>

                @elseif($o->status === \App\Models\Order::STATUS_DELIVERED) {{-- Đã giao --}}
                  {{-- Hoàn tiền --}}
                  <form method="POST" action="{{ route('admin.orders.update', $o) }}" class="inline"
                        onsubmit="return confirm('Xác nhận hoàn tiền đơn này?')">
                    @csrf @method('PATCH')
                    <input type="hidden" name="action" value="refund">
                    <button class="px-3 py-1.5 text-xs rounded-md bg-purple-50 text-purple-700 ring-1 ring-purple-200 hover:bg-purple-100">
                      Hoàn tiền
                    </button>
                  </form>
                @endif

              </div>
            </td>

            {{-- CHI TIẾT --}}
            <td class="p-2 text-right">
              <a href="{{ route('admin.orders.show',$o) }}"
                 class="px-2 py-1 border rounded hover:bg-gray-100">Chi tiết</a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="p-6 text-center text-gray-500">Chưa có đơn hàng.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">
    {{ $orders->onEachSide(1)->links() }}
  </div>
@endsection
