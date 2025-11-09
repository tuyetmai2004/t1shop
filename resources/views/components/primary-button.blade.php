{{-- resources/views/components/primary-button.blade.php --}}
@props([
  'type' => 'submit',
  'disabled' => false,
])

<button
  type="{{ $type }}"
  {{ $disabled ? 'disabled' : '' }}
  {{ $attributes->merge([
    'class' =>
      'inline-flex items-center justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white '.
      'hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 '.
      'disabled:opacity-50 disabled:cursor-not-allowed transition'
  ]) }}
>
  {{ $slot }}
</button>
