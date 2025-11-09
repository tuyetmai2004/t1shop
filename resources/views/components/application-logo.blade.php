{{-- resources/views/components/application-logo.blade.php --}}
@props(['imgClass' => 'h-10 w-auto'])

<a href="{{ url('/') }}" {{ $attributes->merge(['class' => 'inline-flex items-center']) }}>
  @if (file_exists(public_path('logo.svg')))
    <img src="{{ asset('logo.svg') }}"
         alt="{{ config('app.name', 'App') }}"
         class="{{ $imgClass }}">
  @else
    <span class="text-xl font-bold text-indigo-600">
      {{ config('app.name', 'App') }}
    </span>
  @endif
</a>
