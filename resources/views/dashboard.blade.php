<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                @if(request('search'))
                    Resultados para "{{ request('search') }}"
                @else
                    Productos destacados
                @endif
            </h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">{{ $products->total() }} productos disponibles</p>
        </div>

        @if (session('success'))
            <div class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 p-3 rounded-lg mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
    @forelse ($products as $product)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm hover:shadow-md dark:shadow-none dark:border dark:border-gray-700 transition-shadow overflow-hidden flex flex-col group">

            <a href="{{ route('products.show', $product) }}" class="block">
                <div class="aspect-square bg-gray-100 dark:bg-gray-700 overflow-hidden">
                    <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/400x400?text=Sin+imagen' }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
            </a>

            <div class="p-4 flex flex-col flex-1">
                <a href="{{ route('products.show', $product) }}" class="block">
                    <h2 class="font-semibold text-gray-800 dark:text-gray-100 line-clamp-1 hover:text-blue-600 dark:hover:text-blue-400">{{ $product->name }}</h2>
                    <p class="text-gray-400 dark:text-gray-500 text-xs mt-1 line-clamp-2">{{ $product->description }}</p>
                    @if ($product->discount_percentage)
    <p class="text-xs text-gray-400 dark:text-gray-500 line-through mt-2">${{ number_format($product->compare_at_price, 2) }}</p>
    <div class="flex items-center gap-2">
        <p class="text-lg font-bold text-gray-900 dark:text-white">${{ number_format($product->price, 2) }}</p>
        <span class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs font-semibold px-1.5 py-0.5 rounded">
            {{ $product->discount_percentage }}%
        </span>
    </div>
@else
    <p class="text-lg font-bold text-gray-900 dark:text-white mt-2">${{ number_format($product->price, 2) }}</p>
@endif
                </a>

              
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-16">
            <p class="text-gray-400 dark:text-gray-500 text-lg">No se encontraron productos.</p>
        </div>
    @endforelse
</div>

        <div class="mt-10">
            {{ $products->links() }}
        </div>

    </div>
</x-app-layout>