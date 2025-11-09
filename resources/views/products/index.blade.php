{{-- resources/views/home.blade.php --}}
@extends('layouts.app')
@section('title','Trang chủ — T1Shop')

@push('meta')
  <meta name="description" content="T1Shop — New Arrivals: jersey, hoodie, phụ kiện. Free ship 599K, đổi trả 7 ngày, hàng chính hãng.">
@endpush

@section('content')
@php
  use App\Support\ImageHelper;
  use Illuminate\Support\Carbon;
  use Illuminate\Support\Str;
@endphp

{{-- =================== HERO =================== --}}
<section class="bg-zinc-950 text-white">
  <div class="relative">
    {{-- nền hoa văn đỏ nhẹ --}}
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(248,113,113,0.12),_transparent_55%)]"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center py-16 lg:py-20">
        {{-- left --}}
        <div class="space-y-6">
          <div class="inline-flex items-center gap-2 rounded-full bg-white/5 px-3 py-1 text-[11px] uppercase tracking-widest text-white/70 ring-1 ring-white/10">
            <span class="inline-flex h-1.5 w-1.5 rounded-full bg-red-500"></span>
            Drop mới 11.2025
          </div>

          <div>
            <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-5xl">
              T1 — Capsule 2025
            </h1>
            <p class="mt-3 text-base text-white/70 max-w-lg">
              Jersey & Hoodie giới hạn, cảm hứng từ sân khấu và fan T1. Chất liệu nâng cấp, đậm chất đỏ–đen.
            </p>
          </div>

          <div class="flex flex-wrap gap-3">
            <a href="{{ route('products.index', ['q'=>'new']) }}"
              class="inline-flex items-center gap-2 rounded-md bg-red-600 px-5 py-3 text-sm font-medium text-white shadow-sm hover:bg-red-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-400/60">
              Mua ngay
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="m13.5 4.5 6 6-6 6M4.5 12h15"/>
              </svg>
            </a>
            <a href="{{ route('categories.index') }}"
              class="inline-flex items-center gap-2 rounded-md bg-white/5 px-5 py-3 text-sm font-medium text-white ring-1 ring-white/10 hover:bg-white/10">
              Xem danh mục
            </a>
          </div>

          <dl class="grid grid-cols-2 gap-4 sm:grid-cols-4 text-sm text-white/75">
            <div class="flex items-center gap-2">
              <span>🚚</span>
              <div>
                <dt class="text-xs uppercase tracking-wide text-white/40">Giao nhanh</dt>
                <dd class="text-sm">Nội thành</dd>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <span>🔁</span>
              <div>
                <dt class="text-xs uppercase tracking-wide text-white/40">Đổi 7 ngày</dt>
                <dd class="text-sm">Không lý do</dd>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <span>✔️</span>
              <div>
                <dt class="text-xs uppercase tracking-wide text-white/40">Chính hãng</dt>
                <dd class="text-sm">100% T1 gear</dd>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <span>🕗</span>
              <div>
                <dt class="text-xs uppercase tracking-wide text-white/40">8:00–22:00</dt>
                <dd class="text-sm">Hỗ trợ</dd>
              </div>
            </div>
          </dl>
        </div>

        {{-- right --}}
        <div class="relative h-80 sm:h-[26rem] lg:h-[28rem]">
          <img
            class="absolute inset-0 h-full w-full rounded-2xl object-cover ring-1 ring-white/5"
            src="https://i.pinimg.com/736x/42/b2/2f/42b22ffb78f31517249d84f153461204.jpg"
            alt="T1 Capsule 2025"
            loading="eager"
            fetchpriority="high"
          >
          <div class="absolute inset-0 rounded-2xl bg-gradient-to-t from-zinc-950/80 via-zinc-950/0"></div>

          {{-- thẻ nổi --}}
          <div class="absolute bottom-4 left-4 right-4 rounded-xl bg-zinc-950/70 px-4 py-3 backdrop-blur">
            <p class="text-xs uppercase tracking-widest text-white/40">Top Picks</p>
            <p class="text-sm font-semibold">Jersey 2025, Hoodie Crown of Glory, Bộ fan-kit</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- =================== CATEGORIES =================== --}}
