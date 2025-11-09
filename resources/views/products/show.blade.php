{{-- resources/views/products/show.blade.php --}}
@extends('layouts.app')

@php
  use Illuminate\Support\Str;
  use Illuminate\Support\Facades\Gate;
@endphp

@section('title', $product->name)

@push('meta')
  <meta name="description" content="{{ Str::limit(strip_tags($product->description ?? ''), 150) }}">
@endpush

@section('content')
@php
  $mainImg   = $product->image_url_resolved;
  $gallery   = collect($product->images ?? [])
                ->filter()->map(fn($x) => is_string($x) ? $x : null)
                ->prepend($product->image)->unique()
                ->map(fn($raw) => Str::of((string)$raw)->replace('\\','/')->startsWith(['http://','https://']) ? $raw : $mainImg)
                ->take(6);

  $priceText = $product->price_text ?? (number_format((float)($product->price ?? 0), 0, ',', '.') . ' ₫');
  $updatedAt = optional($product->updated_at)->format('F j, Y');

  // Dữ liệu đánh giá
  $avg     = round((float)($product->rating_avg ?? $product->reviews()->avg('rating') ?? 0), 1);
  $count   = (int)($product->rating_count ?? $product->reviews()->count());
  $reviews = isset($reviews) ? $reviews : $product->reviews()->latest()->paginate(10);
@endphp

<div class="bg-white">
  <div class="pt-6">

    {{-- Flash / Errors --}}
    @if(session('success'))
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-2 text-sm text-green-800">
          {{ session('success') }}
        </div>
      </div>
    @endif
    @if($errors->any())
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm text-red-800">
          {{ $errors->first() }}
        </div>
      </div>
    @endif

    {{-- Breadcrumb --}}
    <nav aria-label="Breadcrumb" class="mb-6">
      <ol role="list" class="mx-auto flex max-w-7xl items-center space-x-2 px-4 sm:px-6 lg:px-8">
        <li><a href="{{ route('home') }}" class="mr-2 text-sm font-medium text-gray-900">Trang chủ</a></li>
        @if($product->category)
          <li>
            <a href="{{ route('categories.show', $product->category->slug) }}" class="mr-2 text-sm font-medium text-gray-900">
              {{ $product->category->name }}
            </a>
          </li>
        @endif
        <li class="text-sm text-gray-500">{{ $product->name }}</li>
      </ol>
    </nav>

    {{-- Top section --}}
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
      {{-- Image --}}
      <div class="overflow-hidden rounded-xl ring-1 ring-gray-200">
        <div class="bg-gradient-to-br from-red-600 to-gray-900 p-8 sm:p-12">
          <img src="{{ $mainImg }}" alt="{{ $product->name }}" class="mx-auto w-full max-w-lg rounded-md shadow-lg object-cover">
        </div>

        @if($gallery->count() > 1)
          <div class="grid grid-cols-5 gap-2 p-3">
            @foreach($gallery as $img)
              <a href="{{ $img }}" target="_blank" class="block overflow-hidden rounded border border-gray-200">
                <img src="{{ $img }}" alt="{{ $product->name }}" class="h-20 w-full object-cover">
              </a>
            @endforeach
          </div>
        @endif
      </div>

      {{-- Details --}}
      <div class="space-y-6">
        <div>
          <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">{{ $product->name }}</h1>
          <p class="text-sm text-gray-500">
            Version {{ $product->version ?? '1.0' }}
            <span class="mx-1">•</span>
            Updated {{ $updatedAt ?? 'recently' }}
          </p>
          {{-- rating summary ngắn --}}
          <div class="mt-1 flex items-center gap-2 text-sm">
            <div class="flex">
              @for($i=1;$i<=5;$i++)
                <span class="{{ $i <= floor($avg) ? 'text-amber-500' : 'text-gray-300' }}">★</span>
              @endfor
            </div>
            <span class="text-gray-700 font-medium">{{ number_format($avg,1) }}</span>
            <span class="text-gray-500">({{ $count }} đánh giá)</span>
          </div>
        </div>

        <p class="text-gray-600">
          {{ Str::limit(strip_tags($product->short_description ?? $product->description ?? ''), 220) }}
        </p>

        {{-- Price + Actions --}}
        <div class="flex flex-wrap items-center gap-3">
          {{-- Add to cart --}}
          <form action="{{ route('cart.add.product', $product) }}" method="POST" class="flex items-center gap-3">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <label for="qty" class="text-sm text-gray-600">Số lượng</label>
            <input id="qty" type="number" name="qty" value="1" min="1" class="w-24 rounded-md border-gray-300 text-sm">
            <button type="submit"
              class="inline-flex items-center rounded-md border border-gray-200 bg-gray-50 px-5 py-2.5 text-sm font-semibold text-gray-900 hover:border-red-200 hover:bg-red-50 hover:text-red-700">
              Thêm vào giỏ
            </button>
          </form>

          {{-- Buy now --}}
          <form action="{{ route('cart.add.product', $product) }}?go=checkout" method="POST">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="qty" value="1">
            <button type="submit" class="inline-flex items-center rounded-md bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-red-700">
              Mua ngay — {{ $priceText }}
            </button>
          </form>

          <a href="{{ $mainImg }}" target="_blank"
             class="inline-flex items-center rounded-md border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            Xem trước
          </a>
        </div>

        {{-- Highlights --}}
        <div class="rounded-lg border border-gray-200 p-4">
          <h3 class="text-sm font-medium text-gray-900">Highlights</h3>
          <ul class="mt-3 list-disc space-y-1 pl-5 text-sm text-gray-600">
            @forelse(($product->highlights ?? []) as $h)
              <li>{{ $h }}</li>
            @empty
              <li>Chất liệu bền bỉ, hoàn thiện đẹp</li>
              <li>Phù hợp bộ sưu tập T1</li>
              <li>Bảo hành theo chính sách cửa hàng</li>
            @endforelse
          </ul>
        </div>
      </div>
    </div>

  </div>
