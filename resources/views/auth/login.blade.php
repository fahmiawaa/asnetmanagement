<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <header class="login-heading">
        <h1>Masuk ke ASNet Billing</h1>
        <p>Kelola tagihan, pelanggan, dan jaringan WiFi RT/RW Net.</p>
    </header>

    <form method="POST" action="{{ route('login') }}" class="login-form">
        @csrf

        <div class="login-field">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="login-field">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label class="login-remember" for="remember_me">
            <input id="remember_me" class="login-checkbox" type="checkbox" name="remember">
            <span>{{ __('Remember me') }}</span>
        </label>

        <div class="login-submit-row">
            @if (Route::has('password.request'))
                <a class="login-forgot" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="login-submit">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
