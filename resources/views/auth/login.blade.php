<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6 text-center">
        <h3 class="text-xl font-extrabold text-slate-800">Selamat Datang</h3>
        <p class="text-xs text-slate-500 mt-1">Masuk untuk melindungi karya digital Anda</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Email atau Username" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Masukkan email Anda" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" placeholder="Masukkan kata sandi" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between text-xs">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-slate-350 bg-slate-50 text-blue-600 focus:ring-blue-500 focus:ring-opacity-50" name="remember">
                <span class="ms-2 text-slate-500">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-blue-600 hover:underline font-semibold" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <!-- Action Button and Signup Prompt -->
        <div class="pt-2 space-y-4">
            <x-primary-button class="w-full py-3">
                {{ __('Masuk') }}
            </x-primary-button>
            
            <p class="text-center text-xs text-slate-500">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-blue-600 hover:underline font-bold">
                    Daftar di sini
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