<section class="bg-white">
  <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="mb-6 flex items-center justify-between gap-3">
      <div>
        <h2 class="text-lg font-semibold text-gray-900">Khám phá theo danh mục</h2>
        <p class="text-sm text-gray-500 mt-1">Jersey, Hoodie, phụ kiện… vào đúng nhóm để tìm nhanh.</p>
      </div>
      <a href="{{ route('categories.index') }}" class="text-sm font-medium text-red-600 hover:text-red-700">
        Tất cả danh mục →
      </a>
    </div>

    @php
      $catList = collect($categories ?? [])->take(3);
    @endphp

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
      @forelse($catList as $cat)
        @php
          $href = route('categories.show', ['category' => ($cat->slug ?? $cat->id)]);
          $name = $cat->name ?? $cat->TenLoai ?? 'Danh mục';
          $img  = ImageHelper::category($cat);
        @endphp
        <a href="{{ $href }}" class="group relative overflow-hidden rounded-2xl">
          <img src="{{ $img }}"
               alt="{{ $name }}"
               class="h-60 w-full object-cover transition duration-300 group-hover:scale-105">
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10"></div>
          <div class="absolute inset-x-5 bottom-5 flex items-center justify-between gap-3">
            <div>
              <p class="text-sm text-white/60">Danh mục</p>
              <p class="text-base font-semibold text-white">{{ $name }}</p>
            </div>
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white ring-1 ring-white/30 group-hover:bg-white/100 group-hover:text-black transition">
              →
            </span>
          </div>
        </a>
      @empty
        @foreach ([['Jersey','home-page-02-category-02.jpg'],['Hoodie','home-page-02-category-03.jpg'],['Accessories','home-page-02-category-04.jpg']] as [$label,$img])
          <a href="{{ route('products.index',['q'=>Str::lower($label)]) }}" class="group relative overflow-hidden rounded-2xl">
            <img src="https://tailwindcss.com/plus-assets/img/ecommerce-images/{{ $img }}"
                 alt="{{ $label }}"
                 class="h-60 w-full object-cover transition duration-300 group-hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/10"></div>
            <div class="absolute inset-x-5 bottom-5 flex items-center justify-between gap-3">
              <div>
                <p class="text-sm text-white/60">Danh mục</p>
                <p class="text-base font-semibold text-white">{{ $label }}</p>
              </div>
              <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white ring-1 ring-white/30 group-hover:bg-white/100 group-hover:text-black transition">
                →
              </span>
            </div>
          </a>
        @endforeach
      @endforelse
    </div>
  </div>
