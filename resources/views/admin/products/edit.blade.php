{{-- resources/views/admin/products/edit.blade.php --}}
@extends('admin.layout')
@section('title','Sửa sản phẩm #'.$product->id)
@section('page_title','Sửa sản phẩm')

@section('content')
  @if(session('ok'))
    <div class="mb-4 p-3 rounded bg-green-100 border border-green-200">{{ session('ok') }}</div>
  @endif

  {{-- lỗi tổng quát --}}
  @if ($errors->any())
    <div class="mb-4 p-3 rounded bg-red-50 border border-red-200 text-red-700">
      <div class="font-medium mb-1">Có lỗi khi lưu:</div>
      <ul class="list-disc pl-5 space-y-0.5">
        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  <div class="grid lg:grid-cols-3 gap-6">
    {{-- Form chính --}}
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data"
          class="lg:col-span-2 bg-white border rounded p-6 space-y-4">
      @csrf
      @method('PUT')

      <div class="grid md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium">Tên sản phẩm</label>
          <input name="name" value="{{ old('name', $product->name) }}"
                 class="mt-1 w-full border rounded px-3 py-2 focus:ring-2 focus:ring-gray-300">
          @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm font-medium">Slug</label>
          <input name="slug" value="{{ old('slug', $product->slug) }}"
                 class="mt-1 w-full border rounded px-3 py-2 focus:ring-2 focus:ring-gray-300"
                 placeholder="Để trống sẽ giữ slug cũ">
          @error('slug') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm font-medium">Giá (VND)</label>
          <input type="number" name="price" step="1000" min="0"
                 value="{{ old('price', $product->price) }}"
                 class="mt-1 w-full border rounded px-3 py-2 focus:ring-2 focus:ring-gray-300">
          @error('price') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm font-medium">Danh mục</label>
          <select name="category_id" class="mt-1 w-full border rounded px-3 py-2 focus:ring-2 focus:ring-gray-300">
            <option value="">— Không —</option>
            @foreach($categories as $c)
              <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>
                {{ $c->name }}
              </option>
            @endforeach
          </select>
          @error('category_id') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium">Mô tả</label>
        <textarea name="description" rows="5"
                  class="mt-1 w-full border rounded px-3 py-2 focus:ring-2 focus:ring-gray-300">{{ old('description', $product->description) }}</textarea>
        @error('description') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
      </div>

      <div>
        <label class="block text-sm font-medium">Ảnh sản phẩm</label>
        <div class="mt-1 flex items-center gap-4">
          <input type="file" name="image" accept="image/*">
          @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" alt="preview"
                 class="h-16 w-16 object-cover rounded border">
          @endif
        </div>
        @error('image') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        <p class="text-xs text-gray-500 mt-1">Tối đa 2MB. Nhớ chạy <code>php artisan storage:link</code> nếu chưa.</p>
      </div>

      <div class="pt-2 flex items-center gap-2">
        <button class="px-4 py-2 rounded bg-gray-900 text-white">Cập nhật</button>
        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded border">Quay lại danh sách</a>
        @if($product->slug)
          <a href="{{ route('products.show', $product) }}" target="_blank"
             class="px-3 py-2 rounded border text-sm">Xem ngoài trang</a>
        @endif
      </div>
    </form>

    {{-- Thao tác nhanh / Xoá --}}
    <div class="bg-white border rounded p-6 h-fit">
      <div class="font-semibold mb-3">Thao tác</div>
      <ul class="text-sm space-y-2">
        <li>ID: <b>#{{ $product->id }}</b></li>
        <li>Slug: <span class="text-gray-600">{{ $product->slug ?: '—' }}</span></li>
        <li>Tạo lúc: <span class="text-gray-600">{{ $product->created_at?->format('d/m/Y H:i') }}</span></li>
        <li>Cập nhật: <span class="text-gray-600">
