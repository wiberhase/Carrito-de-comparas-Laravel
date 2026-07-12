<x-app-layout>
    <div class="max-w-md mx-auto mt-10 bg-white dark:bg-gray-800 dark:border dark:border-gray-700 p-8 rounded-xl shadow-sm dark:shadow-none">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Iniciar sesión</h1>

        @if ($errors->any())
            <div class="bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 p-3 rounded-lg mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-gray-700 dark:text-gray-300 mb-1 text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-brand-500"
                       required>
            </div>
            <div>
                <label class="block text-gray-700 dark:text-gray-300 mb-1 text-sm font-medium">Contraseña</label>
                <input type="password" name="password"
                       class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-brand-500"
                       required>
            </div>
            <button type="submit" class="w-full bg-brand-600 text-white py-2.5 rounded-lg hover:bg-brand-700 transition font-medium">
                Entrar
            </button>
        </form>

        <p class="text-center mt-4 text-sm text-gray-600 dark:text-gray-400">
            ¿No tienes cuenta? <a href="{{ route('register') }}" class="text-brand-600 hover:underline">Regístrate</a>
        </p>
    </div>
</x-app-layout>