<x-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold text-gray-900 mb-8" data-aos="fade-down">Keranjang Belanja</h1>

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        @php
            $hasCartItems = count($cart) > 0;
            $hasActiveOrders = isset($activeOrders) && $activeOrders->count() > 0;
        @endphp

        @if($hasCartItems || $hasActiveOrders)
            @if($hasCartItems)
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Item Belum Dipesan</h2>
            <div class="flex flex-col lg:flex-row gap-8 mb-12">
                <!-- Cart Items -->
                <div class="w-full lg:w-2/3">
                    <div class="bg-white rounded-xl shadow-md overflow-hidden">
                        <ul class="divide-y divide-gray-200">
                            @foreach($cart as $id => $item)
                                <li class="p-6 flex flex-col sm:flex-row items-center gap-6 hover:bg-gray-50 transition-colors duration-300" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                    <div class="flex-shrink-0 w-24 h-24 sm:w-32 sm:h-32">
                                        <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover rounded-md">
                                    </div>
                                    <div class="flex-1 text-center sm:text-left">
                                        <h3 class="text-lg font-semibold text-gray-900 mb-1">
                                            <a href="{{ route('products.show', \Illuminate\Support\Str::slug($item['name'])) }}" class="hover:text-primary transition-colors">{{ $item['name'] }}</a>
                                        </h3>
                                        <div class="text-primary font-bold mb-4">Rp{{ number_format($item['price'], 0, ',', '.') }}</div>
                                        <div class="flex items-center justify-center sm:justify-start gap-4">
                                            <span class="text-gray-600 bg-gray-100 px-3 py-1 rounded-md">Qty: {{ $item['quantity'] }}</span>
                                            
                                            <form action="{{ route('cart.remove', $id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium transition-colors">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="text-lg font-bold text-gray-900 mt-4 sm:mt-0 text-right min-w-[120px]">
                                        Rp{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="w-full lg:w-1/3" data-aos="fade-left" data-aos-duration="600">
                    <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                        <h2 class="text-xl font-bold text-gray-900 mb-6 border-b pb-4">Ringkasan Pesanan</h2>
                        
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Pengiriman</span>
                                @if($total > 200000)
                                    <span class="text-green-500 font-medium">Gratis</span>
                                @else
                                    <span>Rp20.000</span>
                                @endif
                            </div>
                            <div class="border-t pt-4 flex justify-between items-center">
                                <span class="text-lg font-bold text-gray-900">Total Akhir</span>
                                <span class="text-2xl font-bold text-primary">
                                    @php
                                        $finalTotal = $total > 200000 ? $total : $total + 20000;
                                    @endphp
                                    Rp{{ number_format($finalTotal, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <form action="{{ route('checkout.process') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-[#25D366] hover:bg-green-600 text-white font-bold py-3 px-4 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="mr-2" viewBox="0 0 16 16">
                                    <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
                                </svg>
                                Checkout via WhatsApp
                            </button>
                        </form>
                        
                        <div class="mt-4 text-center">
                            <a href="{{ route('products.index') }}" class="text-sm text-primary hover:text-secondary font-medium transition-colors">
                                &larr; Lanjut Belanja
                            </a>
                        </div>
                    </div>
                </div>
                </div>
            </div>
            @endif

            @if($hasActiveOrders)
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Pesanan Aktif Anda</h2>
            <div class="bg-white rounded-xl shadow-md overflow-hidden mb-12">
                <ul class="divide-y divide-gray-200">
                    @foreach($activeOrders as $order)
                        <li class="p-6">
                            <div class="flex justify-between items-center border-b pb-4 mb-4">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">Order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</h3>
                                    <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                </div>
                                <div>
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'processing' => 'bg-blue-100 text-blue-800',
                                        ];
                                        $colorClass = $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800';
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $colorClass }}">
                                        {{ $order->status }}
                                    </span>
                                </div>
                            </div>
                            
                            <ul class="space-y-4">
                                @foreach($order->items as $item)
                                    <li class="flex items-center gap-4">
                                        <div class="w-16 h-16 bg-gray-100 rounded-md overflow-hidden">
                                            @if($item->product && $item->product->image_url)
                                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-semibold text-gray-900">{{ $item->product ? $item->product->name : 'Unknown' }}</p>
                                            <p class="text-sm text-gray-500">Qty: {{ $item->quantity }} x Rp{{ number_format($item->price, 0, ',', '.') }}</p>
                                        </div>
                                        <div class="font-bold text-gray-900">
                                            Rp{{ number_format($item->quantity * $item->price, 0, ',', '.') }}
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                            
                            <div class="mt-4 pt-4 border-t flex justify-between items-center text-lg font-bold">
                                <span>Total:</span>
                                <span class="text-primary">Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
            @endif
        @else
            <div class="bg-white p-16 text-center rounded-2xl shadow-md" data-aos="zoom-in">
                <div class="bg-gray-100 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-6">
                    <svg class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Keranjang Anda Kosong</h3>
                <p class="text-gray-500 mb-8 max-w-md mx-auto">Sepertinya Anda belum menambahkan produk apapun ke keranjang. Mari temukan pakaian favorit Anda!</p>
                <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary hover:bg-secondary transition duration-300">
                    Mulai Belanja
                </a>
            </div>
        @endif
    </div>
</x-layout>
