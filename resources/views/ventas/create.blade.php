<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight bg-blue-600 px-6 py-4 rounded">
            💲 Registro de Ventas
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('ventas.store') }}" id="form-venta">
                    @csrf

                    <!-- Encabezado -->
                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-1">Tipo Comprobante</label>
                            <select class="w-full border border-gray-300 rounded px-3 py-2">
                                <option>TICKET</option>
                                <option>FACTURA</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-1">Fecha/Hora de Emisión</label>
                            <input type="text" id="fecha_hora"
                                class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-100"
                                readonly>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-1">Cliente</label>
                            <input type="text" value="CLIENTES VARIOS"
                                class="w-full border border-gray-300 rounded px-3 py-2">
                        </div>
                    </div>

                    <!-- Buscar producto -->
                    <div class="mb-3">
                        <input type="text" id="buscar" placeholder="🔍 Buscar producto por nombre o SKU..."
                            class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>

                    <!-- Productos disponibles -->
                    <div class="mb-4 max-h-32 overflow-y-auto border border-gray-200 rounded">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100 sticky top-0">
                                <tr>
                                    <th class="px-3 py-2 text-left">SKU</th>
                                    <th class="px-3 py-2 text-left">Nombre</th>
                                    <th class="px-3 py-2 text-left">Precio</th>
                                    <th class="px-3 py-2 text-left">Stock</th>
                                    <th class="px-3 py-2 text-left">Agregar</th>
                                </tr>
                            </thead>
                            <tbody id="tabla-productos">
                                @foreach($productos as $producto)
                                <tr class="producto-row border-b hover:bg-gray-50">
                                    <td class="px-3 py-1">{{ $producto->sku }}</td>
                                    <td class="px-3 py-1">{{ $producto->nombre }}</td>
                                    <td class="px-3 py-1">${{ number_format($producto->precio_venta, 2) }}</td>
                                    <td class="px-3 py-1">{{ $producto->cantidad }}</td>
                                    <td class="px-3 py-1">
                                        <button type="button"
                                            onclick="agregarProducto({{ $producto->id }}, '{{ $producto->nombre }}', {{ $producto->precio_venta }}, {{ $producto->precio_costo }}, {{ $producto->cantidad }})"
                                            class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 font-bold">
                                            Agregar
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Carrito con estilo oscuro -->
                    <table class="w-full border-collapse mb-4">
                        <thead>
                            <tr style="background-color: #c0186c;">
                                <th class="px-4 py-2 text-white text-left">PRODUCTO</th>
                                <th class="px-4 py-2 text-white text-center">CANTIDAD</th>
                                <th class="px-4 py-2 text-white text-right">P.UNITARIO</th>
                                <th class="px-4 py-2 text-white text-right">TOTAL</th>
                                <th class="px-4 py-2 text-white text-center">QUITAR</th>
                            </tr>
                        </thead>
                        <tbody id="carrito" style="background-color: #1a1a2e; color: white;">
                            <tr id="carrito-vacio">
                                <td colspan="5" class="text-center py-8 text-gray-400">
                                    No hay productos agregados
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Método de pago y totales -->
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <div class="mb-3">
                                <label class="block text-gray-700 font-bold mb-1">Método de Pago</label>
                                <select name="metodo_pago"
                                    class="w-full border border-gray-300 rounded px-3 py-2" required>
                                    <option value="">Selecciona método</option>
                                    <option value="efectivo">PAGAR EN EFECTIVO</option>
                                    <option value="tarjeta">TARJETA BANCARIA</option>
                                    <option value="transferencia">TRANSFERENCIA</option>
                                </select>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-gray-700 font-bold mb-1">Entrega Cliente</label>
                                    <input type="number" id="entrega" step="0.01"
                                        class="w-full border border-gray-300 rounded px-3 py-2"
                                        oninput="calcularVuelto()">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-bold mb-1">Vuelto</label>
                                    <input type="number" id="vuelto"
                                        class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-100"
                                        readonly>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded border">
                            <div class="flex justify-between mb-2 text-lg">
                                <span class="font-bold">SubTotal:</span>
                                <span id="subtotal" class="font-bold">$0.00</span>
                            </div>
                            <div class="flex justify-between mb-2 text-lg">
                                <span class="font-bold">Impuesto (16%):</span>
                                <span id="impuestos" class="font-bold">$0.00</span>
                            </div>
                            <div class="flex justify-between text-xl border-t pt-2">
                                <span class="font-bold">Importe Total:</span>
                                <span id="total" class="font-bold text-blue-600">$0.00</span>
                            </div>
                        </div>
                    </div>

                    <div id="productos-input"></div>

                    <!-- Botones -->
                    <div class="flex gap-4 mt-6">
                        <a href="{{ route('ventas.index') }}"
                            class="bg-gray-500 text-white px-8 py-3 rounded hover:bg-gray-600 text-lg w-1/2 text-center">
                            Cancelar
                        </a>
                        <button type="submit"
                            class="bg-blue-500 text-white px-8 py-3 rounded hover:bg-blue-600 text-lg w-1/2">
                            Guardar Venta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let carrito = [];

        // Mostrar fecha y hora actual
        function actualizarFecha() {
            const ahora = new Date();
            document.getElementById('fecha_hora').value = ahora.toLocaleString('es-MX');
        }
        actualizarFecha();
        setInterval(actualizarFecha, 1000);

        function agregarProducto(id, nombre, precio, costo, stock) {
            let item = carrito.find(p => p.id === id);
            if (item) {
                if (item.cantidad < stock) {
                    item.cantidad++;
                } else {
                    alert('No hay suficiente stock');
                    return;
                }
            } else {
                carrito.push({ id, nombre, precio, costo, cantidad: 1, stock });
            }
            actualizarCarrito();
        }

        function quitarProducto(id) {
            carrito = carrito.filter(p => p.id !== id);
            actualizarCarrito();
        }

        function actualizarCarrito() {
            let tbody = document.getElementById('carrito');
            let inputsDiv = document.getElementById('productos-input');
            let vacioRow = document.getElementById('carrito-vacio');
            inputsDiv.innerHTML = '';

            if (carrito.length === 0) {
                tbody.innerHTML = '<tr id="carrito-vacio"><td colspan="5" class="text-center py-8 text-gray-400">No hay productos agregados</td></tr>';
                document.getElementById('subtotal').textContent = '$0.00';
                document.getElementById('impuestos').textContent = '$0.00';
                document.getElementById('total').textContent = '$0.00';
                return;
            }

            tbody.innerHTML = '';
            let subtotal = 0;

            carrito.forEach((item, index) => {
                let itemSubtotal = item.precio * item.cantidad;
                subtotal += itemSubtotal;

                tbody.innerHTML += `
                    <tr style="background-color: #1a1a2e; color: white; border-bottom: 1px solid #333;">
                        <td class="px-4 py-2">${item.nombre}</td>
                        <td class="px-4 py-2 text-center">${item.cantidad}</td>
                        <td class="px-4 py-2 text-right">$${item.precio.toFixed(2)}</td>
                        <td class="px-4 py-2 text-right">$${itemSubtotal.toFixed(2)}</td>
                        <td class="px-4 py-2 text-center">
                            <button type="button" onclick="quitarProducto(${item.id})"
                                class="bg-red-500 text-white px-2 py-1 rounded text-sm">Quitar</button>
                        </td>
                    </tr>`;

                inputsDiv.innerHTML += `
                    <input type="hidden" name="productos[${index}][id]" value="${item.id}">
                    <input type="hidden" name="productos[${index}][cantidad]" value="${item.cantidad}">`;
            });

            let impuestos = subtotal * 0.16;
            let total = subtotal + impuestos;

            document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
            document.getElementById('impuestos').textContent = '$' + impuestos.toFixed(2);
            document.getElementById('total').textContent = '$' + total.toFixed(2);

            calcularVuelto();
        }

        function calcularVuelto() {
            let entrega = parseFloat(document.getElementById('entrega').value) || 0;
            let total = parseFloat(document.getElementById('total').textContent.replace('$', '')) || 0;
            let vuelto = entrega - total;
            document.getElementById('vuelto').value = vuelto >= 0 ? vuelto.toFixed(2) : '0.00';
        }

        document.getElementById('buscar').addEventListener('input', function() {
            let valor = this.value.toLowerCase();
            document.querySelectorAll('.producto-row').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(valor) ? '' : 'none';
            });
        });
    </script>
</x-app-layout>