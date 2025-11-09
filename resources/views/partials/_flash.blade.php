{{-- resources/views/partials/flash.blade.php --}}
@php
  $flashMap = [
    'success' => ['bg' => 'bg-green-50',  'border'=>'border-green-200',  'text'=>'text-green-800',  'icon'=>'success', 'title'=>'Thành công'],
    'error'   => ['bg' => 'bg-red-50',    'border'=>'border-red-200',    'text'=>'text-red-800',    'icon'=>'error',   'title'=>'Có lỗi'],
    'warning' => ['bg' => 'bg-yellow-50', 'border'=>'border-yellow-200', 'text'=>'text-yellow-800', 'icon'=>'warning', 'title'=>'Chú ý'],
    'info'    => ['bg' => 'bg-blue-50',   'border'=>'border-blue-200',   'text'=>'text-blue-800',   'icon'=>'info',    'title'=>'Thông báo'],
    'status'  => ['bg' => 'bg-blue-50',   'border'=>'border-blue-200',   'text'=>'text-blue-800',   'icon'=>'info',    'title'=>'Trạng thái'],
  ];
@endphp

<div id="flash-root" class="mx-auto mt-4 max-w-7xl px-4 sm:px-6 lg:px-8 space-y-3">
  @foreach($flashMap as $key => $style)
    @if(session()->has($key))
      @php $messages = session($key); if(!is_array($messages)) $messages = [(string)$messages]; @endphp
      @foreach($messages as $msg)
        <div role="alert" class="relative flex items-start gap-3 rounded-md border {{ $style['border'] }} {{ $style['bg'] }} p-3 text-sm {{ $style['text'] }}">
          <div class="mt-0.5">
            @if($style['icon']==='success')
              <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.707a1 1 0 00-1.414-1.414L9 10.172 7.707 8.879a1 1 0 10-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
              </svg>
            @elseif($style['icon']==='error')
              <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M10 .5a9.5 9.5 0 100 19 9.5 9.5 0 000-19zM9 5h2v7H9V5zm0 9h2v2H9v-2z"/>
              </svg>
            @elseif($style['icon']==='warning')
              <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path d="M8.257 3.099c.765-1.36 2.721-1.36 3.486 0l6.514 11.592c.75 1.335-.213 2.994-1.743 2.994H3.486c-1.53 0-2.493-1.659-1.743-2.994L8.257 3.1z"/>
                <path d="M9 7h2v5H9V7zm0 6h2v2H9v-2z" fill="#fff"/>
              </svg>
            @else
              <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M18 10A8 8 0 11.001 10 8 8 0 0118 10zM9 9V5h2v4H9zm0 2h2v4H9v-4z"/>
              </svg>
            @endif
          </div>
          <div class="flex-1">
            <p class="font-medium">{{ $style['title'] }}</p>
            <p class="mt-0.5">{!! session('flash_is_html') ? $msg : e($msg) !!}</p>
          </div>
          <button type="button" class="absolute right-2 top-2 inline-flex size-6 items-center justify-center rounded hover:bg-black/5 focus:outline-none" data-close-flash>
            <span class="sr-only">Đóng</span>
            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/>
            </svg>
          </button>
        </div>
      @endforeach
    @endif
  @endforeach

  {{-- Validation errors --}}
  @if ($errors->any())
    <div role="alert" class="relative rounded-md border border-red-200 bg-red-50 p-3 text-sm text-red-800">
      <div class="flex items-start gap-3">
        <svg class="mt-0.5 size-5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
          <path fill-rule="evenodd" clip-rule="evenodd" d="M10 .5a9.5 9.5 0 100 19 9.5 9.5 0 000-19zM9 5h2v7H9V5zm0 9h2v2H9v-2z"/>
        </svg>
        <div>
          <p class="font-medium">Có {{ $errors->count() }} lỗi, vui lòng kiểm tra:</p>
          <ul class="mt-2 list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      </div>
      <button type="button" class="absolute right-2 top-2 inline-flex size-6 items-center justify-center rounded hover:bg-black/5 focus:outline-none" data-close-flash>
        <span class="sr-only">Đóng</span>
        <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
          <path fill-rule="evenodd" clip-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/>
        </svg>
      </button>
    </div>
  @endif
</div>

@push('scripts')
<script>
  (function() {
    const root = document.getElementById('flash-root');
    if (!root) return;
    root.addEventListener('click', function(e){
      const btn = e.target.closest('[data-close-flash]');
      if (!btn) return;
      const alert = btn.closest('[role="alert"]');
      if (alert) alert.remove();
    });
    // Tự ẩn sau 6s (trừ block lỗi validate)
    setTimeout(function(){
      root.querySelectorAll('[role="alert"]').forEach(function(el){
        if (el.querySelector('ul')) return; // có UL -> block validate, không auto-ẩn
        el.style.transition = 'opacity .2s ease';
        el.style.opacity = '0';
        setTimeout(()=> el.remove(), 250);
      });
    }, 6000);
  })();
</script>
@endpush
