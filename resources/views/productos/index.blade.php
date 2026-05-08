<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Encabezado azul -->
            <div class="bg-blue-600 text-white px-6 py-4 rounded-t-lg flex items-center gap-3 mb-0">
                <span class="text-3xl">📦</span>
                <h2 class="text-2xl font-bold">Productos al Almacén</h2>
            </div>

            <div class="bg-gray-100 p-6 rounded-b-lg shadow">
                <div class="grid grid-cols-4 gap-4">

                    <!-- Formulario izquierda -->
                    <div class="col-span-3">
                        @if(session('success'))
                            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-3">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('productos.store') }}" id="form-producto">
                            @csrf

                            <div class="grid grid-cols-2 gap-3 mb-3">
                                <div>
                                    <label class="block text-gray-700 font-bold mb-1">Familia/Categoría <span class="text-red-500">*</span></label>
                                    <select name="categoria_id"
                                        class="w-full border border-gray-300 rounded px-3 py-2 bg-white" required>
                                        <option value="">Selecciona...</option>
                                        @foreach($categorias as $categoria)
                                            <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-bold mb-1">Detalle Familia <span class="text-red-500">*</span></label>
                                    <input type="text" name="color" placeholder="Color/Detalle"
                                        class="w-full border border-gray-300 rounded px-3 py-2 bg-white">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3 mb-3">
                                <div>
                                    <label class="block text-gray-700 font-bold mb-1">Descripción del Producto <span class="text-red-500">*</span></label>
                                    <input type="text" name="nombre"
                                        class="w-full border border-gray-300 rounded px-3 py-2 bg-white" required>
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-bold mb-1">Unidad de medida</label>
                                    <input type="text" value="UNIDADES"
                                        class="w-full border border-gray-300 rounded px-3 py-2 bg-white">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3 mb-3">
                                <div>
                                    <label class="block text-gray-700 font-bold mb-1">Código (SKU) <span class="text-red-500">*</span></label>
                                    <input type="text" name="sku"
                                        class="w-full border border-gray-300 rounded px-3 py-2 bg-white" required>
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-bold mb-1">Proveedor <span class="text-red-500">*</span></label>
                                    <select name="proveedor_id"
                                        class="w-full border border-gray-300 rounded px-3 py-2 bg-white" required>
                                        <option value="">Selecciona...</option>
                                        @foreach($proveedores as $proveedor)
                                            <option value="{{ $proveedor->id }}">{{ $proveedor->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-3 mb-3">
                                <div>
                                    <label class="block text-gray-700 font-bold mb-1">Precio de Costo <span class="text-red-500">*</span></label>
                                    <input type="number" name="precio_costo" step="0.01" min="0"
                                        class="w-full border border-gray-300 rounded px-3 py-2 bg-white" required>
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-bold mb-1">Precio Venta Unitario <span class="text-red-500">*</span></label>
                                    <input type="number" name="precio_venta" step="0.01" min="0"
                                        class="w-full border border-gray-300 rounded px-3 py-2 bg-white" required>
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-bold mb-1">Estado</label>
                                    <select name="estado"
                                        class="w-full border border-gray-300 rounded px-3 py-2 bg-white">
                                        <option value="activo">Activo</option>
                                        <option value="inactivo">Inactivo</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3 mb-4">
                                <div>
                                    <label class="block text-gray-700 font-bold mb-1">Stock Mínimo</label>
                                    <input type="number" name="stock_minimo" value="5" min="0"
                                        class="w-full border border-gray-300 rounded px-3 py-2 bg-white">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-bold mb-1">Stock Máximo (Cantidad Inicial)</label>
                                    <input type="number" name="cantidad" value="0" min="0"
                                        class="w-full border border-gray-300 rounded px-3 py-2 bg-white">
                                </div>
                            </div>

                            <!-- Botones formulario -->
                            <div class="flex gap-3 mb-4">
                                <a href="{{ route('productos.index') }}"
                                    class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                                    Cancelar
                                </a>
                                <button type="submit"
                                    class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
                                    Guardar Producto
                                </button>
                            </div>
                        </form>

                        <!-- Buscador -->
                        <div class="flex gap-2 mb-2">
                            <span class="font-bold text-gray-700">Buscar:</span>
                            <input type="text" id="buscar" placeholder="🔍"
                                class="border border-gray-300 rounded px-3 py-1 w-64"
                                oninput="filtrarTabla()">
                        </div>

                        <!-- Tabla productos -->
                        <table class="w-full border-collapse">
                            <thead>
                                <tr style="background-color: #c0186c;">
                                    <th class="px-3 py-2 text-white text-left">PRODUCTO</th>
                                    <th class="px-3 py-2 text-white text-left">SKU</th>
                                    <th class="px-3 py-2 text-white text-left">CATEGORÍA</th>
                                    <th class="px-3 py-2 text-white text-right">P.COSTO</th>
                                    <th class="px-3 py-2 text-white text-right">P.VENTA</th>
                                    <th class="px-3 py-2 text-white text-center">STOCK</th>
                                    <th class="px-3 py-2 text-white text-center">ACTIVO</th>
                                </tr>
                            </thead>
                            <tbody id="tabla-productos">
                                @foreach($productos as $producto)
                                <tr class="producto-row" style="background-color: #1a1a2e; color: white; border-bottom: 1px solid #333;"
                                    onclick="seleccionarProducto({{ $producto->id }})"
                                    style="cursor: pointer;">
                                    <td class="px-3 py-2">{{ $producto->nombre }}</td>
                                    <td class="px-3 py-2">{{ $producto->sku }}</td>
                                    <td class="px-3 py-2">{{ $producto->categoria->nombre }}</td>
                                    <td class="px-3 py-2 text-right">${{ number_format($producto->precio_costo, 2) }}</td>
                                    <td class="px-3 py-2 text-right">${{ number_format($producto->precio_venta, 2) }}</td>
                                    <td class="px-3 py-2 text-center">{{ $producto->cantidad }}</td>
                                    <td class="px-3 py-2 text-center">
                                        {{ $producto->estado == 'activo' ? '✅' : '❌' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Botones derecha -->
                    <div class="col-span-1 flex flex-col gap-3 pt-8">
                        <a href="{{ route('productos.create') }}"
                            class="bg-purple-600 text-white px-4 py-3 rounded text-center font-bold hover:bg-purple-700">
                            Nueva Producto
                        </a>
                        <button onclick="modificarProducto()"
                            class="bg-blue-500 text-white px-4 py-3 rounded text-center font-bold hover:bg-blue-600">
                            Modificar Producto
                        </button>
                        <button onclick="eliminarProducto()"
                            class="bg-red-500 text-white px-4 py-3 rounded text-center font-bold hover:bg-red-600">
                            Eliminar Producto
                        </button>
                        <a href="{{ route('productos.index') }}"
                            class="bg-green-500 text-white px-4 py-3 rounded text-center font-bold hover:bg-green-600 mt-auto">
                            Retornar
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        let productoSeleccionado = null;

        function filtrarTabla() {
            let valor = document.getElementById('buscar').value.toLowerCase();
            document.querySelectorAll('.producto-row').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(valor) ? '' : 'none';
            });
        }

        function seleccionarProducto(id) {
            productoSeleccionado = id;
            document.querySelectorAll('.producto-row').forEach(row => {
                row.style.backgroundColor = '#1a1a2e';
            });
            event.currentTarget.style.backgroundColor = '#c0186c';
        }

        function modificarProducto() {
            if (!productoSeleccionado) {
                alert('Selecciona un producto de la tabla primero');
                return;
            }
            window.location.href = `/productos/${productoSeleccionado}/edit`;
        }

        function eliminarProducto() {
            if (!productoSeleccionado) {
                alert('Selecciona un producto de la tabla primero');
                return;
            }
            if (confirm('¿Desactivar este producto?')) {
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = `/productos/${productoSeleccionado}`;
                form.innerHTML = `
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="_method" value="DELETE">`;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</x-app-layout>