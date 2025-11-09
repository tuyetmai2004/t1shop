{{-- resources/views/products/partials/reviews/index.blade.php --}}

@php
  // Lấy số liệu tổng quan từ product (hỗ trợ cả 2 tên cột tuỳ DB)
  $total = $product->rating_count ?? $product->reviews_count ?? ($reviews->total() ?? 0);
  $avg   = number_format((float)($product->rating_avg ?? $product->avg_rating ?? 0), 2);
@endphp

<section id="reviews" class="mt-10">
  <header class="mb-4">
    <h3 class="text-base font-semibold text-gray-900">
      Đánh giá từ khách hàng ({{ $total }}) — ⭐ {{ $avg }}
    </h3>
    <p class="text-sm text-gray-600">Chia sẻ cảm nhận của bạn về sản phẩm này.</p>
  </header>

  {{-- FORM: viết/cập nhật đánh giá --}}
  @includeIf('products.partials.reviews.form', [
    'product'  => $product,
    'myReview' => $myReview ?? null,
  ])

  <hr class="my-6 border-gray-200"/>

  {{-- LIST: danh sách đánh giá --}}
  @includeIf('products.partials.reviews.list', [
    'product' => $product,
    'reviews' => $reviews,
  ])
</section>
