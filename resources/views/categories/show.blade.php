@extends('layouts.app')
@section('title', $category->name)

@push('meta')
<meta name="description" content="{{ trim($category->description ?? 'Danh mục sản phẩm của T1Shop') }}">
@endpush

@section('content')
@php
  use Illuminate\Support\Carbon;
  use Illuminate\Support\Facades\Storage;
  use Illuminate\Support\Str;

  // Helper lấy ảnh sản phẩm (ưu tiên accessor image_url)
  $pImg = function($p) use ($category) {
    // 1) accessor absolute URL
    $img = data_get($p, 'image_url');
    if ($img) return $img;

    // 2) cột image
    $raw = (string) data_get($p, 'image', '');
    if ($raw) {
      // nếu là http/https -> dùng luôn
      if (preg_match('#^https?://#i', $raw)) return $raw;

      // chuẩn hoá: bỏ public/ hoặc storage/
      $rel = ltrim($raw, '/');
      $rel = preg_replace('#^public/#',  '', $rel);
      $rel = preg_replace('#^storage/#', '', $rel);

      // nếu path tồn tại trong disk public -> trả về
      if (Storage::disk('public')->exists($rel)) {
        return url(Storage::url($rel)); // => absolute URL theo APP_URL
      }

      // thử thêm tiền tố thư mục phổ biến
      foreach (['products/', 'images/products/'] as $prefix) {
        if (Storage::disk('public')->exists($prefix.$rel)) {
          return url(Storage::url($prefix.$rel));
        }
      }
    }

    // 3) fallback: dùng ảnh danh mục theo slug (nếu có)
    $catSlug = Str::slug(optional($p->category)->slug ?? optional($p->category)->name ?? $category->slug ?? $category->name ?? '');
    if ($catSlug) {
      foreach (['jpg','png','webp','jpeg'] as $ext) {
        $try = "categories/{$catSlug}.{$ext}";
        if (Storage::disk('public')->exists($try)) {
          return url(Storage::url($try));
        }
      }
    }

    // 4) ảnh placeholder (đặt file trong public/images/)
    return asset('images/placeholder.png');
  };

  // Giá hiển thị
  $displayPrice = function($p) {
    $price = (float) data_get($p,'price',0);
    $promo = (float) data_get($p,'promotion_price', data_get($p,'sale_price'));
    if ($promo>0 && $promo<$price) {
      return [
        'html' => '<span class="font-semibold text-red-600">'.number_format($promo,0,',','.').' đ</span> <span class="text-xs text-gray-500 line-through">'.number_format($price,0,',','.').' đ</span>',
        'off'  => max(1, (int) round((1 - $promo/($price ?: 1)) * 100)),
      ];
    }
    $fmt = data_get($p,'price_formatted') ?: ($price>0 ? number_format($price,0,',','.').' đ' : 'Liên hệ');
    return ['html' => '<span class="font-semibold text-red-600">'.$fmt.'</span>', 'off'=>null];
  };

  // Badge New (14 ngày)
  $isNew = function($p){
    $c = data_get($p,'created_at');
    try { return $c ? Carbon::parse($c)->gt(now()->subDays(14)) : false; } catch(\Throwable $e){ return false; }
  };
@endphp

{{-- Banner danh mục --}}
<section class="bg-neutral-950">
  <div class="mx-auto max-w-7xl px-4 py-8 sm:py-10 text-white">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <h1 class="text-2xl font-extrabold sm:text-3xl">{{ $category->name }}</h1>
        @if(!empty($category->description))
          <p class="mt-1 text-white/80 text-sm sm:text-base line-clamp-2">{{ $category->description }}</p>
        @endif
      </div>
      <a href="{{ route('products.index', ['category' => $category->id]) }}"
         class="inline-flex items-center rounded-md bg-white/10 px-4 py-2 text-sm font-medium hover:bg-white/20">
        Xem tất cả sản phẩm
      </a>
    </div>
  </div>
</section>

