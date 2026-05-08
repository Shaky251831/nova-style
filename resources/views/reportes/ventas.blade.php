<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reporte de Ventas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <!-- Filtros -->
                <form method="GET" action="{{ route('reportes.ventas') }}" class="flex gap-4 mb-6">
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
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-blue-50 p-4 rounded border border-blue-200 text-center">
                        <p class="text-gray-600">Total Ventas</p>
                        <p class="text-2xl font-bold text-blue-600">{{ $ventas->count() }}</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded border border-green-200 text-center">
                        <p class="text-gray-600">Total Ingresos</p>
                        <p class="text-2xl font-bold text-green-600">${{ number_format($total_ventas, 2) }}</p>
                    </div>
                    <div class="bg-yellow-50 p-4 rounded border border-yellow-200 text-center">
                        <p class="text-gray-600">Total Ganancia</p>
                        <p class="text-2xl font-bold text-yellow-600">${{ number_format($total_ganancia, 2) }}</p>
                    </div>
                </div>

                <!-- Tabla -->
                <table class="w-full border-collapse border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border border-gray-300 px-4 py-2">Folio</th>
                            <th class="border border-gray-300 px-4 py-2">Fecha</th>
                            <th class="border border-gray-300 px-4 py-2">Vendedor</th>
                            <th class="border border-gray-300 px-4 py-2">Subtotal</th>
                            <th class="border border-gray-300 px-4 py-2">Impuestos</th>
                            <th class="border border-gray-300 px-4 py-2">Total</th>
                            <th class="border border-gray-300 px-4 py-2">Ganancia</th>
                            <th class="border border-gray-300 px-4 py-2">Método Pago</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ventas as $venta)
                        <tr>
                            <td class="border border-gray-300 px-4 py-2">#{{ $venta->id }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $venta->user->name }}</td>
                            <td class="border border-gray-300 px-4 py-2">${{ number_format($venta->subtotal, 2) }}</td>
                            <td class="border border-gray-300 px-4 py-2">${{ number_format($venta->impuestos, 2) }}</td>
                            <td class="border border-gray-300 px-4 py-2">${{ number_format($venta->total, 2) }}</td>
                            <td class="border border-gray-300 px-4 py-2">${{ number_format($venta->ganancia, 2) }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ ucfirst($venta->metodo_pago) }}</td>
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