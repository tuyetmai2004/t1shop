@php
    /** @var \App\Models\Product|null $product */
    $product = $product ?? null; // an toàn nếu không truyền
    $isEdit  = $product instanceof \App\Models\Product && $product->exists;

    // Helper: ưu tiên old() -> rồi tới $product->attribute -> default
    $val = function (string $key, $default = null) use ($product) {
        return old($key, data_get($product, $key, $default));
    };

    // Preview ảnh: ưu tiên accessor image_url nếu đang edit; nếu người dùng vừa nhập, dùng old('image')
    $preview = $isEdit ? data_get($product, 'image_url') : null;
    if (!$preview && old('image')) {
        $raw = (string) old('image');
        if (preg_match('#^https?://#i', $raw)) {
            $preview = $raw;
        } else {
            // bỏ prefix public/ nếu có và ghép vào /storage
            $rel = ltrim(preg_replace('#^public/#','', $raw), '/');
            $preview = asset('storage/'.$rel);
        }
    }
@endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  {{-- Cột trái --}}
  <div class="lg:col-span-2 space-y-6">

    {{-- Tên & Slug --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Tên sản phẩm <span class="text-red-600">*</span></label>
        <input type="text" name="name" value="{{ $val('name') }}"
               class="mt-1 block w-full rounded-md border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
               required>
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Slug (SEO)</label>
        <input type="text" name="slug" value="{{ $val('slug') }}"
               placeholder="Để trống sẽ tự sinh từ tên"
               class="mt-1 block w-full rounded-md border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
        @error('slug') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
      </div>
    </div>

    {{-- Danh mục --}}
    <div>
      <label class="block text-sm font-medium text-gray-700">Danh mục</label>
      <select name="category_id"
              class="mt-1 block w-full rounded-md border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
        <option value="">— Chọn danh mục —</option>
        @foreach(($categories ?? []) as $cat)
          @php
            $catId = is_object($cat) ? $cat->id : data_get($cat,'id');
            $catName = is_object($cat) ? $cat->name : data_get($cat,'name','(Không tên)');
          @endphp
          @if($catId)
            <option value="{{ $catId }}" {{ (string)($val('category_id') ?? '') === (string)$catId ? 'selected' : '' }}>
              {{ $catName }}
            </option>
          @endif
        @endforeach
      </select>
      @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    {{-- Giá & Tồn kho --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Giá (₫) <span class="text-red-600">*</span></label>
        <input type="number" step="1000" min="0" name="price" value="{{ $val('price', 0) }}"
               class="mt-1 block w-full rounded-md border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" required>
        @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Số lượng</label>
        <input type="number" step="1" min="0" name="quantity" value="{{ $val('quantity', 0) }}"
               class="mt-1 block w-full rounded-md border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
        @error('quantity') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
      </div>

      <div class="flex items-center gap-2 pt-6">
        <input id="featured" type="checkbox" name="featured" value="1" {{ $val('featured') ? 'checked' : '' }}
               class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
        <label for="featured" class="text-sm text-gray-700">Gắn nhãn Featured</label>
      </div>
    </div>

    {{-- Mô tả --}}
    <div>
      <label class="block text-sm font-medium text-gray-700">Mô tả</label>
      <textarea name="description" rows="6"
                class="mt-1 block w-full rounded-md border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">{{ $val('description') }}</textarea>
      @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

  </div>

  {{-- Cột phải: Ảnh --}}
  <div class="space-y-4">
    <label class="block text-sm font-medium text-gray-700">Ảnh (đường dẫn hoặc URL)</label>
    <input type="text" name="image" value="{{ $val('image') }}"
           placeholder="VD: products/t1-jersey.jpg hoặc https://..."
           class="mt-1 block w-full rounded-md border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
    @error('image') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror

    <div class="rounded-lg border bg-white p-3">
      <p class="text-xs text-gray-500 mb-2">Preview</p>
      <img src="{{ $preview ?: asset('images/placeholder.png') }}"
           alt="preview" class="aspect-square w-full object-cover rounded-md bg-gray-100">
    </div>

    <div class="text-xs text-gray-500">
      <p>• Nếu file nằm trong <code>storage/app/public</code> hãy chạy: <code>php artisan storage:link</code></p>
      <p>• Model <code>Product</code> đã có accessor <code>image_url</code> để tự resolve URL.</p>
    </div>
  </div>
</div>