{{-- Thanh lọc & sắp xếp --}}
<section class="border-b bg-white">
  <div class="mx-auto max-w-7xl px-4 py-3 flex flex-wrap items-center gap-2">
    {{-- chips nhanh --}}
    <a href="{{ request()->fullUrlWithQuery(['q'=>'new']) }}" class="rounded-full border px-3 py-1 text-xs sm:text-sm">New</a>
    <a href="{{ request()->fullUrlWithQuery(['q'=>'jersey']) }}" class="rounded-full border px-3 py-1 text-xs sm:text-sm">Jersey</a>
    <a href="{{ request()->fullUrlWithQuery(['q'=>'hoodie']) }}" class="rounded-full border px-3 py-1 text-xs sm:text-sm">Hoodie</a>
    <a href="{{ request()->fullUrlWithQuery(['price'=>'<500000']) }}" class="rounded-full border px-3 py-1 text-xs sm:text-sm">&lt; 500k</a>

    <span class="mx-2 hidden h-4 w-px bg-gray-200 sm:inline-block"></span>

    {{-- sort --}}
    <form method="get" class="ml-auto flex items-center gap-2">
      @foreach(request()->except('sort','page') as $k=>$v)
        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
      @endforeach
      <label class="text-xs text-gray-600">Sắp xếp:</label>
      <select name="sort" class="rounded-md border px-3 py-1.5 text-xs sm:text-sm"
              onchange="this.form.submit()">
        <option value="">Mặc định</option>
        <option value="newest"  {{ request('sort')==='newest'?'selected':'' }}>Mới nhất</option>
        <option value="price_asc"  {{ request('sort')==='price_asc'?'selected':'' }}>Giá tăng dần</option>
        <option value="price_desc" {{ request('sort')==='price_desc'?'selected':'' }}>Giá giảm dần</option>
        <option value="name_asc"   {{ request('sort')==='name_asc'?'selected':'' }}>Tên A→Z</option>
      </select>
    </form>
  </div>
</section>

<div class="mx-auto max-w-7xl px-4 py-8">
  @if($products->isEmpty())
    <div class="rounded-2xl border bg-gray-50 p-6 text-center">
      <p>Chưa có sản phẩm trong danh mục này.</p>
      <a href="{{ route('products.index') }}" class="mt-3 inline-flex rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
        Xem sản phẩm khác
      </a>
    </div>
  @else
    {{-- Grid auto-fill (đẹp trên mọi độ rộng) --}}
    <div class="grid gap-5 md:gap-6 2xl:gap-7 [grid-template-columns:repeat(auto-fill,minmax(220px,1fr))]">
      @foreach($products as $p)
        @php
          $img  = $pImg($p);
          $name = (string) data_get($p,'name','Sản phẩm');
          $priceData = $displayPrice($p);
          $new = $isNew($p);
        @endphp

        <a href="{{ route('products.show', $p) }}"
           class="group rounded-2xl border border-gray-200/80 p-3 shadow-sm transition hover:border-gray-300 hover:shadow-md">
          <div class="relative aspect-square overflow-hidden rounded-lg bg-gradient-to-br from-gray-100 to-gray-200">
            <img src="{{ $img }}" alt="{{ $name }}" loading="lazy"
                 class="absolute inset-0 h-full w-full object-cover transition duration-300 group-hover:scale-105 will-change-transform">
            @if($new && empty($priceData['off']))
              <span class="absolute left-2 top-2 rounded bg-red-600 px-2 py-0.5 text-[11px] font-semibold text-white">New</span>
            @endif
            @if(!empty($priceData['off']))
              <span class="absolute left-2 top-2 rounded bg-black/80 px-2 py-0.5 text-[11px] font-semibold text-white">-{{ $priceData['off'] }}%</span>
            @endif
          </div>

          <div class="mt-3 space-y-0.5">
            <div class="line-clamp-2 text-sm leading-5 text-gray-800">{{ $name }}</div>
            {!! $priceData['html'] !!}
          </div>
        </a>
      @endforeach
    </div>

    <div class="mt-8">
      {{ $products->onEachSide(1)->links() }}
    </div>
  @endif
</div>
@endsection
