<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Listado de equipos de computo') }}
            </h2>
            <a href="{{ route('equipos.create') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring focus:ring-blue-500 focus:ring-opacity-50">Registrar
                equipo</a>
        </div>


    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-x-auto shadow-sm sm:rounded-lg">
                {{-- Formulario de búsqueda estilizado --}}
                <form action="{{ route('equipos.index') }}" method="GET" class="my-4 mx-2 w-full max-w-xl">
                    <div class="relative flex items-center gap-2">
                        <!-- Contenedor del Input con Icono -->
                        <div class="relative flex-1">
                            <!-- Icono de Lupa -->
                            <div
                                class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://w3.org">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>

                            <!-- Input text modernizado con Tailwind -->
                            <input type="text" name="buscar"
                                placeholder="Buscar por marca, modelo o número de serie..." value="{{ $buscar ?? '' }}"
                                class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all shadow-sm">
                        </div>

                        <!-- Botón Buscar -->
                        <button type="submit"
                            class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm transition-colors duration-200 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Buscar
                        </button>

                        <!-- Botón Limpiar (Solo si hay una búsqueda activa) -->
                        @if (!empty($buscar))
                            <a href="{{ route('colaboradores.index') }}"
                                class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg text-sm transition-colors duration-200 border border-gray-200 text-center">
                                Limpiar
                            </a>
                        @endif

                        <div class="relative">
                            <select name="confirmado"
                                class="w-full px-4 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-900
        focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent
        transition-all shadow-sm">

                                <option value="">Todos</option>

                                <option value="1" {{ request('confirmado') === '1' ? 'selected' : '' }}>
                                    Confirmados
                                </option>

                                <option value="0" {{ request('confirmado') === '0' ? 'selected' : '' }}>
                                    No confirmados
                                </option>
                            </select>
                        </div>
                    </div>
                </form>
                {{-- Resultado --}}
                <div class="p-2 text-gray-900 dark:text-gray-100">
                    <table class="table-auto min-w-max md:w-full">
                        <thead>
                            <tr>
                                <th class="px-4 py-2">ID</th>
                                <th class="px-4 py-2">Nombre</th>
                                <th class="px-4 py-2">Marca</th>
                                <th class="px-4 py-2">Modelo</th>
                                <th class="px-4 py-2">Número de serie</th>
                                <th class="px-4 py-2">Confirmado</th>
                                <th class="px-4 py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($equipos as $equipo)
                                <tr>
                                    <td class="border px-4 py-2">{{ $equipo->id }}</td>
                                    <td class="border px-4 py-2">{{ $equipo->nombre }}</td>
                                    <td class="border px-4 py-2">{{ $equipo->marca }}</td>
                                    <td class="border px-4 py-2">{{ $equipo->modelo }}</td>
                                    <td class="border px-4 py-2">{{ $equipo->numero_serie }}</td>
                                    <td class="border px-4 py-2">{{ $equipo->validado == 1 ? 'Sí' : 'No' }}</td>
                                    <td class="border px-4 py-2">
                                        <div class="flex items-center justify-center space-x-2">
                                            <a href="{{ route('equipos.show', $equipo->id) }}"
                                                class="text-blue-500 hover:text-blue-700"><x-heroicon-o-eye
                                                    class="w-4 h-4" /></a>

                                            <a href="{{ route('equipos.edit', $equipo->id) }}"
                                                class="text-blue-500 hover:text-blue-700"><x-heroicon-o-pencil
                                                    class="w-4 h-4" /></a>

                                            <form action="{{ route('equipos.destroy', $equipo->id) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700"
                                                    onclick="return confirm('¿Estás seguro de que deseas eliminar este equipo?')"><x-heroicon-o-trash
                                                        class="w-4 h-4" /></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $equipos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
