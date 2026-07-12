<x-app-layout>
    <div class="max-w-2xl mx-auto px-4 py-16 text-center">

        <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
            <svg class="w-10 h-10 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">¡Pedido confirmado!</h1>
        <p class="text-gray-500 dark:text-gray-400 mb-8">
            Tu pedido <span class="font-medium text-gray-700 dark:text-gray-300">#{{ $order->id }}</span> ha sido registrado correctamente.
        </p>

        <div class="bg-white dark:bg-gray-800 dark:border dark:border-gray-700 rounded-xl shadow-sm dark:shadow-none text-left mb-6 overflow-hidden">

            <div class="p-6 bg-gray-50 dark:bg-gray-900/40 border-b border-gray-100 dark:border-gray-700">
                <p class="text-sm text-gray-500 dark:text-gray-400">Total pagado</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">${{ number_format($order->total, 2) }}</p>
            </div>

            <div class="p-6 space-y-4">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 shrink-0 rounded-lg bg-blue-50 dark:bg-blue-950 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Dirección de envío</p>
                        <p class="text-gray-800 dark:text-gray-200 font-medium">{{ $order->address }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 shrink-0 rounded-lg bg-blue-50 dark:bg-blue-950 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Método de pago</p>
                        <p class="text-gray-800 dark:text-gray-200 font-medium capitalize">{{ $order->payment_method }}</p>
                    </div>
                </div>
            </div>
        </div>

        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 bg-gray-900 dark:bg-blue-950 text-white px-6 py-3 rounded-lg hover:bg-gray-700 dark:hover:bg-blue-900 transition font-medium">
            Seguir comprando
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
        </a>
    </div>
</x-app-layout>