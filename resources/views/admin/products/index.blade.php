@extends('admin.layout')
@section('title','Sản phẩm')
@section('page_title','Sản phẩm')

@section('content')
  <div class="flex items-center justify-between mb-4">
    <form method="get" class="flex gap-2">
      <input name="q" value="{{ request('q') }}" placeholder="Tìm tên/slug…"
             class="border rounded px-3 py-2 w-64">
      <button class="px-3 py-2 border rounded">Tìm</button>
    </form>
    <a href="{{ route('admin.products.create') }}" class="px-3 py-2 bg-gray-900 text-white rounded">+ Thêm</a>
  </div>

  <div class="overflow-x-auto bg-white border rounded">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="p-2 text-left">ID</th>
          <th class="p-2 text-left">Tên</th>
          <th class="p-2 text-left">Giá</th>
          <th class="p-2 text-left">Danh mục</th>
          <th class="p-2"></th>
        </tr>
      </thead>
      <tbody>
        @forelse($products as $p)
          <tr class="border-t">
            <td class="p-2">{{ $p->id }}</td>
            <td class="p-2">{{ $p->name }}</td>
            <td class="p-2">{{ number_format($p->price) }}</td>
            <td class="p-2">{{ optional($p->category)->name }}</td>
            <td class="p-2 text-right">
              <a class="px-2 underline" href="{{ route('admin.products.edit',$p) }}">Sửa</a>
              <form class="inline" method="post" action="{{ route('admin.products.destroy',$p) }}"
                    onsubmit="return confirm('Xoá?')">
                @csrf @method('DELETE')
                <button class="px-2 text-red-600 underline">Xoá</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td class="p-4 text-center text-gray-500" colspan="5">Chưa có sản phẩm</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- ✅ Chỉ render links nếu là Paginator --}}
  @php
    $isPaginator = ($products instanceof \Illuminate\Contracts\Pagination\Paginator)
                || ($products instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator);
  @endphp
  @if($isPaginator)
    <div class="mt-4">
      {{ method_exists($products,'withQueryString') ? $products->withQueryString()->onEachSide(1)->links()
                                                    : $products->onEachSide(1)->links() }}
    </div>
  @endif
@endsection
