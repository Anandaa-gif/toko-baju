<x-layout>
    <!-- Hero Section -->
    <div class="relative bg-white overflow-hidden shadow-sm">
        <div class="max-w-7xl mx-auto">
            <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32 pt-10 sm:pt-16 lg:pt-20">
                <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                    <div class="sm:text-center lg:text-left" data-aos="fade-right">
                        <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                            <span class="block xl:inline">Tingkatkan Gaya</span>
                            <span class="block text-primary">Percaya Diri Anda</span>
                        </h1>
                        <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                            Koleksi pakaian pria terbaik untuk setiap kesempatan. Tampil trendi dengan pilihan outfit premium dari yStore.
                        </p>
                        <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start" data-aos="fade-up" data-aos-delay="200">
                            <div class="rounded-md shadow-lg hover:shadow-xl transition-shadow duration-300 transform hover:scale-105">
                                <a href="{{ route('products.index') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary hover:bg-secondary transition-colors duration-300 md:py-4 md:text-lg">
                                    Belanja Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2" data-aos="fade-left" data-aos-delay="100">
            <img class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full" src="https://images.unsplash.com/photo-1490578474895-699cd4e2cf59?w=800&q=80" alt="Men's fashion">
        </div>
    </div>

    <!-- Promo Banner -->
    <div class="bg-accent mt-8 mb-12 shadow-lg" data-aos="flip-up" data-aos-offset="50">
        <div class="max-w-7xl mx-auto py-3 px-3 sm:px-6 lg:px-8">
            <div class="flex items-center justify-center flex-wrap">
                <div class="w-0 flex-1 flex items-center justify-center">
                    <span class="flex p-2 rounded-lg bg-secondary">
                        <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                        </svg>
                    </span>
                    <p class="ml-3 font-medium text-white truncate text-center md:text-lg">
                        <span>Promo Spesial: Belanja di atas Rp200.000 GRATIS ONGKIR!</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Best Seller Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex items-center justify-between mb-8" data-aos="fade-right">
            <h2 class="text-3xl font-bold text-gray-900 border-b-4 border-primary pb-2 inline-block">Best Seller</h2>
            <a href="{{ route('products.index') }}" class="text-secondary hover:text-accent font-medium hidden sm:block">Lihat Semua &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($bestSellers as $product)
                <div class="bg-white rounded-xl shadow-md overflow-hidden group hover:shadow-2xl hover:-translate-y-2 transition-all duration-300" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="relative overflow-hidden h-64">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute top-2 right-2 bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-1 rounded-full uppercase tracking-wide">
                            Hot
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="text-xs text-gray-500 mb-1">{{ $product->category->name }}</div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2 truncate group-hover:text-primary transition-colors">
                            <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                        </h3>
                        <div class="flex items-center justify-between mt-4">
                            <span class="text-xl font-bold text-gray-900">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-gray-100 p-2 rounded-full text-gray-600 hover:bg-primary hover:text-white transition-colors duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Category Section -->
    <div class="bg-white py-16 mt-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12" data-aos="fade-down">Belanja Berdasarkan Kategori</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($categories as $category)
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="relative rounded-2xl overflow-hidden h-48 group shadow-md hover:shadow-2xl hover:-translate-y-2 transition-all duration-300" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 150 }}">
                        <div class="absolute inset-0 bg-black opacity-40 group-hover:opacity-30 transition-opacity duration-300 z-10"></div>
                        @php
                            // Assigning placeholder images for categories based on name for visual appeal
                            $img = 'https://images.unsplash.com/photo-1617137984095-74e4e5e3613f?w=600&q=80'; // default
                            if($category->slug == 't-shirts') $img = 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&q=80';
                            if($category->slug == 'shirts') $img = 'https://images.unsplash.com/photo-1596755094514-f87e32f85e2c?w=600&q=80';
                            if($category->slug == 'pants') $img = 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=600&q=80';
                        @endphp
                        <img src="{{ $img }}" alt="{{ $category->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 z-20 flex items-center justify-center">
                            <h3 class="text-3xl font-bold text-white tracking-wider bg-black bg-opacity-30 px-6 py-2 rounded-lg">{{ $category->name }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- New Arrival Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex items-center justify-between mb-8" data-aos="fade-right">
            <h2 class="text-3xl font-bold text-gray-900 border-b-4 border-secondary pb-2 inline-block">New Arrival</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($newArrivals as $product)
                <div class="bg-white rounded-xl shadow-md overflow-hidden group hover:shadow-2xl hover:-translate-y-2 transition-all duration-300" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="relative overflow-hidden h-64">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute top-2 left-2 bg-primary text-white text-xs font-bold px-2 py-1 rounded-full uppercase tracking-wide">
                            New
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="text-xs text-gray-500 mb-1">{{ $product->category->name }}</div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2 truncate group-hover:text-primary transition-colors">
                            <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                        </h3>
                        <div class="flex items-center justify-between mt-4">
                            <span class="text-xl font-bold text-gray-900">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-gray-100 p-2 rounded-full text-gray-600 hover:bg-secondary hover:text-white transition-colors duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>
