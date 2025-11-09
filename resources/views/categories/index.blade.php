@extends('layouts.app')
@section('title','Danh mục')

@push('meta')
<meta name="description" content="Danh mục sản phẩm T1Shop: Jersey, Hoodie, Poster, Phụ kiện…">
@endpush

@section('content')
@php
    // Helper ảnh danh mục (ưu tiên accessor image_url)
    $catImg = function($cat) {
        $img = data_get($cat,'image_url');
        if ($img) return $img;
        $raw = data_get($cat,'image', data_get($cat,'hinh'));
        if ($raw && preg_match('#^https?://#i', (string)$raw)) return $raw;
        if ($raw) {
            $rel = ltrim(preg_replace('#^public/#','',(string)$raw),'/');
            return asset('storage/'.$rel);
        }
        return asset('images/placeholder.png');
    };
    // Helper id/slug
    $catKey = fn($cat) => data_get($cat,'slug') ?? data_get($cat,'id');
    // Đếm sản phẩm nếu có quan hệ/field sẵn
    $catCount = function($cat){
        if (method_exists($cat,'products')) {
            // nếu đã eager load withCount('products') => dùng products_count
            return data_get($cat,'products_count') ?? optional($cat->products())->count();
        }
        return data_get($cat,'count') ?? null;
    };
@endphp

<div class="mx-auto max-w-[1800px] px-4 py-8">
  <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <h1 class="text-2xl font-semibold">Danh mục</h1>

    {{-- Search + sort nhỏ gọn --}}
    <form method="get" class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row sm:items-center">
      <input name="q" value="{{ request('q') }}" placeholder="Tìm danh mục…"
             class="w-full rounded-md border px-3 py-2 text-sm sm:w-64" />
      <select name="sort" class="rounded-md border px-3 py-2 text-sm">
        <option value="">Mặc định</option>
        <option value="name_asc"  {{ request('sort')==='name_asc'?'selected':'' }}>Tên A→Z</option>
        <option value="name_desc" {{ request('sort')==='name_desc'?'selected':'' }}>Tên Z→A</option>
        <option value="count_desc"{{ request('sort')==='count_desc'?'selected':'' }}>Nhiều SP trước</option>
      </select>
      <button class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Lọc</button>
    </form>
  </div>

  @if($categories->isEmpty())
    <p>Chưa có danh mục.</p>
  @else
    {{-- Grid auto-fill để lấp kín chiều ngang --}}
    <div class="grid gap-5 md:gap-6 2xl:gap-7 [grid-template-columns:repeat(auto-fill,minmax(220px,1fr))]">
      @foreach($categories as $cat)
        @php
          $href = route('categories.show', ['category' => $catKey($cat)]);
          $img  = $catImg($cat);
          $name = data_get($cat,'name', data_get($cat,'TenLoai','Danh mục'));
          $desc = trim((string) data_get($cat,'description',''));
          $cnt  = $catCount($cat);
        @endphp

        <a href="{{ $href }}"
           class="group rounded-2xl border border-gray-200/80 p-3 shadow-sm transition hover:border-gray-300 hover:shadow-md">
          <div class="relative aspect-[4/3] overflow-hidden rounded-lg bg-gradient-to-br from-gray-100 to-gray-200">
            <img src="{{ $img }}" alt="{{ $name }}" loading="lazy"
                 class="absolute inset-0 h-full w-full object-cover transition duration-300 group-hover:scale-105 will-change-transform">
            @if(!is_null($cnt))
              <span class="absolute left-2 top-2 rounded bg-black/75 px-2 py-0.5 text-xs font-semibold text-white">{{ $cnt }} SP</span>
            @endif
          </div>

          <div class="mt-3">
            <div class="font-semibold text-gray-900 group-hover:underline">{{ $name }}</div>
            @if($desc !== '')
              <div class="mt-1 line-clamp-2 text-sm text-gray-600">{{ $desc }}</div>
            @endif
          </div>
        </a>
      @endforeach
    </div>

    <div class="mt-6">
      {{ $categories->onEachSide(1)->links() }}
    </div>
  @endif
</div>
@endsection
