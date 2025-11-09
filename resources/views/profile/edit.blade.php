{{-- resources/views/profile/edit.blade.php --}}
@extends('layouts.app') {{-- nếu layout public của bạn tên khác, đổi cho khớp: vd 'layout' hoặc 'app' --}}
@section('title','Hồ sơ')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
  @if(session('ok'))
    <div class="mb-4 p-3 rounded bg-green-100 border border-green-200">{{ session('ok') }}</div>
  @endif

  {{-- Thông tin hồ sơ --}}
  <div class="bg-white border rounded shadow-sm p-6 mb-6">
    <h2 class="text-lg font-semibold mb-4">Thông tin hồ sơ</h2>

    <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
      @csrf @method('PATCH')

      <div>
        <label class="block text-sm font-medium text-gray-700">Tên</label>
        <input name="name" value="{{ old('name', $user->name) }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-gray-500 focus:border-gray-500">
        @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-gray-500 focus:border-gray-500">
        @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">Mật khẩu mới (tuỳ chọn)</label>
          <input type="password" name="password"
                 class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-gray-500 focus:border-gray-500">
          @error('password') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Xác nhận mật khẩu</label>
          <input type="password" name="password_confirmation"
                 class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-gray-500 focus:border-gray-500">
        </div>
      </div>

      <button class="inline-flex items-center px-4 py-2 rounded-md text-white bg-gray-900 hover:bg-black">
        Lưu thay đổi
      </button>
    </form>
  </div>

  {{-- Khu vực nguy hiểm: xoá tài khoản --}}
  <div class="bg-white border rounded shadow-sm p-6">
    <h3 class="text-base font-semibold mb-2 text-red-600">Khu vực nguy hiểm</h3>
    <p class="text-sm text-gray-600 mb-4">Xoá tài khoản sẽ không thể khôi phục.</p>
    <form method="POST" action="{{ route('profile.destroy') }}"
          onsubmit="return confirm('Bạn chắc chắn muốn xoá tài khoản?');">
      @csrf @method('DELETE')
      <button class="inline-flex items-center px-4 py-2 rounded-md text-white bg-red-600 hover:bg-red-700">
        Xoá tài khoản
      </button>
    </form>
  </div>
</div>
@endsection
