@props(['name'=>null,'show'=>false,'maxWidth'=>'2xl'])
@php $sizes=['sm'=>'sm:max-w-sm','md'=>'sm:max-w-md','lg'=>'sm:max-w-lg','xl'=>'sm:max-w-xl','2xl'=>'sm:max-w-2xl'];
$max=$sizes[$maxWidth]??$sizes['2xl']; $key=$name? (string)$name : ''; @endphp
<div x-data="{open:@js((bool)$show)}"
     x-on:open-modal.window="if('{{$key}}'===''||$event.detail==='{{$key}}') open=true"
     x-on:close-modal.window="if('{{$key}}'===''||$event.detail==='{{$key}}') open=false"
     x-on:keydown.escape.window="open=false">
  <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
    <div class="fixed inset-0 bg-black/50" x-show="open" x-transition.opacity></div>
    <div x-show="open" x-transition
         class="relative w-full {{ $max }} mx-auto bg-white rounded-lg shadow-xl p-6 z-50">
      {{ $slot }}
    </div>
  </div>
</div>
