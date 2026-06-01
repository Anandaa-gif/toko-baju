<x-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Sidebar / Filter -->
            <div class="w-full md:w-1/4" data-aos="fade-right" data-aos-duration="600">
                <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24 transition-all hover:shadow-xl">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 border-b pb-2">Kategori</h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('products.index') }}" class="flex items-center text-gray-600 hover:text-primary transition-colors {{ !request('category') ? 'font-bold text-primary' : '' }}">
                                <span class="mr-2">■</span> Semua Kategori
                            </a>
                        </li>
                        @foreach($categories as $category)
                            <li>
                                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="flex items-center text-gray-600 hover:text-primary transition-colors {{ request('category') == $category->slug ? 'font-bold text-primary' : '' }}">
                                    <span class="mr-2">■</span> {{ $category->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="w-full md:w-3/4">
                <div class="flex items-center justify-between mb-8" data-aos="fade-down">
                    <h2 class="text-3xl font-bold text-gray-900">
                        @if(request('category'))
                            Produk Kategori: {{ $categories->firstWhere('slug', request('category'))->name }}
                        @else
                            Semua Produk
                        @endif
                    </h2>
                    <span class="text-gray-500">{{ $products->count() }} Produk</span>
                </div>
                
                @if($products->isEmpty())
                    <div class="bg-white p-12 text-center rounded-xl shadow-md" data-aos="zoom-in">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada produk</h3>
                        <p class="mt-1 text-sm text-gray-500">Belum ada produk untuk kategori ini.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($products as $product)
                            <div class="bg-white rounded-xl shadow-md overflow-hidden group hover:shadow-2xl hover:-translate-y-2 transition-all duration-300" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                <div class="relative overflow-hidden h-64">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    @if($product->is_new_arrival)
                                        <div class="absolute top-2 left-2 bg-primary text-white text-xs font-bold px-2 py-1 rounded-full uppercase tracking-wide">New</div>
                                    @endif
                                    @if($product->is_best_seller)
                                        <div class="absolute top-2 right-2 bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-1 rounded-full uppercase tracking-wide">Hot</div>
                                    @endif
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
                @endif
            </div>
        </div>
    </div>
</x-layout>
