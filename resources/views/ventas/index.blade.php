<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ventas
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
                    <h3 class="text-lg font-semibold">Lista de Ventas</h3>
                    <a href="{{ route('ventas.create') }}"
                       class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        + Nueva Venta
                    </a>
                </div>

                <table class="w-full border-collapse border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border border-gray-300 px-4 py-2">Folio</th>
                            <th class="border border-gray-300 px-4 py-2">Fecha</th>
                            <th class="border border-gray-300 px-4 py-2">Vendedor</th>
                            <th class="border border-gray-300 px-4 py-2">Subtotal</th>
                            <th class="border border-gray-300 px-4 py-2">Impuestos</th>
                            <th class="border border-gray-300 px-4 py-2">Total</th>
                            <th class="border border-gray-300 px-4 py-2">Método Pago</th>
                            <th class="border border-gray-300 px-4 py-2">Acciones</th>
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
                            <td class="border border-gray-300 px-4 py-2">{{ ucfirst($venta->metodo_pago) }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <a href="{{ route('ventas.show', $venta) }}"
                                   class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                                    Ver Ticket
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>