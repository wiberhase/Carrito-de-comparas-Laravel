<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 py-8">

        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Usuarios</h1>

        @if (session('success'))
            <div class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 p-3 rounded-lg mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white dark:bg-gray-800 dark:border dark:border-gray-700 rounded-xl shadow-sm dark:shadow-none overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-900/40 text-gray-500 dark:text-gray-400">
                    <tr>
                        <th class="text-left px-6 py-3 font-medium">Nombre</th>
                        <th class="text-left px-6 py-3 font-medium">Email</th>
                        <th class="text-left px-6 py-3 font-medium">Rol actual</th>
                        <th class="text-right px-6 py-3 font-medium">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach ($users as $user)
                        <tr>
                            <td class="px-6 py-3 text-gray-800 dark:text-gray-200">{{ $user->name }}</td>
                            <td class="px-6 py-3 text-gray-500 dark:text-gray-400">{{ $user->email }}</td>
                            <td class="px-6 py-3">
                                <span class="text-xs font-medium px-2 py-1 rounded-full
                                    @switch($user->role)
                                        @case('administrador') bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 @break
                                        @case('vendedor') bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 @break
                                        @case('operador') bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 @break
                                        @default bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300
                                    @endswitch
                                ">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-right">
                                <a href="{{ route('admin.usuarios.edit', $user) }}" class="text-blue-600 dark:text-blue-400 hover:underline">
                                    Cambiar rol
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $users->links() }}
        </div>

    </div>
</x-app-layout>