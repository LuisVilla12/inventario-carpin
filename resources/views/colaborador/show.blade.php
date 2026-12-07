<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detalles del colaborador') }}
        </h2>

    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <form  class="p-6 text-gray-900 dark:text-gray-100">
                    @csrf
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="mb-1">
                            <label for="nombre"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombre del
                                colaborador:</label>

                            <input type="text" name="nombre" id="nombre"
                                value="{{ $colaborador->nombre }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                            @error('nombre')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="puesto"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Puesto:</label>
                            <input type="text" name="puesto" id="puesto"
                                value="{{ $colaborador->puesto }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                            @error('puesto')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="telefono"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Teléfono:</label>
                            <input type="text" name="telefono" id="telefono"
                                value="{{ $colaborador->telefono }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                            @error('telefono')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="correo_electronico"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Correo electrónico:</label>
                            <input type="email" name="correo_electronico" id="correo_electronico"
                                value="{{ $colaborador->correo_electronico }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                            @error('correo_electronico')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="usuario"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombre de usuario:</label>
                            <input type="text" name="usuario" id="usuario"
                                value="{{ $colaborador->usuario }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                            @error('usuario')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="usuario_contrasena"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Contraseña de usuario:</label>
                            <input type="text" name="usuario_contrasena" id="usuario_contrasena"
                                value="{{ $colaborador->usuario_contrasena }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                            @error('usuario_contrasena')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                         <div class="mb-1">
                            <label for="usuarioEK"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Usuario enkontrol:</label>
                            <input type="text" name="usuarioEK" id="usuarioEK"
                                value="{{ $colaborador->usuarioEK }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                >
                            @error('usuarioEK')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="tipo"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tipo:</label>
                            <select name="tipo" id="tipo"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="Usuario" {{ $colaborador->tipo == 'Usuario' ? 'selected' : '' }}>Usuario</option>
                                <option value="Administrador" {{ $colaborador->tipo == 'Administrador' ? 'selected' : '' }}>Administrador</option>
                            </select>
                            @error('tipo')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="direccion"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Dirección:</label>
                            <input type="text" name="direccion" id="direccion"
                                value="{{ $colaborador->direccion }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                >
                            @error('direccion')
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

                    <div class="flex justify-end">
                        <a href="{{ route('colaboradores.edit', $colaborador->id) }}"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring focus:ring-blue-500 focus:ring-opacity-50">Actualizar
                        colaborador</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
