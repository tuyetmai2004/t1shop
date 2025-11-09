{{-- resources/views/admin/coupons/index.blade.php --}}
@extends('admin.layout')

@section('title', 'Mã giảm giá')
@section('page_title', 'Mã giảm giá')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-6">

    {{-- Breadcrumb --}}
    <nav class="text-sm mb-4">
        <ol class="flex items-center gap-2 text-slate-500">
            <li><a href="{{ route('admin.dashboard') }}" class="hover:text-slate-700">Bảng điều khiển</a></li>
            <li>/</li>
            <li class="text-slate-900 font-medium">Mã giảm giá</li>
        </ol>
    </nav>

    <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-2xl">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h1 class="text-lg font-semibold text-slate-900">Danh sách mã giảm giá</h1>

            {{-- Nút thêm mã --}}
            <a href="{{ route('admin.coupons.create') }}"
               class="inline-flex items-center gap-2 text-sm px-3 py-2 rounded-xl bg-slate-900 text-white hover:opacity-90">
                + Thêm mã
            </a>
        </div>

        <div class="p-5 space-y-4">
            {{-- Bộ lọc --}}
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-5 gap-2">
                <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Tìm theo code"
                       class="sm:col-span-2 rounded-xl border-slate-300" />
                <select name="validity" class="rounded-xl border-slate-300">
                    <option value="">-- Hiệu lực --</option>
                    <option value="active"   @selected(($validity ?? '')==='active')>Đang hiệu lực</option>
                    <option value="upcoming" @selected(($validity ?? '')==='upcoming')>Sắp diễn ra</option>
                    <option value="expired"  @selected(($validity ?? '')==='expired')>Hết hạn</option>
                </select>
                <select name="status" class="rounded-xl border-slate-300">
                    <option value="">-- Trạng thái --</option>
                    <option value="on"  @selected(($status ?? '')==='on')>Bật</option>
                    <option value="off" @selected(($status ?? '')==='off')>Tắt</option>
                </select>
                <select name="per_page" class="rounded-xl border-slate-300">
                    @foreach([10,25,50,100] as $n)
                        <option value="{{ $n }}" @selected(($perPage ?? 10)==$n)>{{ $n }}/trang</option>
                    @endforeach
                </select>
                <div class="sm:col-span-5 flex gap-2">
                    <button class="px-3 py-2 rounded-xl bg-slate-900 text-white text-sm">Lọc</button>
                    <a href="{{ route('admin.coupons.index') }}" class="px-3 py-2 text-sm rounded-xl ring-1 ring-slate-300">Xóa lọc</a>
                </div>
            </form>

            {{-- Bảng danh sách --}}
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-slate-600">
                            <th class="text-left px-3 py-2">Code</th>
                            <th class="text-left px-3 py-2">Loại</th>
                            <th class="text-left px-3 py-2">Giá trị</th>
                            <th class="text-left px-3 py-2">Thời gian</th>
                            <th class="text-left px-3 py-2">Lượt dùng</th>
                            <th class="text-left px-3 py-2">Trạng thái</th>
                            <th class="text-right px-3 py-2">Xem</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($codes as $c)
                            @php
                                $inWindow = $c->is_in_time_window ?? false;
                                $valid = $c->is_currently_valid ?? false;
                            @endphp
                            <tr>
                                <td class="px-3 py-2 font-semibold">
                                    {{ $c->code }}
                                    @if(!empty($c->title))
                                        <div class="text-xs text-slate-500">{{ $c->title }}</div>
                                    @endif
                                </td>
                                <td class="px-3 py-2">{{ $c->type ?? '—' }}</td>
                                <td class="px-3 py-2">
                                    @if(($c->type ?? 'percent') === 'percent')
                                        {{ (int)($c->value ?? 0) }}%
                                        @if(!empty($c->max_discount_amount))
                                            <span class="text-xs text-slate-500">(tối đa {{ number_format($c->max_discount_amount) }}đ)</span>
                                        @endif
                                    @else
                                        {{ number_format((int)($c->value ?? 0)) }}đ
                                    @endif
                                </td>
                                <td class="px-3 py-2 text-xs">
                                    {{ optional($c->start_at)->format('d/m/Y H:i') ?? '–' }}
                                    →
                                    {{ optional($c->end_at)->format('d/m/Y H:i') ?? '–' }}
                                </td>
                                <td class="px-3 py-2">
                                    {{ $c->total_used ?? 0 }} /
                                    {{ $c->usage_limit ?? '∞' }}
                                </td>
                                <td class="px-3 py-2">
                                    @if(!(bool)($c->is_active ?? 1))
                                        <span class="px-2 py-1 rounded bg-slate-100 text-slate-700 text-xs">Tắt</span>
                                    @elseif(!$inWindow)
                                        <span class="px-2 py-1 rounded bg-amber-100 text-amber-800 text-xs">Chưa/Đã hết hạn</span>
                                    @elseif($valid)
                                        <span class="px-2 py-1 rounded bg-emerald-100 text-emerald-800 text-xs">Hợp lệ</span>
                                    @else
                                        <span class="px-2 py-1 rounded bg-rose-100 text-rose-800 text-xs">Hết lượt</span>
                                    @endif
                                </td>
                                <td class="px-3 py-2 text-right">
                                    <a href="{{ route('admin.coupons.show', $c) }}" class="text-indigo-600 hover:underline">Chi tiết →</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-3 py-6 text-center text-slate-500">Không có mã nào</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Phân trang --}}
            <div>
                {{ $codes->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
