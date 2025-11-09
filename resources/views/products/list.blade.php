{{-- resources/views/products/list.blade.php --}}
@extends('layouts.app')
@section('title','Tất cả sản phẩm')

@section('content')
<div class="bg-white">
  <div class="mx-auto max-w-2xl px-4 py-10 sm:px-6 lg:max-w-7xl lg:px-8">

    {{-- ======= Top bar ======= --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
      <div>
        <h1 class="text-xl font-semibold text-gray-900">Tất cả sản phẩm</h1>
        <p class="text-sm text-gray-500">Kho T1Shop — jersey, hoodie, phụ kiện…</p>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <form method="GET" class="flex items-center gap-2">
          @foreach(request()->except('q','per_page','page','sort') as $k => $v)
            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
          @endforeach
          {{-- search --}}
          <div class="relative">
            <input
              type="text"
              name="q"
              value="{{ request('q') }}"
              placeholder="Tìm sản phẩm..."
              class="rounded-lg border-gray-200 pl-9 pr-3 py-1.5 text-sm focus:border-indigo-300 focus:ring-0"
            >
            <span class="pointer-events-none absolute left-2 top-1.5 text-gray-400">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
              </svg>
            </span>
          </div>

          {{-- per page --}}
          @php $currentPerPage = (int)(request('per_page', 24)); @endphp
          <select name="per_page" class="rounded-lg border-gray-200 text-sm" onchange="this.form.submit()">
            @foreach([12,24,48,96] as $n)
              <option value="{{ $n }}" {{ $currentPerPage === $n ? 'selected' : '' }}>{{ $n }}/trang</option>
            @endforeach
          </select>

          {{-- sort --}}
          <select name="sort" class="rounded-lg border-gray-200 text-sm" onchange="this.form.submit()">
            <option value="">Sắp xếp</option>
            <option value="newest" {{ request('sort')=='newest' ? 'selected' : '' }}>Mới nhất</option>
            <option value="price_asc" {{ request('sort')=='price_asc' ? 'selected' : '' }}>Giá tăng</option>
            <option value="price_desc" {{ request('sort')=='price_desc' ? 'selected' : '' }}>Giá giảm</option>
          </select>
        </form>
      </div>
    </div>

    {{-- ======= Grid ======= --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
      @forelse($products as $product)
        @php
          $img            = $product->image_url_resolved ?? $product->image_url ?? null;
          $basePrice      = (int) ($product->price ?? 0);
          $finalPrice     = (int) ($product->final_price ?? $basePrice);
          $isOnSale       = (bool) ($product->is_on_sale ?? false);
          $discountPct    = (int) ($product->effective_discount_percent ?? 0);
          $sluggedRoute   = route('products.show', $product);
          // nếu bạn dùng quan hệ ->category hoặc ->categories
          $categoryName   = $product->category->name
            ?? ($product->categories[0]->name ?? null)
            ?? null;
        @endphp

        <article class="group flex flex-col rounded-2xl border border-gray-100 bg-white shadow-sm hover:shadow-md hover:border-indigo-200 transition-all duration-200 overflow-hidden">
          {{-- image --}}
          <a href="{{ $sluggedRoute }}" class="relative block">
            @if($img)
              <img
                src="{{ $img }}"
                alt="{{ $product->name }}"
                loading="lazy"
                class="aspect-square w-full object-cover bg-gray-100"
              >
            @else
              <div class="aspect-square w-full bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center text-xs text-slate-400">
                No Image
              </div>
            @endif

            @if($isOnSale && $discountPct > 0)
              <span class="absolute left-3 top-3 rounded-full bg-red-500/95 px-2.5 py-1 text-xs font-semibold text-white shadow">
                -{{ $discountPct }}%
              </span>
            @endif
          </a>

          {{-- body --}}
          <div class="flex flex-1 flex-col gap-3 p-4">
            {{-- category chip --}}
            @if($categoryName)
              <span class="inline-flex max-w-max items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-600">
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                {{ $categoryName }}
              </span>
            @endif

            <a href="{{ $sluggedRoute }}" class="block">
              <h3 class="text-sm font-medium text-gray-900 line-clamp-2 group-hover:text-indigo-600 transition">
                {{ $product->name }}
              </h3>
            </a>

            {{-- price --}}
            <div class="flex items-center gap-2">
              @if($isOnSale && $finalPrice < $basePrice)
                <span class="text-lg font-semibold text-red-600">
                  {{ number_format($finalPrice, 0, ',', '.') }} ₫
                </span>
                <span class="text-sm text-gray-400 line-through">
                  {{ number_format($basePrice, 0, ',', '.') }} ₫
                </span>
              @else
                <span class="text-lg font-semibold text-gray-900">
                  {{ number_format($basePrice, 0, ',', '.') }} ₫
                </span>
              @endif
            </div>

            {{-- status line --}}
            <div class="flex items-center gap-1 text-xs text-emerald-500">
              <span class="inline-block h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
              Còn hàng
            </div>

            {{-- actions --}}
            <div class="mt-auto flex gap-2">
              {{-- Mua ngay --}}
              <a href="{{ $sluggedRoute }}"
                 class="inline-flex flex-1 items-center justify-center rounded-xl bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition">
                Mua ngay
              </a>

              {{-- Thêm giỏ (theo routes/web.php của bạn) --}}
              <form action="{{ route('cart.add.product', $product) }}" method="POST" class="flex-1">
                @csrf
                <input type="hidden" name="qty" value="1">
                <button type="submit"
                        class="inline-flex w-full items-center justify-center rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm font-medium text-gray-900 hover:border-indigo-200 hover:text-indigo-700 transition">
                  Thêm giỏ
                </button>
              </form>
            </div>
          </div>
        </article>
      @empty
        <p class="col-span-full text-center text-gray-500">Chưa có sản phẩm.</p>
      @endforelse
    </div>

    {{-- ======= Pagination ======= --}}
    @if(method_exists($products, 'links'))
      <div class="mt-10">
        {{ $products->withQueryString()->onEachSide(1)->links() }}
      </div>
    @endif

  </div>
</div>
@endsection
