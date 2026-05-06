<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-4">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Đăng nhập</h2>
        <p class="text-gray-600 text-sm">Truy cập tài khoản E-Learning của bạn</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="'Mật khẩu'" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ghi nhớ tôi</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6">
            @if (Route::has('password.request'))
                <a class="text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500" href="{{ route('password.request') }}">
                    Quên mật khẩu?
                </a>
            @endif

            <x-primary-button>
                Đăng nhập
            </x-primary-button>
        </div>
    </form>

    <!-- Sign Up Link -->
    <div class="mt-6 pt-6 border-t border-gray-200">
        <div class="text-center">
            <p class="text-sm text-gray-600">
                Bạn chưa có tài khoản?
                <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700 transition">
                    Đăng ký ngay
                </a>
            </p>
        </div>
    </div>
</x-guest-layout>
