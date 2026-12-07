<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Editar arrendamiento') }}
        </h2>

    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <form action="{{ route('arrendamientos.update', $arrendamiento->id) }}" method="POST" class="p-6 text-gray-900 dark:text-gray-100">
                    @csrf
                    @method('PUT')
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="mb-1">
                            <label for="nombre"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombre del
                                proveedor:</label>

                            <input type="text" name="nombre" id="nombre"
                                value="{{ old('nombre', $arrendamiento->nombre) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                            @error('nombre')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-1">
                            <label for="fecha_arrendamiento"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Fecha de arrendamiento:</label>
                            <input type="date" name="fecha_arrendamiento" id="fecha_arrendamiento"
                                value="{{ old('fecha_arrendamiento', $arrendamiento->fecha_arrendamiento) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                            @error('fecha_arrendamiento')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="fecha_devolucion"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Fecha de devolución:</label>
                            <input type="date" name="fecha_devolucion" id="fecha_devolucion"
                                value="{{ old('fecha_devolucion', $arrendamiento->fecha_devolucion) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                            @error('fecha_devolucion')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
<div class="mb-1">
                        <label for="observaciones"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">Observaciones:</label>
                        <textarea name="observaciones" id="observaciones" rows="4"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white">{{ old('observaciones', $arrendamiento->observaciones) }}</textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring focus:ring-blue-500 focus:ring-opacity-50">Editar
                        arrendamiento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
