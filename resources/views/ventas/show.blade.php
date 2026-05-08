<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ticket de Venta #{{ $venta->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-lg mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <!-- Encabezado del ticket -->
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-bold">Nova Style</h2>
                    <p class="text-gray-600">Tienda de Ropa</p>
                    <p class="text-gray-600">Oaxaca, México</p>
                    <hr class="my-3">
                    <p><strong>Folio:</strong> #{{ $venta->id }}</p>
                    <p><strong>Fecha:</strong> {{ $venta->created_at->format('d/m/Y H:i') }}</p>
                    <p><strong>Cajero:</strong> {{ $venta->user->name }}</p>
                    <p><strong>Método de pago:</strong> {{ ucfirst($venta->metodo_pago) }}</p>
                </div>

                <hr class="my-3">

                <!-- Productos -->
                <table class="w-full mb-4">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2">Producto</th>
                            <th class="text-center py-2">Cant</th>
                            <th class="text-right py-2">Precio</th>
                            <th class="text-right py-2">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($venta->detalles as $detalle)
                        <tr class="border-b">
                            <td class="py-2">{{ $detalle->producto->nombre }}</td>
                            <td class="text-center py-2">{{ $detalle->cantidad }}</td>
                            <td class="text-right py-2">${{ number_format($detalle->precio_unitario, 2) }}</td>
                            <td class="text-right py-2">${{ number_format($detalle->subtotal, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <hr class="my-3">

                <!-- Totales -->
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span>Subtotal:</span>
                        <span>${{ number_format($venta->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Impuestos (16%):</span>
                        <span>${{ number_format($venta->impuestos, 2) }}</span>
                    </div>
                    <div class="flex justify-between font-bold text-lg border-t pt-2">
                        <span>Total:</span>
                        <span>${{ number_format($venta->total, 2) }}</span>
                    </div>
                </div>

                <hr class="my-4">

                <div class="text-center text-gray-600">
                    <p>¡Gracias por su compra!</p>
                    <p>Vuelva pronto</p>
                </div>

                <!-- Botones -->
                <div class="flex gap-4 mt-6">
                    <button onclick="window.print()"
                        class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 w-full">
                        Imprimir Ticket
                    </button>
                    <a href="{{ route('ventas.index') }}"
                        class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 w-full text-center">
                        Volver
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>