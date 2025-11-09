<section id="reviews" class="mt-10">
  <h3 class="text-base font-semibold text-gray-900">
    Đánh giá từ khách hàng ({{ $product->rating_count ?? $product->reviews_count ?? $reviews->total() }})
    — ⭐ {{ $product->rating_avg ?? $product->avg_rating ?? '0.00' }}
  </h3>

  <div class="mt-4 space-y-5">
    @forelse($reviews as $rv)
      <article class="border rounded p-3">
        <div class="flex items-center justify-between">
          <div class="font-medium">{{ $rv->user->name ?? 'User' }}</div>
          <div class="text-sm">⭐ {{ $rv->rating }}</div>
        </div>

        @if($rv->title)
          <h4 class="mt-1 font-semibold">{{ $rv->title }}</h4>
        @endif

        @if($rv->body)
          <p class="mt-1 text-sm text-gray-700">{{ $rv->body }}</p>
        @endif

        <div class="mt-2 text-xs text-gray-500">{{ $rv->created_at->diffForHumans() }}</div>

        @can('update', $rv)
          <form method="POST" action="{{ route('reviews.update', $rv) }}" class="inline-block mt-2">
            @csrf @method('PATCH')
            <button class="text-xs underline">Sửa nhanh</button>
          </form>
        @endcan

        @can('delete', $rv)
          <form method="POST" action="{{ route('reviews.destroy', $rv) }}"
                class="inline-block mt-2"
                onsubmit="return confirm('Xoá đánh giá này?')">
            @csrf @method('DELETE')
            <button class="text-xs text-red-600 underline">Xoá</button>
          </form>
        @endcan
      </article>
    @empty
      <p class="text-sm text-gray-500">Chưa có đánh giá.</p>
    @endforelse
  </div>

  <div class="mt-4">{{ $reviews->fragment('reviews')->links() }}</div>
</section>
