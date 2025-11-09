@props(['type'=>'submit'])
<button type="{{ $type }}" {{ $attributes->merge([
 'class'=>'inline-flex items-center gap-2 rounded-md px-3 py-2 text-sm font-semibold text-white
          bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2
          disabled:opacity-50 disabled:cursor-not-allowed'
]) }}>{{ $slot }}</button>