</section>
{{-- =================== NEW PRODUCTS (featured first, no duplicate) =================== --}}
<section class="bg-gradient-to-b from-rose-50/60 to-gray-50/20">
  <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
      <div class="flex items-center gap-2">
        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-red-100 text-red-600 text-sm">★</span>
        <div>
          <h2 class="text-lg font-semibold text-gray-900">Mới về</h2>
          <p class="text-sm text-gray-500 mt-0.5">Thêm trong 14 ngày gần đây.</p>
        </div>
      </div>
      <a href="{{ route('products.index') }}" class="text-sm font-medium text-red-600 hover:text-red-700">
        Xem tất cả →
      </a>
    </div>

    @php
      // lấy tối đa 12 sản phẩm
      $list = (method_exists($products ?? null, 'items'))
        ? collect($products->items())->take(12)
        : collect($products ?? [])->take(12);

      // sản phẩm featured (nếu có)
      $featured = $list->first();
      // phần còn lại để render grid, đã skip 1 nên KHÔNG trùng
      $others   = $list->skip(1);
    @endphp

    @if(!$featured)
      <p class="text-sm text-gray-500">Chưa có sản phẩm mới.</p>
    @else
      {{-- ===== featured card ===== --}}
      @php
        $fHref  = route('products.show', $featured);
        $fName  = (string) ($featured->name ?? 'Sản phẩm');
        $fIsNew = isset($featured->created_at) && Carbon::parse($featured->created_at)->gt(now()->subDays(14));
        $fImg   = ImageHelper::product($featured);
        $fPrice = isset($featured->price) && $featured->price > 0
          ? number_format($featured->price,0,',','.') . ' đ'
          : 'Liên hệ';
      @endphp

      <div class="grid gap-5 sm:grid-cols-3 lg:grid-cols-4 auto-rows-[1fr]">
        {{-- card to chiếm 2 cột --}}
        <a href="{{ $fHref }}"
           class="group relative overflow-hidden rounded-2xl bg-white border border-red-50/80 shadow-sm transition hover:-translate-y-1 hover:shadow-lg sm:col-span-3 lg:col-span-2 flex flex-col sm:flex-row">
          <div class="flex-1 p-5 flex flex-col justify-between gap-4">
            <div class="space-y-2">
              <span class="inline-flex items-center gap-1 rounded-full bg-red-50 px-3 py-1 text-[11px] font-medium text-red-600">
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-red-500"></span>
                New drop
              </span>
              <p class="text-base font-semibold text-gray-900 line-clamp-2">{{ $fName }}</p>
              <p class="text-xs text-gray-400 flex items-center gap-1">
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                Còn hàng
              </p>
            </div>
            <div>
              <p class="text-lg font-bold text-red-600">{{ $fPrice }}</p>
            </div>
            <div>
              <span class="inline-flex items-center gap-1 text-sm text-red-600 group-hover:gap-1.5 transition-all">
                Xem chi tiết
                <svg class="h-4 w-4" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m13.5 4.5 6 6-6 6M4.5 12h15"/>
                </svg>
              </span>
            </div>
          </div>
          <div class="relative sm:w-48 lg:w-56 bg-gray-100">
            <img src="{{ $fImg }}" alt="{{ $fName }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
            @if($fIsNew)
              <span class="absolute left-2 top-2 rounded bg-red-600 px-2 py-0.5 text-[11px] font-semibold text-white">Mới</span>
            @endif
          </div>
        </a>

        {{-- ===== grid còn lại, KHÔNG trùng featured ===== --}}
        @foreach($others as $p)
          @php
            $href  = route('products.show', $p);
            $name  = (string) ($p->name ?? 'Sản phẩm');
            $isNew = isset($p->created_at) && Carbon::parse($p->created_at)->gt(now()->subDays(14));
            $pimg  = ImageHelper::product($p);
            $price = isset($p->price) && $p->price > 0 ? number_format($p->price,0,',','.') . ' đ' : 'Liên hệ';
          @endphp

          <a href="{{ $href }}" class="group flex flex-col rounded-xl bg-white border border-gray-100 p-3 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
            <div class="relative aspect-[4/5] overflow-hidden rounded-lg bg-gray-100">
              <img src="{{ $pimg }}"
                   alt="{{ $name }}"
                   class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
              @if($isNew)
                <span class="absolute left-2 top-2 rounded bg-red-600 px-2 py-0.5 text-[11px] font-semibold text-white">Mới</span>
              @endif
            </div>
            <div class="mt-3 flex-1 flex flex-col gap-1">
              <p class="line-clamp-1 text-sm text-gray-800">{{ $name }}</p>
              <p class="text-base font-semibold text-red-600">{{ $price }}</p>
            </div>
            <div class="mt-2 flex items-center justify-between text-xs text-gray-400">
              <span class="inline-flex items-center gap-1">
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                Còn hàng
              </span>
              <button type="button" class="text-[11px] font-medium text-red-500 hover:text-red-600">
                Thêm
              </button>
            </div>
          </a>
        @endforeach
      </div>
    @endif

    {{-- pagination nếu có --}}
    @if(method_exists($products ?? null,'links'))
      <div class="mt-8">
        {{ $products->onEachSide(1)->links() }}
      </div>
    @endif
  </div>
</section>

    {{-- pagination nếu có --}}
    @if(method_exists($products ?? null,'links'))
      <div class="mt-8">
        {{ $products->onEachSide(1)->links() }}
      </div>
    @endif
  </div>
</section>

