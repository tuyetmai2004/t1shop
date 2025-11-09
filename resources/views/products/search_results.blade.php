@extends('layouts.app')
@section('title','Kết quả tìm kiếm')

@section('content')
<div class="bg-white">
  <div class="mx-auto max-w-2xl px-4 py-10 sm:px-6 lg:max-w-7xl lg:px-8">

    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h1 class="text-xl font-semibold text-gray-900">Kết quả cho: “{{ $keyword }}”</h1>
        @php $total = method_exists($products,'total') ? $products->total() : $products->count(); @endphp
        <p class="text-sm text-gray-500">{{ $total }} kết quả</p>
      </div>

      {{-- Bộ lọc nhanh --}}
      <form method="GET" class="flex flex-wrap items-center gap-2">
        <input type="hidden" name="q" value="{{ $keyword }}">

        <input type="number" name="min_price" step="1000" placeholder="Giá tối thiểu"
               value="{{ old('min_price', $min) }}"
               class="w-36 rounded-md border-gray-300 text-sm" />
        <input type="number" name="max_price" step="1000" placeholder="Giá tối đa"
               value="{{ old('max_price', $max) }}"
               class="w-36 rounded-md border-gray-300 text-sm" />

        <select name="category" class="rounded-md border-gray-300 text-sm">
          <option value="">Tất cả danh mục</option>
          @foreach($categories as $c)
            <option value="{{ $c->id }}" {{ (string)$cat === (string)$c->id ? 'selected' : '' }}>
              {{ $c->name }}
            </option>
          @endforeach
        </select>

        <select name="sort" class="rounded-md border-gray-300 text-sm">
          @php $sort = $sort ?? 'relevant'; @endphp
          <option value="relevant" {{ $sort==='relevant' ? 'selected' : '' }}>Liên quan</option>
          <option value="newest"   {{ $sort==='newest'   ? 'selected' : '' }}>Mới nhất</option>
          <option value="price_asc"  {{ $sort==='price_asc'  ? 'selected' : '' }}>Giá ↑</option>
          <option value="price_desc" {{ $sort==='price_desc' ? 'selected' : '' }}>Giá ↓</option>
        </select>

        <select name="per_page" class="rounded-md border-gray-300 text-sm">
          @php $currentPerPage = isset($perPage) ? (int)$perPage : 24; @endphp
          @foreach([12,24,48,96] as $n)
            <option value="{{ $n }}" {{ $currentPerPage===$n ? 'selected' : '' }}>{{ $n }}/trang</option>
          @endforeach
        </select>

        <button class="rounded-md bg-gray-900 px-3 py-2 text-sm font-medium text-white hover:bg-gray-800">
          Lọc
        </button>
      </form>
    </div>

    @if($keyword === '')
      <div class="rounded-xl border border-yellow-200 bg-yellow-50 p-4 text-sm text-yellow-800">
        Nhập từ khóa để tìm sản phẩm nhé.
      </div>
    @else
      {{-- Grid: 1 → 2 → 4 cột --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
        @forelse($products as $p)
          @php
            // === chuẩn hoá ảnh (giữ nguyên cấu trúc như bạn đã dùng) ===
            $raw = $p->image_url ?? $p->image ?? null;
            $fallback = asset('images/no-image.png');
            if (!$raw) {
              $img = $fallback;
            } else {
              $path = \Illuminate\Support\Str::of($raw)->replace('\\','/');
              if ($path->startsWith(['http://','https://'])) {
                $img = (string) $path;
              } else {
                $rel = (string) \Illuminate\Support\Str::of($path)->after('public/')->after('storage/')->ltrim('/');
                if ($rel === '' && \Illuminate\Support\Str::contains($path, 'products/')) {
                  $rel = 'products/'.(string) \Illuminate\Support\Str::of($path)->after('products/');
                }
                $img = $rel ? asset('storage/'.$rel) : $fallback;
              }
            }
            $price = (float)($p->price ?? 0);
            $cp = data_get($p, 'compare_price');
            $hasDiscount = is_numeric($cp) && $cp > $price && $price > 0;
            $discount = $hasDiscount ? round(100 - ($price / $cp * 100)) : null;

            // Highlight keyword trong tên (nhẹ nhàng, an toàn)
            $safeName = e($p->name);
            $hl = e($keyword);
            if ($hl !== '') {
              $safeName = preg_replace('/(' . preg_quote($hl, '/') . ')/i', '<mark class="bg-yellow-200 px-0.5 rounded">$1</mark>', $safeName);
            }
          @endphp

          <article class="group rounded-2xl border border-gray-100 bg-white shadow-sm hover:shadow-lg hover:border-red-200 transition-all duration-300 overflow-hidden">
            <a href="{{ route('products.show', $p) }}" class="block relative">
              <img src="{{ $img }}" alt="{{ $p->name }}" loading="lazy" decoding="async"
                   class="aspect-square w-full object-cover bg-gray-100">
              @if($hasDiscount)
                <span class="absolute left-3 top-3 rounded-full bg-red-600/90 px-2.5 py-1 text-xs font-medium text-white shadow">
                  -{{ $discount }}%
                </span>
              @endif
            </a>

            <div class="p-4">
              <a href="{{ route('products.show', $p) }}" class="block">
                <h3 class="text-sm font-medium text-gray-900 group-hover:text-red-600 transition">{!! $safeName !!}</h3>
              </a>

              <div class="mt-2 flex items-center gap-2">
                <span class="text-lg font-semibold text-gray-900">
                  {{ number_format($price, 0, ',', '.') }} ₫
                </span>
                @if($hasDiscount)
                  <span class="text-sm text-gray-400 line-through">
                    {{ number_format($cp, 0, ',', '.') }} ₫
                  </span>
                @endif
              </div>
            </div>
          </article>
        @empty
          <div class="col-span-full space-y-4">
            <p class="text-center text-gray-500">Không tìm thấy sản phẩm khớp “{{ $keyword }}”.</p>
            {{-- Gợi ý: hiện sản phẩm mới nhất --}}
            @php
              $suggest = \App\Models\Product::latest('id')->limit(8)->get();
            @endphp
            @if($suggest->count())
              <h2 class="mt-6 text-sm font-semibold text-gray-600 uppercase tracking-wide">Gợi ý mới nhất</h2>
              <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
                @foreach($suggest as $p)
                  @php
                    $raw = $p->image_url ?? $p->image ?? null;
                    $fallback = asset('images/no-image.png');
                    if (!$raw) { $img = $fallback; }
                    else {
                      $path = \Illuminate\Support\Str::of($raw)->replace('\\','/');
                      if ($path->startsWith(['http://','https://'])) { $img = (string)$path; }
                      else {
                        $rel = (string) \Illuminate\Support\Str::of($path)->after('public/')->after('storage/')->ltrim('/');
                        if ($rel === '' && \Illuminate\Support\Str::contains($path, 'products/')) {
                          $rel = 'products/'.(string) \Illuminate\Support\Str::of($path)->after('products/');
                        }
                        $img = $rel ? asset('storage/'.$rel) : $fallback;
                      }
                    }
                    $price = (float)($p->price ?? 0);
                  @endphp
                  <a href="{{ route('products.show', $p) }}" class="group">
                    <img src="{{ $img }}" alt="{{ $p->name }}" class="aspect-square w-full rounded-lg bg-gray-200 object-cover group-hover:opacity-75">
                    <h3 class="mt-4 text-sm text-gray-700 line-clamp-2">{{ $p->name }}</h3>
                    <p class="mt-1 text-lg font-medium text-gray-900">{{ number_format($price,0,',','.') }} ₫</p>
                  </a>
                @endforeach
              </div>
            @endif
          </div>
        @endforelse
      </div>

      {{-- Phân trang --}}
      @if(method_exists($products,'links'))
        <div class="mt-10">
          {{ $products->withQueryString()->onEachSide(1)->links() }}
        </div>
      @endif
    @endif
  </div>
</div>
@endsection
