{{-- resources/views/admin/users/index.blade.php --}}
@extends('admin.layout')

@section('title','Quản lý người dùng')

@section('content')
<div class="px-5 py-6">

  <div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold">Người dùng</h1>
    <a href="{{ route('admin.dashboard') }}" class="text-sm underline">Về Dashboard</a>
  </div>

  {{-- Lọc / Tìm kiếm --}}
  <form method="GET" class="mb-4 flex flex-wrap gap-3">
    <input name="q" value="{{ request('q') }}" class="border rounded px-3 py-2" placeholder="Tên, email…">
    <select name="per_page" class="border rounded px-3 py-2">
      @foreach([10,25,50,100] as $n)
        <option value="{{ $n }}" @selected((int)request('per_page',10)===$n)>{{ $n }}/trang</option>
      @endforeach
    </select>
    <button class="px-4 py-2 bg-black text-white rounded">Lọc</button>
  </form>

  {{-- Bảng --}}
  <div class="bg-white ring-1 ring-slate-200 rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-slate-50">
          <tr>
            <th class="px-4 py-3 text-left">ID</th>
            <th class="px-4 py-3 text-left">Tên</th>
            <th class="px-4 py-3 text-left">Email</th>
            <th class="px-4 py-3 text-left">Quyền</th>
            <th class="px-4 py-3 text-left">Ngày tạo</th>
            <th class="px-4 py-3 text-right">Thao tác</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @forelse($users as $u)
            <tr>
              <td class="px-4 py-3">#{{ $u->id }}</td>
              <td class="px-4 py-3">
                <div class="font-medium">{{ $u->name ?? '—' }}</div>
                @if(!empty($u->username))
                  <div class="text-xs text-slate-500">({{ $u->username }})</div>
                @endif
              </td>
              <td class="px-4 py-3">
                <a class="underline" href="mailto:{{ $u->email }}">{{ $u->email }}</a>
              </td>
              <td class="px-4 py-3">{{ ($u->is_admin ?? false) ? 'Admin' : 'User' }}</td>
              <td class="px-4 py-3">{{ optional($u->created_at)->format('d/m/Y H:i') }}</td>
              <td class="px-4 py-3 text-right">
                <div class="inline-flex gap-2">
                  {{-- toggle admin (nếu bạn xử lý ở AdminUser@update) --}}
                  <form method="POST" action="{{ route('admin.users.update', ['user' => $u->getKey()]) }}">
                    @csrf @method('PUT')
                    <input type="hidden" name="toggle_admin" value="1">
                    <button class="px-2 py-1 text-xs rounded border hover:bg-slate-50"
                            title="Chuyển quyền">
                      {{ ($u->is_admin ?? false) ? 'Bỏ Admin' : 'Set Admin' }}
                    </button>
                  </form>

                  {{-- xoá --}}
                  <form method="POST"
                        action="{{ route('admin.users.destroy', ['user' => $u->getKey()]) }}"
                        onsubmit="return confirm('Xoá người dùng #{{ $u->id }}?')">
                    @csrf @method('DELETE')
                    <button class="px-2 py-1 text-xs rounded border text-rose-700 hover:bg-rose-50">
                      Xoá
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-4 py-6 text-center text-slate-500">Không có người dùng.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- Phân trang --}}
  <div class="mt-4">
    {{ $users->appends(request()->query())->links() }}
  </div>
</div>
@endsection
