<x-app-layout>
    <div class="max-w-2xl mx-auto px-4 py-8">

        <div class="mb-6">
            <a href="{{ route('users.cart.index') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 inline-flex items-center gap-1 mb-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Volver al carrito
            </a>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Finalizar compra</h1>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 p-4 rounded-lg mb-6 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white dark:bg-gray-800 dark:border dark:border-gray-700 rounded-xl shadow-sm dark:shadow-none mb-6 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700">
                <h2 class="font-semibold text-gray-800 dark:text-gray-100">Resumen del pedido</h2>
            </div>

            <div class="px-6 divide-y divide-gray-100 dark:divide-gray-700">
                @foreach ($cart->items as $item)
                    <div class="flex items-center gap-3 py-3">
                        <img src="{{ $item->product->image ? asset('storage/'.$item->product->image) : 'https://placehold.co/48x48?text=•' }}"
                             class="w-12 h-12 object-cover rounded-lg bg-gray-100 dark:bg-gray-700 shrink-0">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-800 dark:text-gray-200 truncate">{{ $item->product->name }}</p>
                            <p class="text-xs text-gray-400 dark:text-gray-500">Cantidad: {{ $item->quantity }}</p>
                        </div>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">${{ number_format($item->subtotal(), 2) }}</span>
                    </div>
                @endforeach
            </div>

            <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/40 flex justify-between items-center">
                <span class="font-semibold text-gray-700 dark:text-gray-300">Total</span>
                <span class="text-xl font-bold text-gray-900 dark:text-white">${{ number_format($cart->total(), 2) }}</span>
            </div>
        </div>

        <form
            action="{{ route('cash.pay') }}"
            method="POST"
            x-data="{
                method: '{{ old('payment_method', 'efectivo') }}',
                cardNumber: '{{ old('card_number') }}',
                cardExpiry: '{{ old('card_expiry') }}',

                formatCardNumber() {
                    let digits = this.cardNumber.replace(/\D/g, '').slice(0, 16);
                    this.cardNumber = digits.replace(/(\d{4})(?=\d)/g, '$1 ').trim();
                },
                formatExpiry() {
                    let digits = this.cardExpiry.replace(/\D/g, '').slice(0, 4);
                    if (digits.length >= 3) {
                        this.cardExpiry = digits.slice(0, 2) + '/' + digits.slice(2);
                    } else {
                        this.cardExpiry = digits;
                    }
                }
            }"
            class="bg-white dark:bg-gray-800 dark:border dark:border-gray-700 rounded-xl shadow-sm dark:shadow-none p-6 space-y-5"
        >
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Dirección de envío</label>
                <input type="text" name="address" value="{{ old('address') }}"
                       placeholder="Calle, número, colonia, ciudad"
                       class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-500 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Teléfono</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                       placeholder="Ej. 55 1234 5678"
                       class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-500 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition" required>
            </div>

            {{-- Método de pago --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Método de pago</label>
                <div class="grid grid-cols-2 gap-3">
                    <label
                        class="relative flex items-center gap-2 border rounded-lg px-3 py-2.5 cursor-pointer transition"
                        :class="method === 'efectivo'
                            ? 'border-blue-500 bg-blue-50 dark:bg-blue-950 dark:border-blue-500'
                            : 'border-gray-300 dark:border-gray-600'"
                    >
                        <input type="radio" name="payment_method" value="efectivo" x-model="method" class="accent-blue-600">
                        <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span class="text-sm text-gray-700 dark:text-gray-200">Efectivo</span>
                    </label>

                    <label
                        class="relative flex items-center gap-2 border rounded-lg px-3 py-2.5 cursor-pointer transition"
                        :class="method === 'tarjeta'
                            ? 'border-blue-500 bg-blue-50 dark:bg-blue-950 dark:border-blue-500'
                            : 'border-gray-300 dark:border-gray-600'"
                    >
                        <input type="radio" name="payment_method" value="tarjeta" x-model="method" class="accent-blue-600">
                        <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-sm text-gray-700 dark:text-gray-200">Tarjeta</span>
                    </label>
                </div>
            </div>

            {{-- Campos de tarjeta (solo si el método es tarjeta) --}}
            <div x-show="method === 'tarjeta'" x-collapse x-cloak class="space-y-4 border-t border-gray-100 dark:border-gray-700 pt-5">

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Número de tarjeta</label>
                    <div class="relative">
                        <input type="text" name="card_number" x-model="cardNumber" @input="formatCardNumber()"
                               placeholder="1234 5678 9012 3456" maxlength="19" inputmode="numeric"
                               :required="method === 'tarjeta'"
                               class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-500 rounded-lg pl-3 pr-11 py-2.5 text-sm font-mono tracking-wider focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition">
                        <svg class="w-5 h-5 absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Vencimiento</label>
                        <input type="text" name="card_expiry" x-model="cardExpiry" @input="formatExpiry()"
                               placeholder="MM/AA" maxlength="5" inputmode="numeric"
                               :required="method === 'tarjeta'"
                               class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-500 rounded-lg px-3 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">CVV</label>
                        <input type="password" name="card_cvv"
                               placeholder="123" maxlength="4" inputmode="numeric"
                               :required="method === 'tarjeta'"
                               class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-500 rounded-lg px-3 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Nombre del titular</label>
                    <input type="text" name="card_holder" value="{{ old('card_holder') }}"
                           placeholder="Como aparece en la tarjeta"
                           :required="method === 'tarjeta'"
                           class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-500 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition">
                </div>

                <p class="flex items-center gap-1.5 text-xs text-gray-400 dark:text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Tus datos están protegidos y encriptados
                </p>
            </div>

            <button type="submit" class="w-full bg-gray-900 dark:bg-blue-950 text-white py-3 rounded-lg hover:bg-gray-700 dark:hover:bg-blue-900 transition font-medium flex items-center justify-center gap-2">
                Confirmar pedido
                <span class="opacity-75">— ${{ number_format($cart->total(), 2) }}</span>
            </button>
        </form>
    </div>
</x-app-layout>