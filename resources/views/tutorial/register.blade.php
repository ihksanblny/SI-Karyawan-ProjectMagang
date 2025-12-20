<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tutorial Registrasi - PT Reno Abirama Sakti</title>

    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-900 text-gray-200 overflow-x-hidden">

    @include('partials._navbar')

    <main class="pt-32 pb-20">
        <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-down">
                <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">
                    Panduan <span class="text-red-500">Registrasi</span> Akun
                </h1>
                <p class="text-lg text-gray-400 max-w-2xl mx-auto">
                    Bergabunglah dengan sistem kami. Ikuti langkah-langkah berikut untuk membuat akun baru.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
                <!-- Connecting Line (Desktop) -->
                <div class="hidden md:block absolute top-1/2 left-0 w-full h-1 bg-gradient-to-r from-red-900/20 via-red-600/50 to-red-900/20 -translate-y-1/2 z-0"></div>

                <!-- Step 1 -->
                <div class="relative z-10 group" data-aos="fade-up" data-aos-delay="100">
                    <div class="bg-gray-800 rounded-2xl p-8 border border-gray-700 hover:border-red-500 transition-all duration-300 shadow-xl hover:shadow-red-500/20 h-full flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-gray-900 rounded-full flex items-center justify-center mb-6 border-2 border-red-500 group-hover:scale-110 transition-transform duration-300 shadow-lg shadow-red-500/30">
                            <i class="fa-solid fa-user-plus text-3xl text-red-500"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">1. Klik Tombol Register</h3>
                        <p class="text-gray-400">
                            Temukan tombol <span class="text-red-400 font-semibold">"Register"</span> di pojok kanan atas halaman utama, di sebelah tombol Login.
                        </p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative z-10 group" data-aos="fade-up" data-aos-delay="200">
                    <div class="bg-gray-800 rounded-2xl p-8 border border-gray-700 hover:border-red-500 transition-all duration-300 shadow-xl hover:shadow-red-500/20 h-full flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-gray-900 rounded-full flex items-center justify-center mb-6 border-2 border-red-500 group-hover:scale-110 transition-transform duration-300 shadow-lg shadow-red-500/30">
                            <i class="fa-solid fa-id-card text-3xl text-red-500"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">2. Isi Data Diri</h3>
                        <p class="text-gray-400">
                            Lengkapi formulir pendaftaran dengan <span class="text-white">Nama Lengkap</span>, <span class="text-white">Email</span>, dan <span class="text-white">Password</span> yang aman beserta <span class="text-white">Role</span> yang sesuai.
                        </p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative z-10 group" data-aos="fade-up" data-aos-delay="300">
                    <div class="bg-gray-800 rounded-2xl p-8 border border-gray-700 hover:border-red-500 transition-all duration-300 shadow-xl hover:shadow-red-500/20 h-full flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-gray-900 rounded-full flex items-center justify-center mb-6 border-2 border-red-500 group-hover:scale-110 transition-transform duration-300 shadow-lg shadow-red-500/30">
                            <i class="fa-solid fa-check-circle text-3xl text-red-500"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">3. Konfirmasi & Masuk</h3>
                        <p class="text-gray-400">
                            Klik tombol <span class="text-red-400 font-semibold">"Register"</span>. Akun Anda akan dibuat dan Anda akan diarahkan ke dashboard.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Visual Preview Section -->
            <div class="mt-20" data-aos="fade-up" data-aos-delay="400">
                <div class="bg-gray-800/50 rounded-3xl p-4 border border-gray-700 backdrop-blur-sm">
                    <div class="bg-gray-900 rounded-2xl overflow-hidden relative aspect-video flex items-center justify-center group">
                        <!-- Placeholder for Register Screen Visual -->
                        <div class="absolute inset-0 bg-gradient-to-br from-gray-800 to-gray-900 opacity-50"></div>
                        
                        <!-- Mockup Register Form -->
                        <div class="relative z-10 bg-gray-800 p-8 rounded-xl border border-gray-700 shadow-2xl max-w-sm w-full transform group-hover:scale-105 transition-transform duration-500">
                            <div class="h-8 w-32 bg-gray-700 rounded mb-6 animate-pulse"></div>
                            <div class="space-y-4">
                                <div>
                                    <div class="h-4 w-16 bg-gray-700 rounded mb-2"></div>
                                    <div class="h-10 w-full bg-gray-900 rounded border border-gray-600"></div>
                                </div>
                                <div>
                                    <div class="h-4 w-20 bg-gray-700 rounded mb-2"></div>
                                    <div class="h-10 w-full bg-gray-900 rounded border border-gray-600"></div>
                                </div>
                                <div>
                                    <div class="h-4 w-24 bg-gray-700 rounded mb-2"></div>
                                    <div class="h-10 w-full bg-gray-900 rounded border border-gray-600"></div>
                                </div>
                                <div>
                                    <div class="h-4 w-24 bg-gray-700 rounded mb-2"></div>
                                    <div class="h-10 w-full bg-gray-900 rounded border border-gray-600"></div>
                                </div>
                                <div class="h-10 w-full bg-red-600 rounded mt-6 shadow-lg shadow-red-600/20"></div>
                            </div>
                        </div>

                        <div class="absolute bottom-4 right-4 text-gray-500 text-sm italic">
                            *Visualisasi halaman registrasi
                        </div>
                    </div>
                </div>
            </div>

            <!-- Help Section -->
            <div class="mt-16 text-center" data-aos="fade-up">
                <h3 class="text-2xl font-bold text-white mb-4">Butuh Bantuan?</h3>
                <p class="text-gray-400 mb-8">
                    Jika Anda mengalami kesulitan saat mendaftar, tim support kami siap membantu.
                </p>
                <a href="mailto:admin@renoabirama.co.id" class="inline-flex items-center px-6 py-3 rounded-full bg-gray-800 text-white font-semibold border border-gray-600 hover:bg-red-600 hover:border-red-600 hover:shadow-lg hover:shadow-red-600/30 transition-all duration-300">
                    <i class="fa-solid fa-envelope mr-2"></i> Hubungi Support
                </a>
            </div>
        </div>
    </main>

    @include('partials._footer')

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
        });

        // Navbar Scroll Effect
        window.addEventListener("scroll", function () {
            const navbar = document.getElementById("navbar");
            if (window.scrollY > 50) {
                navbar.classList.add("scrolled");
                navbar.classList.add("bg-gray-900/90");
                navbar.classList.add("backdrop-blur-md");
                navbar.classList.add("shadow-lg");
            } else {
                navbar.classList.remove("scrolled");
                navbar.classList.remove("bg-gray-900/90");
                navbar.classList.remove("backdrop-blur-md");
                navbar.classList.remove("shadow-lg");
            }
        });
    </script>
</body>
</html>