{{-- resources/views/partials/_scripts.blade.php --}}
{{-- Đặt include này NGAY TRƯỚC </body> trong layout --}}

{{-- Khu vực để view con @push('scripts') --}}
@stack('scripts')

{{-- Helpers chung toàn site --}}
<script>
  // Lấy CSRF token cho JS
  window.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  // Nếu dự án có axios, set header mặc định
  if (window.axios) {
    window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    if (window.csrfToken) {
      window.axios.defaults.headers.common['X-CSRF-TOKEN'] = window.csrfToken;
    }
  }

  // Submit form có data-confirm="Bạn chắc không?"
  document.addEventListener('click', function(e){
    const btn = e.target.closest('[data-confirm]');
    if (!btn) return;
    const msg = btn.getAttribute('data-confirm') || 'Are you sure?';
    if (!confirm(msg)) {
      e.preventDefault();
      e.stopPropagation();
    }
  }, { passive: false });

  // Ngăn double-submit
  document.addEventListener('submit', function(e){
    const form = e.target;
    if (form.dataset.submitted) { e.preventDefault(); return; }
    form.dataset.submitted = 'true';
    setTimeout(() => { delete form.dataset.submitted; }, 3000);
  });

  // Polyfill fetch kèm CSRF (nếu cần)
  (function(){
    if (!window.csrfToken) return;
    const _fetch = window.fetch;
    window.fetch = function(resource, init = {}) {
      init.headers = new Headers(init.headers || {});
      if (!init.headers.has('X-CSRF-TOKEN')) {
        init.headers.set('X-CSRF-TOKEN', window.csrfToken);
      }
      init.headers.set('X-Requested-With', 'XMLHttpRequest');
      return _fetch(resource, init);
    };
  })();
</script>