</div>

{{-- ===================== REVIEWS ===================== --}}
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pb-16">
  <div class="mt-12 border-t border-gray-200 pt-8">

    {{-- Tổng quan --}}
    <div class="mb-4">
      <div class="flex items-center gap-3">
        <div class="text-3xl font-bold text-gray-900">{{ number_format($avg,1) }}</div>
        <div class="flex items-center">
          @for ($i=1; $i<=5; $i++)
            <span class="{{ $i <= floor($avg) ? 'text-amber-500' : 'text-gray-300' }}">★</span>
          @endfor
        </div>
        <div class="text-sm text-gray-500">({{ $count }} đánh giá)</div>
      </div>
    </div>

    {{-- Form đánh giá (nếu đủ điều kiện) --}}
    @auth
      @php
        // ✅ Policy nhận Product model, không phải id
        $canReview = Gate::check('create', [\App\Models\Review::class, $product]);
        $myReview  = \App\Models\Review::where(['user_id'=>auth()->id(),'product_id'=>$product->id])->first();
      @endphp
      @if ($canReview)
        <div class="rounded-xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm">
          <h4 class="text-base font-semibold text-gray-900">
            {{ $myReview ? 'Cập nhật đánh giá của bạn' : 'Đánh giá sản phẩm' }}
          </h4>

          <form method="post" class="mt-3"
                action="{{ $myReview ? route('reviews.update', $myReview) : route('products.reviews.store', $product) }}">
            @csrf
            @if ($myReview) @method('PATCH') @endif

            <style>
              .star { cursor:pointer; font-size:22px; color:#e5e7eb }
              .star.active { color:#f59e0b }
            </style>
            <div id="ratingWrap" class="mt-1">
              <input type="hidden" name="rating" id="ratingVal" value="{{ (int)($myReview->rating ?? 5) }}">
              @for ($i=1; $i<=5; $i++)
                <span class="star {{ ($myReview->rating ?? 5) >= $i ? 'active' : '' }}" data-v="{{ $i }}">★</span>
              @endfor
            </div>

            <script>
              (function(){
                const wrap = document.getElementById('ratingWrap'); if(!wrap) return;
                const input = document.getElementById('ratingVal');
                wrap.querySelectorAll('.star').forEach(s=>{
                  s.addEventListener('click', ()=>{
                    const v = parseInt(s.dataset.v||'0',10); input.value=v;
                    wrap.querySelectorAll('.star').forEach(x=>x.classList.toggle('active', parseInt(x.dataset.v,10)<=v));
                  });
                });
              })();
            </script>

            <input name="title" value="{{ old('title', $myReview->title ?? '') }}"
                   placeholder="Tiêu đề" class="mt-2 w-full rounded-md border-gray-300 p-2 text-sm">
            <textarea name="body" rows="3" placeholder="Cảm nhận của bạn..."
                      class="mt-2 w-full rounded-md border-gray-300 p-2 text-sm">{{ old('body', $myReview->body ?? '') }}</textarea>

            <button class="mt-3 rounded-md bg-black px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">
              {{ $myReview ? 'Cập nhật' : 'Gửi đánh giá' }}
            </button>
          </form>
        </div>
      @endif
    @endauth

    {{-- Danh sách đánh giá --}}
    <div class="mt-6 rounded-xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm">
      <h4 class="text-base font-semibold text-gray-900">Đánh giá từ khách hàng</h4>

      <div class="mt-4 space-y-4">
        @forelse ($reviews as $rv)
          <div class="border-b border-gray-100 pb-4 last:border-0">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2">
                @for ($i=1; $i<=5; $i++)
                  <span class="{{ $i <= $rv->rating ? 'text-amber-500' : 'text-gray-300' }}">★</span>
                @endfor
                <strong class="text-sm">{{ $rv->title ?: 'Không tiêu đề' }}</strong>
              </div>
              <div class="text-xs text-gray-500">
                {{ $rv->user->name ?? 'Người dùng' }} • {{ $rv->created_at->format('d/m/Y') }}
              </div>
            </div>
            @if($rv->body)
              <p class="mt-2 text-sm text-gray-700">{{ $rv->body }}</p>
            @endif

            @can('delete', $rv)
              <form method="post" action="{{ route('reviews.destroy', $rv) }}"
                    onsubmit="return confirm('Xoá đánh giá này?')" class="mt-2">
                @csrf @method('DELETE')
                <button class="text-xs text-red-600 hover:underline">Xoá đánh giá</button>
              </form>
            @endcan
          </div>
        @empty
          <div class="text-sm text-gray-500">Chưa có đánh giá nào.</div>
        @endforelse
      </div>

      <div class="mt-4">{{ method_exists($reviews,'links') ? $reviews->links() : '' }}</div>
    </div>

  </div>
</div>
@endsection