{{-- =================== SALE / ĐANG GIẢM GIÁ =================== --}}
<section class="bg-white">
  <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-6 flex items-center justify-between gap-3">
      <div>
        <p class="text-xs uppercase tracking-widest text-red-400">Deal T1</p>
        <h2 class="text-lg font-semibold text-gray-900">Đang giảm giá</h2>
        <p class="text-sm text-gray-500 mt-1">Chốt nhanh kẻo hết size.</p>
      </div>
      <a href="{{ route('products.index', ['q' => 'sale']) }}" class="text-sm font-medium text-red-600 hover:text-red-700">
        Xem tất cả →
      </a>
    </div>

    @php
      // tạm lấy từ products, sau này có $saleProducts thì đổi
      $saleList = (method_exists($products ?? null, 'items'))
        ? collect($products->items())->take(6)
        : collect($products ?? [])->take(6);
    @endphp

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
      @forelse($saleList as $p)
        @php
          $href  = route('products.show', $p);
          $name  = (string) ($p->name ?? 'Sản phẩm');
          $pimg  = ImageHelper::product($p);
          $price = isset($p->price) && $p->price > 0 ? number_format($p->price,0,',','.') . ' đ' : 'Liên hệ';
          $oldPrice = isset($p->price) && $p->price > 0 ? number_format($p->price * 1.2,0,',','.') . ' đ' : null;
        @endphp

        <a href="{{ $href }}" class="group flex gap-4 rounded-2xl border border-gray-100 bg-gradient-to-r from-white to-gray-50/30 p-3 hover:shadow-md transition">
          <div class="relative h-24 w-24 flex-shrink-0 overflow-hidden rounded-xl bg-gray-100">
            <img src="{{ $pimg }}" alt="{{ $name }}" class="h-full w-full object-cover group-hover:scale-105 transition">
            <span class="absolute left-2 top-2 rounded bg-red-500 px-2 py-0.5 text-[10px] font-semibold text-white">
              -20%
            </span>
          </div>
          <div class="flex flex-col justify-between gap-1 flex-1">
            <p class="line-clamp-2 text-sm font-medium text-gray-900">{{ $name }}</p>
            <div class="flex items-center gap-2">
              <p class="text-base font-semibold text-red-600">{{ $price }}</p>
              @if($oldPrice)
                <p class="text-xs text-gray-400 line-through">{{ $oldPrice }}</p>
              @endif
            </div>
            <p class="text-[11px] text-emerald-500 flex items-center gap-1">
              <span class="inline-block h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
              Còn hàng
            </p>
          </div>
        </a>
      @empty
        <p class="text-sm text-gray-500">Chưa có sản phẩm giảm giá.</p>
      @endforelse
    </div>
  </div>
</section>

{{-- =================== GỢI Ý CHO BẠN =================== --}}
<section class="bg-gray-50">
  <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-4 flex items-center justify-between">
      <h2 class="text-lg font-semibold text-gray-900">Gợi ý cho bạn</h2>
      <div class="text-xs text-gray-400">Kéo ngang để xem thêm →</div>
    </div>

    @php
      $suggestList = (method_exists($products ?? null, 'items'))
        ? collect($products->items())->shuffle()->take(10)
        : collect($products ?? [])->shuffle()->take(10);
    @endphp

    <div class="flex gap-4 overflow-x-auto pb-3 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
      @forelse($suggestList as $p)
        @php
          $href  = route('products.show', $p);
          $name  = (string) ($p->name ?? 'Sản phẩm');
          $pimg  = ImageHelper::product($p);
          $price = isset($p->price) && $p->price > 0 ? number_format($p->price,0,',','.') . ' đ' : 'Liên hệ';
        @endphp

        <a href="{{ $href }}" class="min-w-[170px] max-w-[180px] flex-none rounded-xl bg-white border border-gray-100 p-3 hover:shadow-md transition">
          <div class="relative aspect-square overflow-hidden rounded-lg bg-gray-100">
            <img src="{{ $pimg }}" alt="{{ $name }}" class="h-full w-full object-cover">
          </div>
          <p class="mt-2 line-clamp-2 text-sm text-gray-900">{{ $name }}</p>
          <p class="mt-1 text-sm font-semibold text-red-600">{{ $price }}</p>
        </a>
      @empty
        <p class="text-sm text-gray-500">Chưa có sản phẩm để gợi ý.</p>
      @endforelse
    </div>
  </div>
</section>

{{-- =================== SPLIT CTA =================== --}}
<section class="bg-white">
  <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
      <div class="rounded-2xl bg-gray-50 p-1">
        <x-cta-banner
          title="Jersey 2025"
          subtitle="Phiên bản thi đấu — limited."
          :href="route('products.index',['q'=>'jersey'])"
          img="https://i.pinimg.com/736x/56/45/c9/5645c9539c9f465f83d74f32c0605c16.jpg"
          cta="Mua ngay" />
      </div>

      <div class="rounded-2xl bg-gray-50 p-1">
        <x-cta-banner
          title="Hoodie Collection"
          subtitle="Giữ ấm — giữ phong độ."
          :href="route('products.index',['q'=>'hoodie'])"
          img="https://i.pinimg.com/1200x/d3/9d/a1/d39da1e0f12ff646c27bc8c6cb03a4a5.jpg"
          cta="Khám phá" />
      </div>
    </div>
  </div>
