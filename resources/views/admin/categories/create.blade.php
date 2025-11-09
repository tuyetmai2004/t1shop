{{-- resources/views/admin/categories/create.blade.php --}}
@extends('admin.layout')

@section('title', 'Thêm danh mục')
@section('page_title', 'Thêm danh mục')

@section('content')
{{-- Nếu CHƯA có <x-container>, dùng <div> thường --}}
<div class="px-4 sm:px-6 lg:px-8 py-6">
    <nav class="text-sm mb-4">
        <ol class="flex items-center gap-2 text-slate-500">
            <li><a href="{{ route('admin.dashboard') }}" class="hover:text-slate-700">Bảng điều khiển</a></li>
            <li>/</li>
            <li><a href="{{ route('admin.categories.index') }}" class="hover:text-slate-700">Danh mục</a></li>
            <li>/</li>
            <li class="text-slate-900 font-medium">Thêm mới</li>
        </ol>
    </nav>

    <div class="bg-white shadow-sm ring-1 ring-slate-200 rounded-2xl">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h1 class="text-lg font-semibold text-slate-900">Thêm danh mục</h1>
            <a href="{{ route('admin.categories.index') }}"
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

            <form id="category-form" action="{{ route('admin.categories.store') }}" method="POST" class="space-y-6" novalidate>
                @csrf

                {{-- Tên --}}
                <div>
                    <x-input-label for="name" :value="'Tên danh mục *'"/>
                    <x-text-input id="name" name="name" type="text" maxlength="255"
                        @class([
                            'mt-1 block w-full',
                            'ring-1 ring-rose-400 focus:ring-rose-500' => $errors->has('name'),
                        ])
                        :value="old('name')" required autofocus autocomplete="off"
                        aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                        placeholder="Ví dụ: Jersey, Hoodie, Phụ kiện…"/>
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    @if(!$errors->has('name'))
                        <p class="mt-1 text-xs text-slate-500">Tên rõ ràng, tối đa 255 ký tự.</p>
                    @endif
                </div>

                {{-- Slug --}}
                <div>
                    <x-input-label for="slug" :value="'Slug (tùy chọn)'" />
                    <div class="mt-1 grid grid-cols-1 sm:grid-cols-[auto,1fr,auto] gap-2">
                        <div class="hidden sm:flex items-center px-3 rounded-xl bg-slate-50 ring-1 ring-slate-200 text-slate-500 text-sm">
                            /categories/
                        </div>
                        <x-text-input id="slug" name="slug" type="text" maxlength="255"
                            @class([
                                'block w-full',
                                'ring-1 ring-rose-400 focus:ring-rose-500' => $errors->has('slug'),
                            ])
                            :value="old('slug')" autocomplete="off"
                            aria-invalid="{{ $errors->has('slug') ? 'true' : 'false' }}"
                            placeholder="se-tu-tao-neu-de-trong" />
                        <x-secondary-button type="button" id="btn-generate-slug" class="justify-center">
                            Tạo từ tên
                        </x-secondary-button>
                    </div>
                    <x-input-error class="mt-2" :messages="$errors->get('slug')" />
                    @if(!$errors->has('slug'))
                        <p class="mt-1 text-xs text-slate-500">Chỉ gồm chữ, số và dấu gạch ngang “-”.</p>
                    @endif
                </div>

                {{-- Mô tả --}}
                <div>
                    <div class="flex items-baseline justify-between">
                        <x-input-label for="description" :value="'Mô tả'"/>
                        <span class="text-xs text-slate-500"><span id="desc-count">0</span>/2000</span>
                    </div>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        maxlength="2000"
                        @class([
                            'mt-1 block w-full rounded-xl shadow-sm focus:ring-2',
                            'border-rose-400 focus:ring-rose-500 focus:border-rose-500' => $errors->has('description'),
                            'border-slate-300 focus:ring-indigo-500 focus:border-indigo-500' => ! $errors->has('description'),
                        ])
                        aria-invalid="{{ $errors->has('description') ? 'true' : 'false' }}"
                        placeholder="Mô tả ngắn về danh mục (tối đa 2000 ký tự)"
                    >{{ old('description') }}</textarea>

                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                    @if(!$errors->has('description'))
                        <p class="mt-1 text-xs text-slate-500">Giúp SEO & người dùng hiểu nội dung danh mục.</p>
                    @endif
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-2 pt-2">
                    <x-primary-button id="btn-submit" class="justify-center">Lưu danh mục</x-primary-button>
                    <x-secondary-button type="reset" class="justify-center">Nhập lại</x-secondary-button>
                    <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 rounded-xl text-slate-600 hover:text-slate-800">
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
    function slugify(s) {
        return String(s || '')
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .trim()
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
    }
    (function(){
        const form     = document.getElementById('category-form');
        const nameEl   = document.getElementById('name');
        const slugEl   = document.getElementById('slug');
        const btnGen   = document.getElementById('btn-generate-slug');
        const descEl   = document.getElementById('description');
        const counterEl= document.getElementById('desc-count');
        const btnSubmit= document.getElementById('btn-submit');

        function updateCount(){ counterEl.textContent = (descEl.value || '').length; }
        descEl.addEventListener('input', updateCount); updateCount();

        let userTypedSlug = (slugEl.value || '').trim().length > 0;
        slugEl.addEventListener('input', () => userTypedSlug = slugEl.value.trim().length > 0);
        nameEl.addEventListener('input', () => { if (!userTypedSlug) slugEl.value = slugify(nameEl.value); });
        btnGen.addEventListener('click', () => {
            slugEl.value = slugify(slugEl.value || nameEl.value);
            userTypedSlug = slugEl.value.length > 0;
        });

        form.addEventListener('submit', () => {
            btnSubmit.setAttribute('disabled', 'disabled');
            btnSubmit.classList.add('opacity-70','pointer-events-none');
        });
    })();
</script>
@endpush
