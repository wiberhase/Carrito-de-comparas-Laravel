<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 py-8">

        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Mi tienda</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Gestiona tus productos y ventas</p>
            </div>
            <a href="{{ route('vendor.productos.create') }}" class="bg-blue-950 dark:bg-blue-900 text-white px-4 py-2.5 rounded-lg hover:bg-blue-900 dark:hover:bg-blue-800 transition font-medium text-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Nuevo producto
            </a>
        </div>

        {{-- Métricas rápidas --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-white dark:bg-gray-800 dark:border dark:border-gray-700 rounded-xl p-5 shadow-sm dark:shadow-none">
                <p class="text-sm text-gray-500 dark:text-gray-400">Productos activos</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $products->count() }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 dark:border dark:border-gray-700 rounded-xl p-5 shadow-sm dark:shadow-none">
                <p class="text-sm text-gray-500 dark:text-gray-400">Sin stock</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $products->where('stock', 0)->count() }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 dark:border dark:border-gray-700 rounded-xl p-5 shadow-sm dark:shadow-none">
                <p class="text-sm text-gray-500 dark:text-gray-400">Valor en inventario</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">${{ number_format($products->sum(fn($p) => $p->price * $p->stock), 2) }}</p>
            </div>
        </div>

        {{-- Tabla de productos --}}
        <div class="bg-white dark:bg-gray-800 dark:border dark:border-gray-700 rounded-xl shadow-sm dark:shadow-none overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700">
                <h2 class="font-semibold text-gray-800 dark:text-gray-100">Mis productos</h2>
            </div>

            @if ($products->isEmpty())
                <div class="text-center py-16">
                    <p class="text-gray-400 dark:text-gray-500">Aún no tienes productos publicados.</p>
                </div>
            @else
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-900/40 text-gray-500 dark:text-gray-400">
                        <tr>
                            <th class="text-left px-6 py-3 font-medium">Producto</th>
                            <th class="text-left px-6 py-3 font-medium">Precio</th>
                            <th class="text-left px-6 py-3 font-medium">Stock</th>
                            <th class="text-right px-6 py-3 font-medium">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach ($products as $product)
                            <tr>
                                <td class="px-6 py-3 flex items-center gap-3">
                                    <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/40x40?text=•' }}"
                                         class="w-10 h-10 object-cover rounded-lg bg-gray-100 dark:bg-gray-700">
                                    <span class="text-gray-800 dark:text-gray-200">{{ $product->name }}</span>
                                </td>
                                <td class="px-6 py-3 text-gray-700 dark:text-gray-300">${{ number_format($product->price, 2) }}</td>
                                <td class="px-6 py-3">
                                    <span class="{{ $product->stock > 0 ? 'text-green-600 dark:text-green-400' : 'text-red-500 dark:text-red-400' }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <a href="{{ route('vendor.productos.edit', $product) }}" class="text-blue-600 dark:text-blue-400 hover:underline">Editar</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

    </div>
</x-app-layout>