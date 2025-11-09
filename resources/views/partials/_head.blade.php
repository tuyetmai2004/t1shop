{{-- resources/views/partials/_head.blade.php --}}
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">

{{-- CSRF cho mọi fetch/axios --}}
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>
  @hasSection('title')
    @yield('title') — {{ config('app.name', 'T1Shop') }}
  @else
    {{ config('app.name', 'T1Shop') }}
  @endif
</title>

<meta name="description" content="@yield('meta_description', 'T1Shop - Mua sắm thời trang, phụ kiện giá tốt.')">
<link rel="canonical" href="{{ url()->current() }}">
<meta name="theme-color" content="#111827">

@php
  // dùng lại 1 biến cho gọn
  $fullTitle = View::hasSection('title')
      ? trim($__env->yieldContent('title')) . ' — ' . config('app.name', 'T1Shop')
      : config('app.name', 'T1Shop');
  $fullDesc = $__env->yieldContent('meta_description', 'T1Shop - Mua sắm thời trang, phụ kiện giá tốt.');
@endphp

{{-- Open Graph --}}
<meta property="og:site_name" content="{{ config('app.name', 'T1Shop') }}">
<meta property="og:type" content="@yield('og_type', 'website')">
<meta property="og:title" content="@yield('og_title', $fullTitle)">
<meta property="og:description" content="@yield('og_description', $fullDesc)">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">

{{-- Twitter Card --}}
<meta name="twitter:card" content="summary_large_image">

{{-- Fonts --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">

{{-- Favicon --}}
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

{{-- Vite --}}
@vite(['resources/css/app.css', 'resources/js/app.js'])

@stack('meta')
@stack('styles')
@stack('head')
