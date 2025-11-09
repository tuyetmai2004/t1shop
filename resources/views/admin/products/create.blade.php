@extends('layouts.app')
@section('title','Thêm sản phẩm — Admin')

@section('content')
<div class="bg-white">
  <div class="mx-auto max-w-4xl px-4 py-8">

    <div class="mb-6 flex items-center justify-between">
      <h1 class="text-xl font-semibold text-gray-900">Thêm sản phẩm</h1>
      <a href="{{ route('admin.products.index') }}"
         class="inline-flex items-center rounded-lg bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-black/80">
        ← Danh sách
      </a>
    </div>

    @php
      // Ở trang create, $product có thể không được truyền vào.
      $product = $product ?? null;
    @endphp

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-5">
      @csrf

      {{-- NAME --}}
      <div>
        <label class="block text-sm font-medium text-gray-700">Tên sản phẩm</label>
        <input name="name" type="text"
               value="{{ old('name', data_get($product,'name','')) }}"
               class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500" />
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
      </div>

      {{-- SLUG (tùy chọn) --}}
      <div>
        <label class="block text-sm font-medium text-gray-700">Slug</label>
        <input name="slug" type="text"
               value="{{ old('slug', data_get($product,'slug','')) }}"
               class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500" />
        @error('slug') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
      </div>

      {{-- CATEGORY --}}
      <div>
        <label class="block text-sm font-medium text-gray-700">Danh mục</label>
        <select name="category_id"
                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
          <option value="">-- Chọn danh mục --</option>
          @foreach(($categories ?? []) as $c)
            @php $cid = data_get($c,'id'); @endphp
            <option value="{{ $cid }}"
              @selected(old('category_id', data_get($product,'category_id')) == $cid)>
              {{ data_get($c,'name','Danh mục') }}
            </option>
          @endforeach
        </select>
        @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
      </div>

      {{-- PRICE --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">Giá</label>
          <input name="price" type="number" min="0" step="1"
                 value="{{ old('price', data_get($product,'price','')) }}"
                 class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500" />
          @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Giá khuyến mãi (tuỳ chọn)</label>
          <input name="promotion_price" type="number" min="0" step="1"
                 value="{{ old('promotion_price', data_get($product,'promotion_price', data_get($product,'sale_price',''))) }}"
                 class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500" />
          @error('promotion_price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
      </div>

      {{-- QUANTITY & FEATURED --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">Số lượng</label>
          <input name="quantity" type="number" min="0" step="1"
                 value="{{ old('quantity', data_get($product,'quantity','')) }}"
                 class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500" />
          @error('quantity') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="flex items-end">
          <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="featured" value="1"
                   @checked(old('featured', (int) data_get($product,'featured',0)) == 1)
                   class="rounded border-gray-300 text-red-600 focus:ring-red-500" />
            <span class="text-sm text-gray-700">Nổi bật (featured)</span>
          </label>
        </div>
      </div>

      {{-- DESCRIPTION --}}
      <div>
        <label class="block text-sm font-medium text-gray-700">Mô tả</label>
        <textarea name="description" rows="5"
                  class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">{{ old('description', data_get($product,'description','')) }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
      </div>

      {{-- IMAGE --}}
      <div>
        <label class="block text-sm font-medium text-gray-700">Ảnh sản phẩm</label>
        <input type="file" name="image" accept="image/*"
               class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500" />
        @if (data_get($product,'image_url'))
          <img src="{{ data_get($product,'image_url') }}" class="mt-2 h-24 rounded" alt="preview">
        @endif
        @error('image') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
      </div>

      <div class="pt-2">
        <button class="inline-flex items-center rounded bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
          Lưu sản phẩm
        </button>
      </div>
    </form>

  </div>
</div>
@endsection
