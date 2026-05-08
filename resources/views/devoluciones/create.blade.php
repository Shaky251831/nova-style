<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nueva Devolución
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('devoluciones.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Número de Venta</label>
                        <select name="venta_id" id="venta_id"
                            class="w-full border border-gray-300 rounded px-3 py-2"
                            required onchange="cargarProductos()">
                            <option value="">Selecciona una venta</option>
                            @foreach($ventas as $venta)
                                <option value="{{ $venta->id }}">
                                    #{{ $venta->id }} - {{ $venta->created_at->format('d/m/Y') }} - ${{ number_format($venta->total, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Producto</label>
                        <select name="producto_id" id="producto_id"
                            class="w-full border border-gray-300 rounded px-3 py-2"
                            required>
                            <option value="">Primero selecciona una venta</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Cantidad a Devolver</label>
                        <input type="number" name="cantidad" id="cantidad"
                            class="w-full border border-gray-300 rounded px-3 py-2"
                            min="1" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Motivo</label>
                        <select name="motivo"
                            class="w-full border border-gray-300 rounded px-3 py-2"
                            required>
                            <option value="">Selecciona un motivo</option>
                            <option value="defecto">Defecto de fábrica</option>
                            <option value="error_venta">Error en venta</option>
                            <option value="insatisfaccion">Insatisfacción del cliente</option>
                        </select>
                    </div>

                    <div class="flex gap-4 mt-4">
                        <button type="submit"
                            class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
                            Registrar Devolución
                        </button>
                        <a href="{{ route('devoluciones.index') }}"
                            class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const ventas = @json($ventas);

        function cargarProductos() {
            const ventaId = document.getElementById('venta_id').value;
            const select = document.getElementById('producto_id');
            select.innerHTML = '<option value="">Selecciona un producto</option>';

            if (ventaId) {
                const venta = ventas.find(v => v.id == ventaId);
                if (venta && venta.detalles) {
                    venta.detalles.forEach(detalle => {
                        const option = document.createElement('option');
                        option.value = detalle.producto_id;
                        option.textContent = detalle.producto.nombre + ' (Vendidos: ' + detalle.cantidad + ')';
                        select.appendChild(option);
                    });
                }
            }
        }
    </script>
</x-app-layout>