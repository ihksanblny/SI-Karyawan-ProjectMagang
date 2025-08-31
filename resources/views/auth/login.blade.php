<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="space-y-6">
        
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-white">
                Selamat Datang Kembali 👋
            </h2>
            <p class="mt-2 text-sm text-gray-400">
                Masuk untuk melanjutkan ke dashboard Anda.
            </p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10 8a3 3 0 100-6 3 3 0 000 6zM3.465 14.493a1.23 1.23 0 00.41 1.412A9.957 9.957 0 0010 18c2.31 0 4.438-.784 6.131-2.1.43-.333.604-.903.41-1.412A6.962 6.962 0 0010 11.5c-2.25 0-4.244.99-5.535 2.993z" />
                        </svg>
                    </span>
                    <x-text-input id="login" type="text" name="login" :value="old('login')" 
                                  required autofocus 
                                  placeholder="Email atau Username" 
                                  class="w-full pl-10" />
                </div>
                <x-input-error :messages="$errors->get('login')" class="mt-2" />
            </div>

            <div>
                <label for="password" class="sr-only">Password</label>
                <div class="flex">
                    <div class="relative flex-grow">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" clip-rule="evenodd" />
                            </svg>
                        </span>
                        <x-text-input id="password" type="password" name="password" required 
                                      placeholder="Password" 
                                      class="w-full pl-10 rounded-r-none" />
                    </div>
                    <x-primary-button type="submit" class="rounded-l-none">
                        {{ __('Log In') }}
                    </x-primary-button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between text-sm">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-500 text-red-600 shadow-sm focus:ring-red-500 bg-gray-700" name="remember">
                    <span class="ml-2 text-gray-300">{{ __('Ingat saya') }}</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="font-medium text-gray-300 hover:text-red-500 hover:underline">
                        Lupa password?
                    </a>
                @endif
            </div>
        </form>

        <p class="pt-2 text-sm text-center text-gray-400">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-medium text-red-500 hover:underline">
                Daftar di sini
            </a>
        </p>
    </div>
</x-guest-layout>