</section>
{{-- =================== BRAND STRIP =================== --}}
<section class="bg-gray-50 dark:bg-[#0A0A0A]">
  <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <p class="mb-8 text-center text-[11px] uppercase tracking-widest text-gray-500 dark:text-gray-400">
      Được tin tưởng và đồng hành cùng
    </p>

    <div class="grid grid-cols-3 items-center justify-items-center gap-10 opacity-90 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-7">

      {{-- Samsung Odyssey --}}
      <div class="flex items-center justify-center">
        <img src="https://i.pinimg.com/1200x/08/57/17/0857177b7e00c0bdd1497890a637aaa6.jpg"
             alt="Samsung Odyssey"
             class="h-7 w-auto grayscale hover:grayscale-0 transition duration-300">
        <span class="sr-only">Samsung Odyssey</span>
      </div>

      {{-- SteelSeries --}}
      <div class="flex items-center justify-center">
        <img src="https://cdn.worldvectorlogo.com/logos/pittsburgh-steelers.svg"
             alt="SteelSeries"
             class="h-7 w-auto grayscale hover:grayscale-0 transition duration-300">
        <span class="sr-only">SteelSeries</span>
      </div>

      {{-- Spotify --}}
      <div class="flex items-center justify-center">
        <img src="https://cdn.worldvectorlogo.com/logos/spotify-2.svg"
             alt="Spotify"
             class="h-7 w-auto grayscale hover:grayscale-0 transition duration-300">
        <span class="sr-only">Spotify</span>
      </div>

      {{-- Mercedes-Benz --}}
      <div class="flex items-center justify-center">
        <img src="https://cdn.worldvectorlogo.com/logos/mercedes-benz-9.svg"
             alt="Mercedes-Benz"
             class="h-8 w-auto grayscale hover:grayscale-0 transition duration-300">
        <span class="sr-only">Mercedes-Benz</span>
      </div>

      {{-- Nike --}}
      <div class="flex items-center justify-center">
        <img src="https://cdn.worldvectorlogo.com/logos/nike-11.svg"
             alt="Nike"
             class="h-6 w-auto grayscale hover:grayscale-0 transition duration-300">
        <span class="sr-only">Nike</span>
      </div>

      {{-- BMW --}}
      <div class="flex items-center justify-center">
        <img src="https://cdn.worldvectorlogo.com/logos/bmw-5.svg"
             alt="BMW"
             class="h-8 w-auto grayscale hover:grayscale-0 transition duration-300">
        <span class="sr-only">BMW</span>
      </div>

      {{-- Red Sea Global --}}
      <div class="flex items-center justify-center">
        <img src="https://i.pinimg.com/1200x/d9/b8/ac/d9b8ac32db32d599c0f152d5d898cb40.jpg"
             alt="Red Sea Global"
             class="h-7 w-auto grayscale hover:grayscale-0 transition duration-300">
        <span class="sr-only">Red Sea Global</span>
      </div>

    </div>
  </div>
</section>




{{-- =================== TESTIMONIAL =================== --}}
<section class="bg-white">
  <div class="mx-auto max-w-3xl px-4 py-14 sm:px-6 lg:px-8">
    <figure class="rounded-2xl border bg-gray-50/60 p-6 md:p-8">
      <blockquote class="text-center">
        <p class="text-lg font-medium text-gray-900">“Áo jersey đẹp, giao nhanh, đóng gói kỹ. Sẽ ủng hộ T1Shop dài dài!”</p>
      </blockquote>
      <figcaption class="mt-4 text-center text-sm text-gray-600">— Khách hàng verified</figcaption>
    </figure>
  </div>
</section>

{{-- =================== NEWSLETTER =================== --}}
<section class="bg-gray-900">
  <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="grid gap-6 lg:grid-cols-2 items-center">
      <div>
        <h3 class="text-xl font-semibold text-white">Nhận tin sớm + ưu đãi riêng</h3>
        <p class="mt-1 text-sm text-white/70">Đăng ký để không bỏ lỡ drop mới và mã giảm giá.</p>
      </div>
      <form action="#" method="post" class="flex flex-col sm:flex-row gap-3 bg-gray-900/0">
        @csrf
        <label for="email" class="sr-only">Email</label>
        <input id="email" name="email" type="email" required
               class="w-full rounded-md border-0 px-4 py-3 text-sm text-gray-900 placeholder:text-gray-400 focus:ring-2 focus:ring-red-400"
               placeholder="you@example.com">
        <button class="inline-flex items-center justify-center rounded-md bg-red-600 px-5 py-3 text-sm font-medium text-white hover:bg-red-700">
          Đăng ký
        </button>
      </form>
    </div>
  </div>
</section>
@endsection
