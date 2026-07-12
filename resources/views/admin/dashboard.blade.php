<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 py-8">

        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Dashboard general</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Resumen de toda la plataforma</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-white dark:bg-gray-800 dark:border dark:border-gray-700 rounded-xl p-5 shadow-sm dark:shadow-none">
                <p class="text-sm text-gray-500 dark:text-gray-400">Usuarios totales</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $totalUsers }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 dark:border dark:border-gray-700 rounded-xl p-5 shadow-sm dark:shadow-none">
                <p class="text-sm text-gray-500 dark:text-gray-400">Vendedores activos</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $totalVendedores }}</p>
            </div>
            <div class="bg-white dark:bg-gray-800 dark:border dark:border-gray-700 rounded-xl p-5 shadow-sm dark:shadow-none">
                <p class="text-sm text-gray-500 dark:text-gray-400">Productos publicados</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $totalProducts }}</p>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 dark:border dark:border-gray-700 rounded-xl shadow-sm dark:shadow-none p-6">
            <h2 class="font-semibold text-gray-800 dark:text-gray-100 mb-4">Accesos rápidos</h2>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.usuarios.index') }}" class="text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-4 py-2 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                    Gestionar usuarios
                </a>
            </div>
        </div>

    </div>
</x-app-layout>