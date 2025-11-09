@extends('admin.layout')
@section('title','Danh mục')
@section('page_title','Danh mục')

@section('content')
  <div class="flex items-center justify-between mb-4">
    <form method="get" class="flex gap-2">
      <input name="q" value="{{ request('q') }}" placeholder="Tìm tên/slug…"
             class="border rounded px-3 py-2 w-64">
      <button class="px-3 py-2 border rounded">Tìm</button>
    </form>
    <a href="{{ route('admin.categories.create') }}" class="px-3 py-2 bg-gray-900 text-white rounded">+ Thêm</a>
  </div>

  <div class="overflow-x-auto bg-white border rounded">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="p-2 text-left">ID</th>
          <th class="p-2 text-left">Tên</th>
          <th class="p-2 text-left">Slug</th>
          <th class="p-2 text-left">Trạng thái</th>
          <th class="p-2 text-left">Số SP</th>
          <th class="p-2"></th>
        </tr>
      </thead>
      <tbody>
        @forelse($categories as $c)
          <tr class="border-t">
            <td class="p-2">{{ $c->id }}</td>
            <td class="p-2">
              <div class="font-medium">{{ $c->name }}</div>
              @if(!empty($c->description))
                <div class="text-xs text-gray-500 line-clamp-2">{{ $c->description }}</div>
              @endif
            </td>
            <td class="p-2">
              <span class="px-2 py-1 bg-gray-100 rounded text-xs font-mono">{{ $c->slug }}</span>
            </td>
            <td class="p-2">
              @php $active = (bool)($c->active ?? $c->is_active ?? true); @endphp
              @if($active)
                <span class="px-2 py-1 rounded text-xs bg-emerald-50 text-emerald-700 border border-emerald-200">Hiển thị</span>
              @else
                <span class="px-2 py-1 rounded text-xs bg-gray-100 text-gray-600 border border-gray-200">Ẩn</span>
              @endif
            </td>
            <td class="p-2">
              {{ (int)($c->products_count ?? 0) }}
            </td>
            <td class="p-2 text-right">
              <a class="px-2 underline" href="{{ route('admin.categories.edit', $c) }}">Sửa</a>
              <form class="inline" method="post" action="{{ route('admin.categories.destroy', $c) }}"
                    onsubmit="return confirm('Xoá danh mục này?')">
                @csrf @method('DELETE')
                <button class="px-2 text-red-600 underline">Xoá</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td class="p-4 text-center text-gray-500" colspan="6">Chưa có danh mục</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $categories->withQueryString()->links() }}</div>
@endsection
