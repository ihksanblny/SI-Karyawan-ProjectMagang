<nav id="navbar" class="fixed w-full z-50 top-0 transition-all duration-300">
    <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-24">
            <a href="/" class="text-2xl font-bold text-white transition-transform hover:scale-105">
                PT <span class="text-red-500">Reno Abirama Sakti</span>
            </a>

            <div class="flex items-center space-x-4">
                 @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2 rounded-md bg-white/10 text-white font-semibold hover:bg-white hover:text-gray-900 transition-all duration-300">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('tutorial.login') }}" class="hidden sm:block px-3 py-2 text-gray-300 hover:text-white font-medium transition-colors duration-300">
                            Cara Login
                        </a>
                        <a href="{{ route('tutorial.register') }}" class="hidden sm:block px-3 py-2 text-gray-300 hover:text-white font-medium transition-colors duration-300">
                            Cara Daftar
                        </a>
                        <a href="{{ route('login') }}" class="hidden sm:block px-4 py-2 rounded-md text-white font-semibold hover:bg-white/10 transition-colors duration-300">
                            Log in
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2 rounded-md bg-red-600 text-white font-semibold hover:bg-red-700 shadow-lg shadow-red-600/30 transition-all duration-300 transform hover:scale-105">
                                Register
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </div>
</nav>