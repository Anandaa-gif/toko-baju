<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'yStore - Toko Pakaian Pria' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col min-h-screen">
    
    <!-- Navbar -->
    <nav class="bg-primary backdrop-blur-md border-b border-white/10 text-white shadow-lg sticky top-0 z-50 transition-all duration-300" data-aos="fade-down" data-aos-duration="800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold tracking-wider hover:text-accent transition-colors duration-300">
                        yStore
                    </a>
                    <div class="hidden md:ml-10 md:flex md:space-x-8">
                        <a href="{{ route('home') }}" class="text-white hover:text-accent font-medium transition-colors duration-300">Beranda</a>
                        <a href="{{ route('products.index') }}" class="text-white hover:text-accent font-medium transition-colors duration-300">Semua Produk</a>
                    </div>
                </div>
                
                <div class="flex items-center space-x-6">
                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="relative group">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:text-accent transition-colors duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        @php
                            $cartCount = count(session('cart', []));
                            $activeOrdersCount = 0;
                            if (auth()->check()) {
                                $activeOrdersCount = \App\Models\Order::where('user_id', auth()->id())
                                    ->whereIn('status', ['pending', 'processing'])
                                    ->count();
                            }
                            $totalBadge = $cartCount + $activeOrdersCount;
                        @endphp
                        @if($totalBadge > 0)
                            <span class="absolute -top-2 -right-2 bg-accent text-white text-xs font-bold px-1.5 py-0.5 rounded-full">
                                {{ $totalBadge }}
                            </span>
                        @endif
                    </a>

                    <!-- Auth Links -->
                    @guest
                        <div class="flex items-center space-x-3 border-l border-white/20 pl-6">
                            <a href="{{ route('login') }}" class="text-sm font-medium hover:text-accent transition-colors">Login</a>
                            <a href="{{ route('register') }}" class="text-sm font-medium bg-white text-primary px-3 py-1.5 rounded hover:bg-gray-100 transition-colors">Register</a>
                        </div>
                    @else
                        <div class="flex items-center space-x-3 border-l border-white/20 pl-6">
                            <a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('user.settings') }}" class="text-sm font-medium hover:text-accent transition-colors">
                                Halo, {{ strtok(auth()->user()->name, ' ') }}
                            </a>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative max-w-7xl mx-auto mt-4 mx-4 sm:mx-6 lg:mx-auto" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative max-w-7xl mx-auto mt-4 mx-4 sm:mx-6 lg:mx-auto" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white pt-10 pb-6 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row gap-8 lg:gap-16">
                <!-- Kolom Kiri: yStore -->
                <div class="md:w-1/3 lg:w-2/5">
                    <h3 class="text-2xl font-bold mb-4 text-primary tracking-wide">yStore</h3>
                    <p class="text-gray-400 text-sm leading-relaxed mb-2">
                        Lebih dari sekadar pakaian, yStore adalah wujud karakter dan kepercayaan diri.
                    </p>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        Temukan gaya premium Anda dalam setiap balutan koleksi eksklusif kami.
                    </p>
                </div>
                
                <!-- Kolom Kanan: Tautan & Kontak -->
                <div class="md:w-2/3 lg:w-3/5 flex flex-col sm:flex-row gap-8 lg:gap-16">
                    <div class="sm:w-1/3 lg:w-1/4">
                        <h4 class="font-bold mb-4">Tautan</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors duration-300">Beranda</a></li>
                        <li><a href="{{ route('products.index') }}" class="hover:text-primary transition-colors duration-300">Produk</a></li>
                        <li><a href="{{ route('cart.index') }}" class="hover:text-primary transition-colors duration-300">Keranjang</a></li>
                    </ul>
                </div>
                <div class="sm:flex-1 lg:w-3/4">
                    <h4 class="font-bold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li class="flex items-start">
                            <svg class="h-5 w-5 mr-2 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            <span>Jl. Talangsari RT 002 RW 001 Bloro Barat Besuki Situbondo Jawa Timur</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="h-5 w-5 mr-2 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                            <span>0821 3125 2417</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="h-5 w-5 mr-2 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            <span>ystore.official@gmail.com</span>
                        </li>
                    </ul>
                </div>
                </div> <!-- End Kolom Kanan -->
            </div>
        </div>
        
        <div class="bg-gray-900 mt-12 border-t border-gray-800">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 text-center text-sm text-gray-400">
                <p>&copy; {{ date('Y') }} yStore. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Widget -->
    @php
        $whatsappNumber = \App\Models\Setting::where('key', 'whatsapp_number')->first()->value ?? '6281234567890';
    @endphp
    <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" class="fixed bottom-6 right-6 bg-green-500 hover:bg-green-600 text-white p-4 rounded-full shadow-lg transition-transform transform hover:scale-110 flex items-center justify-center z-50">
        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
    </a>

    @livewireScripts

    <!-- AOS Script Initialization -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                once: true, // whether animation should happen only once - while scrolling down
                duration: 800, // values from 0 to 3000, with step 50ms
                easing: 'ease-out-cubic', // default easing for AOS animations
                offset: 50, // offset (in px) from the original trigger point
            });
        });
    </script>
</body>
</html>
