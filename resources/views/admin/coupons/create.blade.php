{{-- resources/views/admin/coupons/create.blade.php --}}
@extends('admin.layout')

@section('title','Thêm mã giảm giá')
@section('page_title','Thêm mã giảm giá')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-6">

    {{-- Breadcrumb --}}
    <nav class="text-sm mb-4">
        <ol class="flex items-center gap-2 text-slate-500">
            <li><a href="{{ route('admin.dashboard') }}" class="hover:text-slate-700">Bảng điều khiển</a></li>
            <li>/</li>
            <li><a href="{{ route('admin.coupons.index') }}" class="hover:text-slate-700">Mã giảm giá</a></li>
            <li>/</li>
            <li class="text-slate-900 font-medium">Thêm mới</li>
        </ol>
    </nav>

    <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-2xl">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h1 class="text-lg font-semibold text-slate-900">Thêm mã giảm giá</h1>
            <a href="{{ route('admin.coupons.index') }}"
               class="inline-flex items-center gap-2 text-sm px-3 py-2 rounded-xl ring-1 ring-slate-300 hover:bg-slate-50">
                ← Quay lại
            </a>
        </div>

        <div class="p-5">
            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 text-rose-800 px-4 py-3">
                    <div class="font-medium">Không thể lưu</div>
                    <div class="text-sm">Vui lòng kiểm tra lại các trường bên dưới.</div>
                </div>
            @endif

            <form action="{{ route('admin.coupons.store') }}" method="POST" class="space-y-6" novalidate>
                @csrf

                {{-- Hàng 1: Code + Tiêu đề --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="code" :value="'Code *'"/>
                        <x-text-input id="code" name="code" type="text"
                                      class="mt-1 block w-full" :value="old('code')" required autocomplete="off"
                                      placeholder="VD: WELCOME10"/>
                        <x-input-error class="mt-2" :messages="$errors->get('code')" />
                    </div>
                    <div>
                        <x-input-label for="title" :value="'Tiêu đề (tuỳ chọn)'" />
                        <x-text-input id="title" name="title" type="text"
                                      class="mt-1 block w-full" :value="old('title')" autocomplete="off"
                                      placeholder="Chào mừng 10%"/>
                        <x-input-error class="mt-2" :messages="$errors->get('title')" />
                    </div>
                </div>

                {{-- Hàng 2: Loại + Giá trị + Trần (nếu percent) --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <x-input-label for="type" :value="'Loại *'"/>
                        <select id="type" name="type" class="mt-1 block w-full rounded-xl border-slate-300">
                            <option value="percent" @selected(old('type','percent')==='percent')>Phần trăm</option>
                            <option value="fixed"   @selected(old('type')==='fixed')>Cố định (VND)</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('type')" />
                    </div>
                    <div>
                        <x-input-label for="value" :value="'Giá trị *'"/>
                        <x-text-input id="value" name="value" type="number" min="1" step="1"
                                      class="mt-1 block w-full" :value="old('value',10)" required />
                        <p class="mt-1 text-xs text-slate-500" id="value-hint">Nếu phần trăm: nhập 10 = 10%.</p>
                        <x-input-error class="mt-2" :messages="$errors->get('value')" />
                    </div>
                    <div id="cap-wrap">
                        <x-input-label for="max_discount_amount" :value="'Trần giảm (VND)'" />
                        <x-text-input id="max_discount_amount" name="max_discount_amount" type="number" min="1" step="1"
                                      class="mt-1 block w-full" :value="old('max_discount_amount')" />
                        <p class="mt-1 text-xs text-slate-500">Chỉ áp dụng với loại phần trăm.</p>
                        <x-input-error class="mt-2" :messages="$errors->get('max_discount_amount')" />
                    </div>
                </div>

                {{-- Hàng 3: Đơn tối thiểu + Tổng lượt dùng + Lượt/user --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <x-input-label for="min_order_total" :value="'Đơn tối thiểu (VND)'" />
                        <x-text-input id="min_order_total" name="min_order_total" type="number" min="0" step="1"
                                      class="mt-1 block w-full" :value="old('min_order_total')" />
                        <x-input-error class="mt-2" :messages="$errors->get('min_order_total')" />
                    </div>
                    <div>
                        <x-input-label for="usage_limit" :value="'Tổng lượt dùng (để trống = ∞)'" />
                        <x-text-input id="usage_limit" name="usage_limit" type="number" min="1" step="1"
                                      class="mt-1 block w-full" :value="old('usage_limit')" />
                        <x-input-error class="mt-2" :messages="$errors->get('usage_limit')" />
                    </div>
                    <div>
                        <x-input-label for="usage_per_user" :value="'Mỗi user *'" />
                        <x-text-input id="usage_per_user" name="usage_per_user" type="number" min="1" step="1"
                                      class="mt-1 block w-full" :value="old('usage_per_user',1)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('usage_per_user')" />
                    </div>
                </div>

                {{-- Hàng 4: Thời gian + Trạng thái --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <x-input-label for="start_at" :value="'Bắt đầu'" />
                        <input id="start_at" name="start_at" type="datetime-local"
                               class="mt-1 block w-full rounded-xl border-slate-300"
                               value="{{ old('start_at') }}">
                        <x-input-error class="mt-2" :messages="$errors->get('start_at')" />
                    </div>
                    <div>
                        <x-input-label for="end_at" :value="'Kết thúc'" />
                        <input id="end_at" name="end_at" type="datetime-local"
                               class="mt-1 block w-full rounded-xl border-slate-300"
                               value="{{ old('end_at') }}">
                        <x-input-error class="mt-2" :messages="$errors->get('end_at')" />
                    </div>
                    <div class="flex items-end">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="is_active" value="1" class="rounded"
                                   @checked(old('is_active', true))>
                            <span>Kích hoạt ngay</span>
                        </label>
                    </div>
                </div>

                {{-- Mô tả --}}
                <div>
                    <x-input-label for="description" :value="'Mô tả (tuỳ chọn)'" />
                    <textarea id="description" name="description" rows="3" maxlength="2000"
                              class="mt-1 block w-full rounded-xl border-slate-300">{{ old('description') }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-2 pt-2">
                    <x-primary-button class="justify-center">Lưu mã</x-primary-button>
                    <x-secondary-button type="reset" class="justify-center">Nhập lại</x-secondary-button>
                    <a href="{{ route('admin.coupons.index') }}" class="px-4 py-2 rounded-xl text-slate-600 hover:text-slate-800">
                        Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
    const typeEl = document.getElementById('type');
    const capWrap = document.getElementById('cap-wrap');
    function toggleCap(){
        if (!typeEl) return;
        if (typeEl.value === 'percent') {
            capWrap.style.display = '';
        } else {
            capWrap.style.display = 'none';
        }
    }
    typeEl && typeEl.addEventListener('change', toggleCap);
    toggleCap();
})();
</script>
@endpush
