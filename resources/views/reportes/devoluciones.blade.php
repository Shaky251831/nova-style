<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reporte de Devoluciones
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <!-- Filtros -->
                <form method="GET" action="{{ route('reportes.devoluciones') }}" class="flex gap-4 mb-6">
                    <div>
                        <label class="block text-gray-700 font-bold mb-1">Fecha Inicio</label>
                        <input type="date" name="fecha_inicio" value="{{ request('fecha_inicio') }}"
                            class="border border-gray-300 rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-1">Fecha Fin</label>
                        <input type="date" name="fecha_fin" value="{{ request('fecha_fin') }}"
                            class="border border-gray-300 rounded px-3 py-2">
                    </div>
                    <div class="flex items-end">
                        <button type="submit"
                            class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                            Filtrar
                        </button>
                    </div>
                    <div class="flex items-end">
                        <button onclick="window.print()"
                            class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                            Imprimir
                        </button>
                    </div>
                </form>

                <!-- Resumen -->
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-red-50 p-4 rounded border border-red-200 text-center">
                        <p class="text-gray-600">Total Devoluciones</p>
                        <p class="text-2xl font-bold text-red-600">{{ $total_devoluciones }}</p>
                    </div>
                </div>

                <!-- Tabla -->
                <table class="w-full border-collapse border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border border-gray-300 px-4 py-2">Folio Venta</th>
                            <th class="border border-gray-300 px-4 py-2">Producto</th>
                            <th class="border border-gray-300 px-4 py-2">Cantidad</th>
                            <th class="border border-gray-300 px-4 py-2">Motivo</th>
                            <th class="border border-gray-300 px-4 py-2">Usuario</th>
                            <th class="border border-gray-300 px-4 py-2">Fecha</th>
                            <th class="border border-gray-300 px-4 py-2">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($devoluciones as $devolucion)
                        <tr>
                            <td class="border border-gray-300 px-4 py-2 text-center">#{{ $devolucion->venta_id }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $devolucion->producto->nombre }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-center">{{ $devolucion->cantidad }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ ucfirst(str_replace('_', ' ', $devolucion->motivo)) }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $devolucion->user->name }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $devolucion->created_at->format('d/m/Y H:i') }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <span class="px-2 py-1 rounded text-white text-sm bg-green-500">
                                    {{ ucfirst($devolucion->estado) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    <a href="{{ route('reportes.index') }}"
                        class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                        Volver
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>