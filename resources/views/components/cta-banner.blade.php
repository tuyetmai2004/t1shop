{{-- resources/views/components/cta-banner.blade.php --}}
@props([
  'title',
  'subtitle' => null,
  'img'      => null,
  'href'     => '#',
  'cta'      => 'Xem',
])

@php
  use Illuminate\Support\Str;

  /**
   * Chuẩn hoá đường dẫn ảnh:
   * - http(s) hoặc //            -> dùng nguyên
   * - bắt đầu bằng /             -> asset(ltrim(...))
   * - public/storage|storage/... -> asset('storage/...') (bỏ tiền tố public/)
   * - public/images|images/...   -> asset($raw) (ảnh nằm trực tiếp trong public)
   * - còn lại (đường dẫn tương đối) -> coi như file đã put vào storage/app/public
   */
  $raw = trim((string) ($img ?? ''));
  if ($raw === '') {
      $src = asset('images/placeholder.png');
  } elseif (Str::startsWith($raw, ['http://','https://','//'])) {
      $src = $raw;
  } elseif (Str::startsWith($raw, ['/'])) {
      $src = asset(ltrim($raw, '/'));
  } elseif (Str::startsWith($raw, ['public/storage/', 'storage/'])) {
      $clean = Str::of($raw)->replaceFirst('public/', '')->ltrim('/');
      $src   = asset($clean); // => /storage/...
  } elseif (Str::startsWith($raw, ['public/images/', 'images/', 'img/', 'assets/'])) {
      $src = asset(Str::of($raw)->replaceFirst('public/', '')->toString());
  } else {
      // ví dụ: products/abc.jpg -> /storage/products/abc.jpg
      $rel = ltrim(preg_replace('#^public/#', '', $raw), '/');
      $src = asset('storage/' . $rel);
  }

  $isLink = $href && $href !== '#';
  $baseClasses = 'relative block overflow-hidden rounded-2xl group focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400/60';
@endphp

@if($isLink)
  <a href="{{ $href }}" {{ $attributes->merge(['class' => $baseClasses]) }}>
    <img
      src="{{ $src }}"
      alt="{{ $title }}"
      loading="lazy"
      decoding="async"
      class="h-64 w-full object-cover sm:h-80 transition-transform duration-300 group-hover:scale-[1.02] will-change-transform"
    />
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
    <div class="absolute inset-0 flex flex-col justify-end p-6 text-white">
      <h3 class="text-xl font-bold">{{ $title }}</h3>
      @if($subtitle)
        <p class="mt-1 text-sm text-white/85">{{ $subtitle }}</p>
      @endif
      <span class="mt-3 inline-flex w-max items-center rounded-md bg-white/10 px-4 py-2 text-sm font-medium group-hover:bg-white/20">
        {{ $cta }}
      </span>
    </div>
  </a>
@else
  <div {{ $attributes->merge(['class' => $baseClasses]) }}>
    <img
      src="{{ $src }}"
      alt="{{ $title }}"
      loading="lazy"
      decoding="async"
      class="h-64 w-full object-cover sm:h-80 transition-transform duration-300 group-hover:scale-[1.02] will-change-transform"
    />
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
    <div class="absolute inset-0 flex flex-col justify-end p-6 text-white">
      <h3 class="text-xl font-bold">{{ $title }}</h3>
      @if($subtitle)
        <p class="mt-1 text-sm text-white/85">{{ $subtitle }}</p>
      @endif
      <a href="{{ $href ?? '#' }}" class="mt-3 inline-flex w-max items-center rounded-md bg-white/10 px-4 py-2 text-sm font-medium hover:bg-white/20">
        {{ $cta }}
      </a>
    </div>
  </div>
@endif
