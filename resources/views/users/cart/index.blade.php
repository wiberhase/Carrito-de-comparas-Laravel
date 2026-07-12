<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 py-8">

        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Mi carrito</h1>

        @if (session('success'))
            <div class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 p-3 rounded-lg mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @forelse ($cart->items as $item)
            <div class="bg-white dark:bg-gray-800 dark:border dark:border-gray-700 rounded-xl shadow-sm dark:shadow-none p-4 mb-3 flex items-center gap-4">
                <img src="{{ $item->product->image ? asset('storage/'.$item->product->image) : 'https://placehold.co/100x100?text=Sin+imagen' }}"
                     alt="{{ $item->product->name }}"
                     class="w-20 h-20 object-cover rounded-lg shrink-0">

                <div class="flex-1 min-w-0">
                    <h2 class="font-semibold text-gray-800 dark:text-gray-100 truncate">{{ $item->product->name }}</h2>
                    <p class="text-gray-400 dark:text-gray-500 text-sm">${{ number_format($item->product->price, 2) }} c/u</p>

                    <form action="{{ route('users.cart.update', $item) }}" method="POST" class="flex items-center gap-2 mt-2">
                        @csrf
                        @method('PATCH')
                        <label class="text-sm text-gray-500 dark:text-gray-400">Cantidad:</label>
                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                               class="w-16 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-2 py-1 text-sm"
                               onchange="this.form.submit()">
                    </form>
                </div>

                <div class="text-right shrink-0">
                    <p class="font-bold text-gray-900 dark:text-white">${{ number_format($item->subtotal(), 2) }}</p>
                    <form action="{{ route('users.cart.remove', $item) }}" method="POST" class="mt-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 dark:text-red-400 text-sm hover:underline">Eliminar</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-16 bg-white dark:bg-gray-800 dark:border dark:border-gray-700 rounded-xl shadow-sm dark:shadow-none">
                <p class="text-gray-400 dark:text-gray-500 text-lg mb-4">Tu carrito está vacío.</p>
                <a href="{{ route('dashboard') }}" class="text-blue-600 dark:text-blue-400 hover:underline">Ver productos</a>
            </div>
        @endforelse

        @if ($cart->items->count())
            <div class="bg-white dark:bg-gray-800 dark:border dark:border-gray-700 rounded-xl shadow-sm dark:shadow-none p-6 mt-6 flex justify-between items-center">
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Total</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">${{ number_format($cart->total(), 2) }}</p>
                </div>
                <a href="{{ route('cash.checkout') }}" class="bg-gray-900 dark:bg-blue-950 text-white px-8 py-3 rounded-lg hover:bg-gray-700 dark:hover:bg-blue-900 transition font-medium">
                    Proceder al pago
                </a>
            </div>
        @endif

    </div>
</x-app-layout>