{{-- resources/views/contact/create.blade.php --}}
@extends('layouts.app')
@section('title','Liên hệ / Góp ý')

@section('content')
<div class="max-w-xl mx-auto">

  {{-- Flash success --}}
  @if(session('success'))
    <div class="p-3 mb-4 bg-green-100 border border-green-300 rounded">
      {{ session('success') }}
    </div>
  @endif

  {{-- Hiển thị lỗi tổng quát (nếu có) --}}
  @if ($errors->any())
    <div class="p-3 mb-4 bg-red-50 border border-red-300 rounded">
      <ul class="list-disc pl-5 space-y-1 text-red-700">
        @foreach ($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- Khối thông tin người dùng / nhắc đăng nhập --}}
  @auth
    <div class="p-3 mb-4 bg-gray-50 rounded border">
      <p><b>Người gửi:</b> {{ auth()->user()->name }} — {{ auth()->user()->email }}</p>
    </div>
  @else
    <div class="p-3 mb-4 bg-yellow-50 border border-yellow-300 rounded">
      <p class="mb-2">
        Bạn cần <a href="{{ route('login') }}" class="underline font-semibold">đăng nhập</a> để gửi liên hệ.
      </p>
      <div class="flex gap-2">
        <a href="{{ route('login') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Đăng nhập</a>
        @if (Route::has('register'))
          <a href="{{ route('register') }}" class="px-4 py-2 bg-gray-200 rounded">Đăng ký</a>
        @endif
      </div>
    </div>
  @endauth

  {{-- Form chỉ render khi đã đăng nhập --}}
  @auth
    <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
      @csrf

      {{-- Honeypot chống bot đơn giản --}}
      <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">

      <div>
        <label class="block text-sm font-medium">Chủ đề (tuỳ chọn)</label>
        <input name="subject" value="{{ old('subject') }}" class="w-full border rounded p-2">
        @error('subject')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
      </div>

      <div>
        <label class="block text-sm font-medium">SĐT (tuỳ chọn)</label>
        <input name="phone" value="{{ old('phone') }}" class="w-full border rounded p-2">
        @error('phone')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
      </div>

      <div>
        <label class="block text-sm font-medium">Nội dung</label>
        <textarea name="message" rows="6" minlength="10" required class="w-full border rounded p-2">{{ old('message') }}</textarea>
        @error('message')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
      </div>

      <button class="px-4 py-2 bg-blue-600 text-white rounded">Gửi</button>
    </form>
  @endauth

</div>
@endsection
