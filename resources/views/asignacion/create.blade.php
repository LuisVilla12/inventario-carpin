<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Registro de asignación') }}
        </h2>
    </x-slot>

@push('styles')
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css">

    <style>
        .ts-control {
            border-radius: 0.375rem !important;
            padding: 0.5rem 0.75rem !important;
        }

        .dark .ts-control {
            background-color: #374151 !important;
            color: white !important;
            border-color: #4b5563 !important;
        }

        .dark .ts-dropdown {
            background-color: #374151 !important;
            color: white !important;
            border-color: #4b5563 !important;
        }

        .dark .ts-dropdown .option.active {
            background-color: #4b5563 !important;
            color: white !important;
        }
    </style>
@endpush


    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <form action="{{ route('asignaciones.store') }}" method="POST" class="p-6 text-gray-900 dark:text-gray-100">
                    @csrf
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="mb-1">
                            <label for="nombre"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombre del
                                colaborador:</label>
                            <select name="colaborador_id" id="colaborador_id"
                                class="buscador-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                                <option value="">Seleccione un colaborador</option>
                                @foreach ($colaboradores as $colaborador)
                                    <option value="{{ $colaborador->id }}" {{ old('colaborador_id') == $colaborador->id ? 'selected' : '' }}>{{ $colaborador->nombre }}</option>
                                @endforeach
                            </select>
                            @error('colaborador_id')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror

                        </div>
                        <div class="mb-1">
                            <label for="puesto"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Equipo de computo:</label>
                            <select name="equipo_id" id="equipo_id"
                                class="buscador-select mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border  -indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                                <option value="">Seleccione un equipo</option>
                                @foreach ($equipos as $equipo)
                                    <option value="{{ $equipo->id }}" {{ old('equipo_id') == $equipo->id ? 'selected' : '' }}>{{ $equipo->numero_serie }}</option >
                                @endforeach
                            </select>
                            @error('equipo_id')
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
                        <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring focus:ring-blue-500 focus:ring-opacity-50">Registrar
                        asignación</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof TomSelect === 'undefined') {
                console.error('TomSelect no pudo cargarse. Revisa la conexión o la URL del CDN.');
                return;
            }

            document.querySelectorAll('.buscador-select').forEach(function (el) {
                if (el.tomselect) return;

                new TomSelect(el, {
                    create: false,
                    sortField: {
                        field: 'text',
                        direction: 'asc'
                    },
                    placeholder: 'Escribe para buscar...'
                });
            });
        });
    </script>
@endpush

</x-app-layout>

