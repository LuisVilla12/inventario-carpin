<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Listado de arrendamientos') }}
            </h2>
            <a href="{{ route('arrendamientos.create') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring focus:ring-blue-500 focus:ring-opacity-50">Registrar
                arrendamiento</a>
        </div>


    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                {{-- Resultado --}}
                <div class="p-2 text-gray-900 dark:text-gray-100">
                    <table class="table-auto w-full">
                        <thead>
                            <tr>
                                <th class="px-4 py-2">ID</th>
                                <th class="px-4 py-2">Proveedor</th>
                                <th class="px-4 py-2">Fecha de arrendamiento</th>
                                <th class="px-4 py-2">Fecha de devolucion</th>
                                <th class="px-4 py-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($arrendamientos as $arrendamiento)
                                <tr>
                                    <td class="border px-4 py-2">{{ $arrendamiento->id }}</td>
                                    <td class="border px-4 py-2">{{ $arrendamiento->nombre }}</td>
                                    <td class="border px-4 py-2">{{ $arrendamiento->fecha_arrendamiento }}</td>
                                    <td class="border px-4 py-2">{{ $arrendamiento->fecha_devolucion }}</td>
                                    <td class="border px-4 py-2">
                                        <div class="flex items-center justify-center space-x-2">

                                             <a href="{{ route('arrendamientos.asignacion', $arrendamiento->id) }}"
                                                class="text-blue-500 hover:text-blue-700"><x-heroicon-o-computer-desktop
                                                    class="w-4 h-4" /></a>

                                            <a href="{{ route('arrendamientos.show', $arrendamiento->id) }}"
                                                class="text-blue-500 hover:text-blue-700"><x-heroicon-o-eye
                                                    class="w-4 h-4" /></a>

                                            <a href="{{ route('arrendamientos.edit', $arrendamiento->id) }}"
                                                class="text-blue-500 hover:text-blue-700"><x-heroicon-o-pencil
                                                    class="w-4 h-4" /></a>



                                            {{-- <form action="{{ route('arrendamientos.destroy', $arrendamiento->id) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700"
                                                    onclick="return confirm('¿Estás seguro de que deseas eliminar este arrendamiento?')"><x-heroicon-o-trash class="w-4 h-4" /></button>
                                            </form> --}}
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
