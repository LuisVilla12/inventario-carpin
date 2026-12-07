<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Registro de equipo de cómputo') }}
        </h2>

    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <form action="{{ route('equipos.store') }}" method="POST" class="p-6 text-gray-900 dark:text-gray-100">
                    @csrf
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="mb-1">
                            <label for="nombre"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombre del
                                equipo:</label>

                            <input type="text" name="nombre" id="nombre"
                                value="{{ old('nombre') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                            @error('nombre')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="numero_serie"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Número de serie:</label>
                            <input type="text" name="numero_serie" id="numero_serie"
                                value="{{ old('numero_serie') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                            @error('numero_serie')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="marca"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Marca:</label>
                            <input type="text" name="marca" id="marca"
                                value="{{ old('marca') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                            @error('marca')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="modelo"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Modelo:</label>
                            <input type="text" name="modelo" id="modelo"
                                value="{{ old('modelo') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                            @error('modelo')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="procesador"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Procesador:</label>
                            <input type="text" name="procesador" id="procesador"
                                value="{{ old('procesador') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                            @error('procesador')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="tipo"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tipo:</label>
                            <select name="tipo" id="tipo"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="1" {{ old('tipo') == '1' ? 'selected' : '' }}>Laptop</option>
                                <option value="2" {{ old('tipo') == '2' ? 'selected' : '' }}>Desktop</option>
                                <option value="3" {{ old('tipo') == '3' ? 'selected' : '' }}>Tablet</option>
                                <option value="4" {{ old('tipo') == '4' ? 'selected' : '' }}>All in One</option>
                                <option value="5" {{ old('tipo') == '5' ? 'selected' : '' }}>Servidor</option>
                            </select>
                            @error('tipo')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="so"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sistema Operativo:</label>
                            <select name="so" id="so"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="11" {{ old('so') == '11' ? 'selected' : '' }}>11</option>
                                <option value="7" {{ old('so') == '7' ? 'selected' : '' }}>7</option>
                                <option value="10" {{ old('so') == '10' ? 'selected' : '' }}>10</option>
                            </select>
                            @error('so')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="ram"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cantidad de RAM:</label>
                            <input type="text" name="ram" id="ram"
                                value="{{ old('ram') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                            @error('ram')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="tipo_ram"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tipo de memoria RAM:</label>
                            <select name="tipo_ram" id="tipo_ram"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="">Seleccionar tipo de RAM</option>
                                <option value="1" {{ old('tipo_ram') == '1' ? 'selected' : '' }}>DDR3</option>
                                <option value="2" {{ old('tipo_ram') == '2' ? 'selected' : '' }}>DDR4</option>
                                <option value="3" {{ old('tipo_ram') == '3' ? 'selected' : '' }}>DDR5</option>
                            </select>
                            @error('tipo_ram')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="almacenamiento"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cantidad de almacenamiento:</label>
                            <input type="text" name="almacenamiento" id="almacenamiento"
                                value="{{ old('almacenamiento') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                            @error('almacenamiento')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="almacenamiento_tipo"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tipo de almacenamiento:</label>
                            <select name="almacenamiento_tipo" id="almacenamiento_tipo"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="1" {{ old('almacenamiento_tipo') == '1' ? 'selected' : '' }}>HDD</option>
                                <option value="2" {{ old('almacenamiento_tipo') == '2' ? 'selected' : '' }}>SSD</option>
                            </select>
                            @error('almacenamiento_tipo')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        {{-- <div class="mb-1">
                        <label for="estado"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">Estado</label>
                        <select name="estado" id="estado"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="nuevo" {{ old('estado') == 'nuevo' ? 'selected' : '' }}>Nuevo</option>
                            <option value="usado" {{ old('estado') == 'usado' ? 'selected' : '' }}>Usado</option>
                            <option value="reparacion" {{ old('estado') == 'reparacion' ? 'selected' : '' }}>En reparación</option>
                            <option value="desecho" {{ old('estado') == 'desecho' ? 'selected' : '' }}>Desecho</option>
                        </select>
                    </div> --}}
                    </div>


                    <div class="mb-1">
                        <label for="observaciones"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">Observaciones:</label>
                        <textarea name="observaciones" id="observaciones" rows="4"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white">{{ old('observaciones') }}</textarea>
                    </div>


                    <div class="flex justify-end">
                        <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring focus:ring-blue-500 focus:ring-opacity-50">Registrar
                        equipo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
