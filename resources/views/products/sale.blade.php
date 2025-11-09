{{-- resources/views/products/sale.blade.php --}}
@extends('layouts.app')
@section('title','Sản phẩm giảm giá')
@section('content')
<h1 class="text-xl font-semibold mb-4">Sản phẩm đang giảm giá</h1>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
  @foreach($products as $p)
    @include('components.product-card', ['p' => $p])
  @endforeach
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection







