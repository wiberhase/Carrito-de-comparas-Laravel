<x-app-layout>
    <div class="max-w-md mx-auto px-4 py-8">

        <a href="{{ route('admin.usuarios.index') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 inline-flex items-center gap-1 mb-6">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Volver a usuarios
        </a>

        <div class="bg-white dark:bg-gray-800 dark:border dark:border-gray-700 rounded-xl shadow-sm dark:shadow-none p-6">
            <h1 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">{{ $user->name }}</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">{{ $user->email }}</p>

            <form action="{{ route('admin.usuarios.update', $user) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Rol</label>
                    <div class="space-y-2">
                        @foreach (['cliente', 'vendedor', 'operador', 'administrador'] as $role)
                            <label class="flex items-center gap-2.5 border rounded-lg px-3 py-2.5 cursor-pointer transition
                                {{ old('role', $user->role) === $role
                                    ? 'border-blue-500 bg-blue-50 dark:bg-blue-950 dark:border-blue-500'
                                    : 'border-gray-300 dark:border-gray-600' }}">
                                <input type="radio" name="role" value="{{ $role }}"
                                       {{ old('role', $user->role) === $role ? 'checked' : '' }}
                                       class="accent-blue-600">
                                <span class="text-sm text-gray-700 dark:text-gray-200 capitalize">{{ $role }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="w-full bg-gray-900 dark:bg-blue-950 text-white py-2.5 rounded-lg hover:bg-gray-700 dark:hover:bg-blue-900 transition font-medium text-sm">
                    Guardar cambios
                </button>
            </form>
        </div>

    </div>
</x-app-layout>