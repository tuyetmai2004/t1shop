@props(['type'=>'button'])
<button type="{{ $type }}" {{ $attributes->merge([
 'class'=>'inline-flex items-center gap-2 rounded-md px-3 py-2 text-sm font-semibold
          border border-gray-300 bg-white text-gray-700 hover:bg-gray-50
          focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2
          disabled:opacity-50 disabled:cursor-not-allowed'
]) }}>{{ $slot }}</button>
