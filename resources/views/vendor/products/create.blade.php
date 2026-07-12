<x-app-layout>
    <div class="max-w-2xl mx-auto px-4 py-8">

        <a href="{{ route('vendor.dashboard') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-brand-600 mb-6 inline-block">← Volver a mi tienda</a>

        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Nuevo producto</h1>

        @if ($errors->any())
            <div class="bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 p-3 rounded-lg mb-6 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('vendor.productos.store') }}" method="POST" enctype="multipart/form-data"
              class="bg-white dark:bg-gray-800 dark:border dark:border-gray-700 rounded-xl shadow-sm dark:shadow-none p-6 space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nombre del producto</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-brand-500"
                       required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Descripción</label>
                <textarea name="description" rows="4"
                          class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-brand-500">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Precio</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price') }}"
                           class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-brand-500"
                           required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Precio anterior <span class="text-gray-400 font-normal">(oferta)</span>
                    </label>
                    <input type="number" step="0.01" name="compare_at_price" value="{{ old('compare_at_price') }}"
                           class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Stock disponible</label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}"
                       class="w-full border border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-white rounded-lg p-2.5 focus:outline-none focus:ring-2 focus:ring-brand-500"
                       required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Imagen principal</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full text-sm text-gray-600 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-brand-50 dark:file:bg-brand-900/30 file:text-brand-700 dark:file:text-brand-300 hover:file:bg-brand-100">
            </div>
            <div>
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
        Fotos adicionales <span class="text-gray-400 font-normal">(opcional, puedes elegir varias)</span>
    </label>
    <input type="file" name="images[]" accept="image/*" multiple
           class="w-full text-sm text-gray-600 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-brand-50 dark:file:bg-brand-900/30 file:text-brand-700 dark:file:text-brand-300 hover:file:bg-brand-100">
</div>

            <button type="submit" class="w-full bg-brand-600 text-white py-3 rounded-lg hover:bg-brand-700 transition font-medium">
                Publicar producto
            </button>
        </form>
    </div>
</x-app-layout>