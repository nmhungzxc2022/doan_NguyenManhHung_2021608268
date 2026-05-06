<x-guest-layout>
    <div class="mb-4">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Đăng ký</h2>
        <p class="text-gray-600 text-sm">Tạo tài khoản E-Learning để bắt đầu học</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="'Tên đầy đủ'" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="'Email'" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="'Mật khẩu'" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="'Xác nhận mật khẩu'" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <x-primary-button>
                Đăng ký
            </x-primary-button>
        </div>
    </form>

    <!-- Login Link -->
    <div class="mt-6 pt-6 border-t border-gray-200">
        <div class="text-center">
            <p class="text-sm text-gray-600">
                Đã có tài khoản?
                <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700 transition">
                    Đăng nhập
                </a>
            </p>
        </div>
    </div>
</x-guest-layout>
