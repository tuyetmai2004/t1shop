<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Xin chào, {{ $user->name }} 👋
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Flash message --}}
            @if(session('ok'))
                <div class="bg-green-100 border border-green-200 text-green-800 px-4 py-3 rounded">
                    {{ session('ok') }}
                </div>
            @endif

            {{-- Quick actions --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="font-semibold mb-4">Tác vụ nhanh</h3>
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                        <a href="{{ route('products.index') }}"
                           class="px-4 py-3 rounded border text-center hover:bg-gray-50">🛍️ Shop</a>
                        <a href="{{ route('orders.mine') }}"
                           class="px-4 py-3 rounded border text-center hover:bg-gray-50">📦 Đơn của tôi</a>
                        <a href="{{ route('cart.index') }}"
                           class="px-4 py-3 rounded border text-center hover:bg-gray-50">🛒 Giỏ hàng</a>
                        <a href="{{ route('profile.edit') }}"
                           class="px-4 py-3 rounded border text-center hover:bg-gray-50">👤 Thông tin</a>
                        <form method="POST" action="{{ route('logout') }}" class="text-center">
                            @csrf
                            <button class="w-full px-4 py-3 rounded border hover:bg-gray-50">⎋ Đăng xuất</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Recent orders --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold">Đơn hàng gần đây</h3>
                        <a href="{{ route('orders.mine') }}" class="text-sm text-blue-600 hover:underline">Xem tất cả</a>
                    </div>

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

                    @if($orders->isEmpty())
                        <p class="text-gray-600">Bạn chưa có đơn hàng nào.</p>
                    @else
                        <div class="overflow-x-auto border rounded">
                            <table class="min-w-full text-sm">
                                <thead class="bg-gray-50">
                                    <tr class="text-left text-gray-700">
                                        <th class="p-2">Mã đơn</th>
                                        <th class="p-2">Ngày tạo</th>
                                        <th class="p-2">Trạng thái</th>
                                        <th class="p-2 text-right">Tổng tiền</th>
                                        <th class="p-2 text-right"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($orders as $o)
                                    <tr class="border-t hover:bg-gray-50">
                                        <td class="p-2">#{{ $o->id }}</td>
                                        <td class="p-2 text-gray-600">{{ $o->created_at?->format('d/m/Y H:i') }}</td>
                                        <td class="p-2">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs border {{ $badge[$o->status] ?? 'bg-gray-50 text-gray-700 border-gray-200' }}">
                                              {{ $labels[$o->status] ?? $o->status }}
                                            </span>
                                        </td>
                                        <td class="p-2 text-right tabular-nums">
                                            {{ number_format((float)($o->total_amount ?? 0),0,',','.') }}₫
                                        </td>
                                        <td class="p-2 text-right">
                                            <a href="{{ route('orders.show',$o) }}"
                                               class="px-3 py-1.5 border rounded hover:bg-gray-100">Chi tiết</a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Account summary --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="font-semibold mb-2">Tổng quan tài khoản</h3>
                    <ul class="text-sm text-gray-700 space-y-1">
                        <li><b>Tên:</b> {{ $user->name }}</li>
                        <li><b>Email:</b> {{ $user->email }}</li>
                        <li><b>Đã xác thực:</b> {{ $user->hasVerifiedEmail() ? 'Có' : 'Chưa' }}</li>
                        {{-- Thêm địa chỉ/số điện thoại nếu DB có cột tương ứng --}}
                    </ul>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
