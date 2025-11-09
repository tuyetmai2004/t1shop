{{-- resources/views/auth/login.blade.php --}}
<x-guest-layout>
  <!-- Session Status -->
  <x-auth-session-status class="mb-4" :status="session('status')" />

  <form method="POST" action="{{ route('login') }}" class="space-y-6">
    @csrf

    <!-- Email -->
    <div>
      <x-input-label for="email" :value="__('Email')" />
      <x-text-input id="email" class="block mt-1 w-full" type="email"
                    name="email" :value="old('email')" required autofocus autocomplete="username" />
      <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <!-- Password -->
    <div>
      <x-input-label for="password" :value="__('Password')" />
      <x-text-input id="password" class="block mt-1 w-full" type="password"
                    name="password" required autocomplete="current-password" />
      <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <!-- Remember + Forgot -->
    <div class="flex items-center justify-between">
      <label for="remember_me" class="inline-flex items-center gap-2">
        <input id="remember_me" type="checkbox"
               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
               name="remember">
        <span class="text-sm text-gray-600">{{ __('Remember me') }}</span>
      </label>

      @if (Route::has('password.request'))
        <a class="text-sm text-indigo-600 hover:text-indigo-500"
           href="{{ route('password.request') }}">
          {{ __('Forgot your password?') }}
        </a>
      @endif
    </div>

    <!-- Submit -->
    <x-primary-button class="w-full justify-center">
      {{ __('Log in') }}
    </x-primary-button>
    {{-- Nếu chưa có component, tạm dùng nút thuần:
    <button type="submit"
            class="w-full inline-flex justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white
                   hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
      {{ __('Log in') }}
    </button>
    --}}

    {{-- --- Social login: Google --- --}}
<div class="mt-6">
  {{-- Divider --}}
  <div class="flex items-center gap-3 mb-4">
    <div class="h-px flex-1 bg-gray-200"></div>
    <span class="text-xs uppercase tracking-wider text-gray-500">hoặc</span>
    <div class="h-px flex-1 bg-gray-200"></div>
  </div>

  {{-- Round Google button --}}
  <div class="flex justify-center">
    <a href="{{ route('google.redirect') }}"
       class="h-12 w-12 inline-flex items-center justify-center rounded-full border border-gray-300 bg-white
              hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
       title="Đăng nhập với Google" aria-label="Đăng nhập với Google">
      {{-- Google 'G' icon --}}
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 533.5 544" class="h-6 w-6">
        <path fill="#4285F4" d="M533.5 278.4c0-18.5-1.7-36.3-4.9-53.6H272v101.5h146.9c-6.3 34.1-25.2 63-53.7 82.4v68h86.9c50.8-46.8 81.4-116 81.4-198.3z"/>
        <path fill="#34A853" d="M272 544c72.9 0 134-24.1 178.6-65.3l-86.9-68c-24.1 16.2-55 25.8-91.7 25.8-70.6 0-130.5-47.6-151.9-111.5H30.4v69.9C74.7 490 167.4 544 272 544z"/>
        <path fill="#FBBC05" d="M120.1 324.9c-10.6-31.8-10.6-66.1 0-97.9v-69.9H30.4c-43.5 86.8-43.5 150.9 0 237.7l89.7-69.9z"/>
        <path fill="#EA4335" d="M272 107.7c39.6-.6 77.7 14.5 106.5 42.3l79.5-79.5C405.8 24.6 344.8 0 272 0 167.4 0 74.7 54 30.4 154.2l89.7 69.9C141.5 160.2 201.4 112.6 272 112.6z"/>
      </svg>
      <span class="sr-only">Đăng nhập với Google</span>
    </a>
  </div>
</div>

  </form>
</x-guest-layout>
