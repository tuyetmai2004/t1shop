{{-- resources/views/admin/coupons/show.blade.php --}}
@extends('admin.layout')

@section('title','Mã: '.$code->code)
@section('page_title','Mã: '.$code->code)

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-6">

    {{-- Breadcrumb --}}
    <nav class="text-sm mb-4">
        <ol class="flex items-center gap-2 text-slate-500">
            <li><a href="{{ route('admin.dashboard') }}" class="hover:text-slate-700">Bảng điều khiển</a></li>
            <li>/</li>
            <li><a href="{{ route('admin.coupons.index') }}" class="hover:text-slate-700">Mã giảm giá</a></li>
            <li>/</li>
            <li class="text-slate-900 font-medium">Mã: {{ $code->code }}</li>
        </ol>
    </nav>

    <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-2xl">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h1 class="text-lg font-semibold text-slate-900">Chi tiết mã: {{ $code->code }}</h1>
            <a href="{{ route('admin.coupons.index') }}"
               class="inline-flex items-center gap-2 text-sm px-3 py-2 rounded-xl ring-1 ring-slate-300 hover:bg-slate-50">
                ← Danh sách
            </a>
        </div>

        <div class="p-5 grid grid-cols-1 lg:grid-cols-3 gap-4">
            {{-- Thông tin chính --}}
            <div class="lg:col-span-2 space-y-3">

                <div class="rounded-xl border p-4">
                    <div class="font-medium mb-3">Thông tin</div>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-sm">
                        <dt>Code</dt>
                        <dd class="font-semibold">{{ $code->code }}</dd>

                        <dt>Tiêu đề</dt>
                        <dd>{{ $code->title ?? '—' }}</dd>

                        <dt>Loại</dt>
                        <dd>{{ $code->type ?? '—' }}</dd>

                        <dt>Giá trị</dt>
                        <dd>
                            @if(($code->type ?? 'percent') === 'percent')
                                {{ (int)($code->value ?? 0) }}%
                                @if(!empty($code->max_discount_amount))
                                    (tối đa {{ number_format($code->max_discount_amount) }}đ)
                                @endif
                            @else
                                {{ number_format((int)($code->value ?? 0)) }}đ
                            @endif
                        </dd>

                        <dt>Đơn tối thiểu</dt>
                        <dd>{{ !empty($code->min_order_total) ? number_format($code->min_order_total).'đ' : '—' }}</dd>

                        <dt>Hiệu lực</dt>
                        <dd>
                            {{ optional($code->start_at)->format('d/m/Y H:i') ?? '—' }}
                            →
                            {{ optional($code->end_at)->format('d/m/Y H:i') ?? '—' }}
                        </dd>

                        <dt>Trạng thái</dt>
                        <dd>
                            @php
                                $active = (bool)($code->is_active ?? 1);
                                $inWindow = $code->is_in_time_window ?? false;
                                $valid = $code->is_currently_valid ?? false;
                            @endphp
                            @if(!$active) Tắt
                            @elseif(!$inWindow) Chưa/Đã hết hạn
                            @elseif($valid) Hợp lệ
                            @else Hết lượt
                            @endif
                        </dd>

                        <dt>Lượt dùng</dt>
                        <dd>
                            {{ $code->total_used ?? 0 }} /
                            {{ $code->usage_limit ?? '∞' }}
                            (mỗi user: {{ $code->usage_per_user ?? 1 }})
                        </dd>

                        <dt>Mô tả</dt>
                        <dd>{{ $code->description ?? '—' }}</dd>
                    </dl>
                </div>

                {{-- Lịch sử áp dụng --}}
                <div class="rounded-xl border p-4">
                    <div class="font-medium mb-3">Lịch sử áp dụng (20 gần nhất)</div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="bg-slate-50 text-slate-600">
                                    <th class="text-left px-3 py-2">Thời gian</th>
                                    <th class="text-left px-3 py-2">User</th>
                                    <th class="text-left px-3 py-2">Order</th>
                                    <th class="text-right px-3 py-2">Giảm</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse($code->redemptions as $r)
                                    <tr>
                                        <td class="px-3 py-2">{{ $r->redeemed_at?->format('d/m/Y H:i') }}</td>
                                        <td class="px-3 py-2">
                                            {{ $r->user?->name ?? '—' }}
                                            @if(!empty($r->ip))
                                                <div class="text-xs text-slate-500">{{ $r->ip }}</div>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2">#{{ $r->order_id ?? '—' }}</td>
                                        <td class="px-3 py-2 text-right">{{ number_format((int)($r->amount_discounted ?? 0)) }}đ</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-3 py-6 text-center text-slate-500">Chưa có lượt dùng</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            {{-- Tóm tắt nhanh --}}
            <div class="space-y-3">
                <div class="rounded-xl border p-4">
                    <div class="font-medium mb-2">Tóm tắt</div>
                    <ul class="text-sm space-y-1">
                        <li>Hợp lệ hiện tại:
                            <strong>{{ ($code->is_currently_valid ?? false) ? 'Có' : 'Không' }}</strong>
                        </li>
                        <li>Còn lượt:
                            <strong>
                                {{ ($code->remaining_uses ?? null) === null ? '∞' : max(0, (int)$code->remaining_uses) }}
                            </strong>
                        </li>
                        <li>Bật/Tắt:
                            <strong>{{ (bool)($code->is_active ?? 1) ? 'Bật' : 'Tắt' }}</strong>
                        </li>
                        <li>Start:
                            {{ optional($code->start_at)->format('d/m/Y H:i') ?? '—' }}
                        </li>
                        <li>End:
                            {{ optional($code->end_at)->format('d/m/Y H:i') ?? '—' }}
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
