<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detalles del arrendamiento') }}
        </h2>

    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <form class="p-6 text-gray-900 dark:text-gray-100">
                    @csrf
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="mb-1">
                            <label for="nombre"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombre del
                                proveedor:</label>

                            <input type="text" name="nombre" id="nombre" value="{{ $arrendamiento->nombre }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                            @error('nombre')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-1">
                            <label for="fecha_arrendamiento"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Fecha de
                                arrendamiento:</label>
                            <input type="date" name="fecha_arrendamiento" id="fecha_arrendamiento"
                                value="{{ $arrendamiento->fecha_arrendamiento }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                            @error('fecha_arrendamiento')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-1">
                            <label for="fecha_devolucion"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Fecha de
                                devolución:</label>
                            <input type="date" name="fecha_devolucion" id="fecha_devolucion"
                                value="{{ $arrendamiento->fecha_devolucion }}"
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
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white">{{ $arrendamiento->observaciones }}</textarea>
                    </div>

                </form>
                <div class="my-2 p-4">
                    <div class="flex justify-between items-center mx-2 py-4 ">
                        <h2 class="block mb-2 text-gray-700 dark:text-gray-300">Lista de equipos asignados</h2>
                        <div class="">
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring focus:ring-blue-500 focus:ring-opacity-50">Asignar equipo</button>
                        </button>
                    </div>
                    </div>

                        @foreach ($arrendamiento->asignaciones as $asignacion)
                            <div class="w-full overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 shadow-md">
    <table class="w-full min-w-[600px] text-sm text-left text-gray-700">
        <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 uppercase text-xs  tracking-wider">
            <tr>
                <th scope="col" class="px-6 py-4  dark:text-gray-300 font-semibold">
                    Equipo
                </th>
                <th scope="col" class="px-6 py-4  dark:text-gray-300 font-semibold">
                    Número de serie
                </th>
                <th scope="col" class="px-6 py-4  dark:text-gray-300 font-semibold">
                    Usuario asignado
                </th>
                <th scope="col" class="px-6 py-4 dark:text-gray-300 font-semibold text-center">
                    Acciones
                </th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-200 bg-white dark:bg-gray-700 ">
            <tr class="transition-colors duration-200 dark:border-gray-700">
                <td class="px-6 py-4 font-medium text-gray-900 dark:text-gray-300">
                    {{ $asignacion->equipo->nombre }}
                </td>

                <td class="px-6 py-4">
                    <span class="inline-flex items-center rounded-md bg-gray-100 px-3 py-1 font-mono text-xs text-gray-700">
                        {{ $asignacion->equipo->numero_serie }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <span class="inline-flex items-center rounded-md bg-gray-100 px-3 py-1 font-mono text-xs text-gray-700">
{{ $asignacion->equipo?->asignado?->colaborador?->nombre ?? 'Sin asignar' }}
                    </span>
                </td>

                <td class="px-6 py-4">
                    <div class="flex justify-center">
                        <form
                            action="{{ route('arrendamientosAsignacion.destroy', [$arrendamiento->id, $asignacion->id]) }}"
                            method="POST"
                            onsubmit="return confirm('¿Estás seguro de eliminar esta asignación?');"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 font-medium text-white shadow-sm transition duration-200 hover:bg-red-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-4 w-4"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16"
                                    />
                                </svg>
                                Eliminar
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>
                        @endforeach

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
