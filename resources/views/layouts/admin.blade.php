{{-- resources/views/admin/layout.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4">@yield('title','Admin')</h1>
    <nav class="nav">
      <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
      <a class="nav-link" href="{{ route('admin.products.index') }}">Products</a>
      <a class="nav-link" href="{{ route('admin.categories.index') }}">Categories</a>
      <a class="nav-link" href="{{ route('admin.orders.index') }}">Orders</a>
      <a class="nav-link" href="{{ route('admin.users.index') }}">Users</a>
    </nav>
  </div>
  @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
  @yield('admin-content')
</div>
@endsection
