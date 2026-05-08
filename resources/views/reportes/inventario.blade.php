<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reporte de Inventario
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <!-- Resumen -->
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-blue-50 p-4 rounded border border-blue-200 text-center">
                        <p class="text-gray-600">Total Productos</p>
                        <p class="text-2xl font-bold text-blue-600">{{ $total_productos }}</p>
                    </div>
                    <div class="bg-red-50 p-4 rounded border border-red-200 text-center">
                        <p class="text-gray-600">Stock Bajo</p>
                        <p class="text-2xl font-bold text-red-600">{{ $productos_stock_bajo }}</p>
                    </div>
                    <div class="flex items-center justify-center">
                        <button onclick="window.print()"
                            class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                            Imprimir
                        </button>
                    </div>
                </div>

                <!-- Tabla -->
                <table class="w-full border-collapse border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border border-gray-300 px-4 py-2">SKU</th>
                            <th class="border border-gray-300 px-4 py-2">Nombre</th>
                            <th class="border border-gray-300 px-4 py-2">Categoría</th>
                            <th class="border border-gray-300 px-4 py-2">Proveedor</th>
                            <th class="border border-gray-300 px-4 py-2">Precio Costo</th>
                            <th class="border border-gray-300 px-4 py-2">Precio Venta</th>
                            <th class="border border-gray-300 px-4 py-2">Stock</th>
                            <th class="border border-gray-300 px-4 py-2">Stock Mín</th>
                            <th class="border border-gray-300 px-4 py-2">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($productos as $producto)
                        <tr class="{{ $producto->cantidad <= $producto->stock_minimo ? 'bg-red-50' : '' }}">
                            <td class="border border-gray-300 px-4 py-2">{{ $producto->sku }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $producto->nombre }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $producto->categoria->nombre }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $producto->proveedor->nombre }}</td>
                            <td class="border border-gray-300 px-4 py-2">${{ number_format($producto->precio_costo, 2) }}</td>
                            <td class="border border-gray-300 px-4 py-2">${{ number_format($producto->precio_venta, 2) }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                {{ $producto->cantidad }}
                                @if($producto->cantidad <= $producto->stock_minimo)
                                    <span class="text-red-500 text-xs">⚠</span>
                                @endif
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center">{{ $producto->stock_minimo }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <span class="px-2 py-1 rounded text-white text-sm
                                    {{ $producto->estado == 'activo' ? 'bg-green-500' : 'bg-red-500' }}">
                                    {{ ucfirst($producto->estado) }}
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