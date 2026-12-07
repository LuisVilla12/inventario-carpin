<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Listado de asignaciones') }}
            </h2>
            <a href="{{ route('asignaciones.create') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring focus:ring-blue-500 focus:ring-opacity-50">Registrar
                asignación</a>
        </div>


    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-2 text-gray-900 dark:text-gray-100">
                    <table class="table-auto w-full">
                        <thead>
                            <tr>
                                <th class="px-4 py-2">ID</th>
                                <th class="px-4 py-2">Colaborador</th>
                                <th class="px-4 py-2">Numero de serie</th>
                                <th class="px-4 py-2">Nombre equipo</th>
                                <th class="px-4 py-2">Estado</th>
                                <th class="px-4 py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($asignaciones as $asignacion)
                                <tr>
                                    <td class="border px-4 py-2">{{ $asignacion->id }}</td>
                                    <td class="border px-4 py-2">{{ $asignacion->colaborador->nombre }}</td>
                                    <td class="border px-4 py-2">{{ $asignacion->equipo->numero_serie }}</td>
                                    <td class="border px-4 py-2">{{ $asignacion->equipo->nombre }}</td>
                                    <td class="border px-4 py-2">{{ $asignacion->estado }}</td>
                                    <td class="border px-4 py-2">
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('asignaciones.show', $asignacion->id) }}"
                                                class="text-blue-500 hover:text-blue-700 flex items-center"><x-heroicon-o-eye
                                                    class="w-4 h-4" /></a>

                                            <a href="{{ route('asignaciones.edit', $asignacion->id) }}"
                                                class="text-blue-500 hover:text-blue-700 flex items-center"><x-heroicon-o-pencil
                                                    class="w-4 h-4" /></a>

                                            <form action="{{ route('asignaciones.destroy', $asignacion->id) }}"
                                                method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700"
                                                    onclick="return confirm('¿Estás seguro de que deseas eliminar esta asignación?')"><x-heroicon-o-trash class="w-4 h-4" /></button>
                                            </form>
                                        </div>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
