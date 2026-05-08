<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Devoluciones
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between mb-4">
                    <h3 class="text-lg font-semibold">Lista de Devoluciones</h3>
                    <a href="{{ route('devoluciones.create') }}"
                       class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        + Nueva Devolución
                    </a>
                </div>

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
            </div>
        </div>
    </div>
</x-app-layout>