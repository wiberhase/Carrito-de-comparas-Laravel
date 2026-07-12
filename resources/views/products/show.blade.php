<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">

        <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 mb-6 inline-block">← Volver al catálogo</a>

        <div class="grid grid-cols-1 lg:grid-cols-[auto_1fr_320px] gap-8 items-start">

            {{-- COLUMNA 1: CARRUSEL --}}
            @php
                $allImages = collect();

                if ($product->image) {
                    $allImages->push(asset('storage/'.$product->image));
                }

                foreach ($product->images as $img) {
                    $allImages->push($img->path);
                }

                if ($allImages->isEmpty()) {
                    $allImages->push('https://placehold.co/600x600?text=Sin+imagen');
                }
            @endphp

            <div x-data="{
                images: {{ Js::from($allImages) }},
                current: 0
            }" class="flex gap-3">

                <template x-if="images.length > 1">
                    <div class="flex flex-col gap-2 w-16 shrink-0 max-h-[480px] overflow-y-auto">
                        <template x-for="(img, index) in images" :key="index">
                            <button
                                @mouseenter="current = index"
                                @click="current = index"
                                class="w-16 h-16 rounded-lg overflow-hidden border-2 shrink-0 transition"
                                :class="current === index ? 'border-gray-900 dark:border-blue-400' : 'border-gray-200 dark:border-gray-700 hover:border-gray-400 dark:hover:border-gray-500'">
                                <img :src="img" class="w-full h-full object-cover">
                            </button>
                        </template>
                    </div>
                </template>

                <div class="w-full lg:w-[420px] aspect-square bg-gray-100 dark:bg-gray-800 rounded-xl overflow-hidden relative">
                    <template x-for="(img, index) in images" :key="index">
                        <img :src="img" x-show="current === index"
                             class="w-full h-full object-contain absolute inset-0">
                    </template>
                </div>
            </div>

            {{-- COLUMNA 2: INFO --}}
            <div class="min-w-0">
                <p class="text-xs text-gray-400 dark:text-gray-500">Vendido por {{ $product->user->name ?? 'Tienda' }}</p>
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white mt-1">{{ $product->name }}</h1>

                <div class="flex items-center gap-1 mt-2 text-sm text-gray-500 dark:text-gray-400">
                    <span>{{ $product->stock > 0 ? 'Stock disponible' : 'Sin stock' }}</span>
                </div>

                <div class="mt-4">
                    @if ($product->discount_percentage)
                        <div class="flex items-center gap-2">
                            <span class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs font-semibold px-1.5 py-0.5 rounded">
                                {{ $product->discount_percentage }}% OFF
                            </span>
                            <p class="text-sm text-gray-400 dark:text-gray-500 line-through">
                                ${{ number_format($product->compare_at_price, 2) }}
                            </p>
                        </div>
                        <p class="text-4xl font-light text-gray-900 dark:text-white mt-1">${{ number_format($product->price, 2) }}</p>
                    @else
                        <p class="text-4xl font-light text-gray-900 dark:text-white">${{ number_format($product->price, 2) }}</p>
                    @endif
                </div>

                <div class="border-t dark:border-gray-700 my-6"></div>

                <h2 class="font-semibold text-gray-800 dark:text-gray-100 mb-2">Descripción</h2>
                <p class="text-gray-600 dark:text-gray-400 whitespace-pre-line">{{ $product->description ?: 'Sin descripción disponible.' }}</p>
            </div>

            {{-- COLUMNA 3: CAJA DE COMPRA --}}
            <div class="lg:sticky lg:top-20">
                <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-5 bg-white dark:bg-gray-800 shadow-sm dark:shadow-none">

                    @if ($product->stock > 0)
                        <p class="text-green-600 dark:text-green-400 text-sm font-medium mb-1">Stock disponible</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                            Cantidad: <span class="text-gray-800 dark:text-gray-200 font-medium">{{ $product->stock }} disponibles</span>
                        </p>

                        @auth
                            <form action="{{ route('products.buy-now', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-blue-600 dark:bg-blue-700 text-white py-3 rounded-lg hover:bg-blue-700 dark:hover:bg-blue-600 transition font-medium mb-3">
                                    Comprar ahora
                                </button>
                            </form>
                            <form action="{{ route('users.cart.add', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-blue-100 dark:bg-blue-950 text-blue-700 dark:text-blue-300 py-3 rounded-lg hover:bg-blue-200 dark:hover:bg-blue-900 transition font-medium flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    Agregar al carrito
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="w-full text-center bg-blue-600 dark:bg-blue-700 text-white py-3 rounded-lg block hover:bg-blue-700 dark:hover:bg-blue-600 transition font-medium">
                                Inicia sesión para comprar
                            </a>
                        @endauth
                    @else
                        <p class="text-red-500 dark:text-red-400 text-sm font-medium mb-4">Producto sin stock</p>
                        <button disabled class="w-full bg-gray-200 dark:bg-gray-700 text-gray-400 dark:text-gray-500 py-3 rounded-lg cursor-not-allowed">
                            No disponible
                        </button>
                    @endif

                    <div class="border-t dark:border-gray-700 mt-5 pt-4 space-y-3 text-sm text-gray-600 dark:text-gray-400">
                        <div class="flex gap-2">
                            <span>🔄</span>
                            <span><strong class="text-gray-800 dark:text-gray-200">Devolución gratis.</strong> Tienes 30 días desde que lo recibes.</span>
                        </div>
                        <div class="flex gap-2">
                            <span>🛡️</span>
                            <span><strong class="text-gray-800 dark:text-gray-200">Compra Protegida.</strong> Recibe el producto que esperas o te devolvemos tu dinero.</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        @if ($related->count())
            <div class="mt-12">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">También te puede interesar</h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-5">
                    @foreach ($related as $item)
                        <a href="{{ route('products.show', $item) }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm hover:shadow-md dark:shadow-none dark:border dark:border-gray-700 transition-shadow overflow-hidden block group">
                            <div class="aspect-square bg-gray-100 dark:bg-gray-700 overflow-hidden">
                                <img src="{{ $item->image ? asset('storage/'.$item->image) : 'https://placehold.co/300x300?text=Sin+imagen' }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            </div>
                            <div class="p-3">
                                <h3 class="font-medium text-gray-800 dark:text-gray-100 text-sm line-clamp-1">{{ $item->name }}</h3>
                                <p class="font-bold text-gray-900 dark:text-white mt-1">${{ number_format($item->price, 2) }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</x-app-layout>