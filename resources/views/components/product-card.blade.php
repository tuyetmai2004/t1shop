{{-- components/product-card.blade.php --}}
@php
  // Chấp nhận cả $product hoặc $p khi include
  $product = $product ?? ($p ?? null);
@endphp

@if($product)
<a href="{{ route('products.show', $product) }}" class="block group relative border rounded-lg p-3">
  @if($product->is_on_sale ?? false)
    <span class="absolute top-2 left-2 bg-red-600 text-white text-xs font-semibold px-2 py-1 rounded">
      -{{ $product->effective_discount_percent }}%
    </span>
  @endif

  <img
    src="{{ $product->image_url_resolved ?? $product->image_url ?? asset('images/placeholder.png') }}"
    class="w-full aspect-square object-cover rounded mb-3"
    alt="{{ $product->name }}"
  >

  <div class="text-sm line-clamp-2 mb-1">{{ $product->name }}</div>

  <div class="flex items-center gap-2">
    @if($product->is_on_sale ?? false)
      <span class="text-red-600 font-semibold">{{ number_format($product->final_price) }}₫</span>
      <span class="text-gray-400 line-through text-sm">{{ number_format($product->price) }}₫</span>
    @else
      <span class="font-semibold">{{ number_format($product->price) }}₫</span>
    @endif
  </div>
</a>
@else
  {{-- Trường hợp include sai biến, hiển thị fallback nhỏ để debug --}}
  <div class="p-3 text-xs text-red-600 border rounded">Không có biến $product / $p</div>
@endif
