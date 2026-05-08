<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Registrar Nuevo Producto
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('productos.store') }}">
                    @csrf

                    <div class="grid grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Nombre</label>
                            <input type="text" name="nombre" value="{{ old('nombre') }}"
                                class="w-full border border-gray-300 rounded px-3 py-2" required>
                            @error('nombre')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">SKU</label>
                            <input type="text" name="sku" value="{{ old('sku') }}"
                                class="w-full border border-gray-300 rounded px-3 py-2" required>
                            @error('sku')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Categoría</label>
                            <select name="categoria_id"
                                class="w-full border border-gray-300 rounded px-3 py-2" required>
                                <option value="">Selecciona una categoría</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                @endforeach
                            </select>
                            @error('categoria_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Proveedor</label>
                            <select name="proveedor_id"
                                class="w-full border border-gray-300 rounded px-3 py-2" required>
                                <option value="">Selecciona un proveedor</option>
                                @foreach($proveedores as $proveedor)
                                    <option value="{{ $proveedor->id }}">{{ $proveedor->nombre }}</option>
                                @endforeach
                            </select>
                            @error('proveedor_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Precio Costo</label>
                            <input type="number" name="precio_costo" value="{{ old('precio_costo') }}"
                                class="w-full border border-gray-300 rounded px-3 py-2"
                                step="0.01" min="0" required>
                            @error('precio_costo')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Precio Venta</label>
                            <input type="number" name="precio_venta" value="{{ old('precio_venta') }}"
                                class="w-full border border-gray-300 rounded px-3 py-2"
                                step="0.01" min="0" required>
                            @error('precio_venta')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Cantidad Inicial</label>
                            <input type="number" name="cantidad" value="{{ old('cantidad', 0) }}"
                                class="w-full border border-gray-300 rounded px-3 py-2"
                                min="0" required>
                            @error('cantidad')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Stock Mínimo</label>
                            <input type="number" name="stock_minimo" value="{{ old('stock_minimo', 5) }}"
                                class="w-full border border-gray-300 rounded px-3 py-2"
                                min="0" required>
                            @error('stock_minimo')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Talla</label>
                            <input type="text" name="talla" value="{{ old('talla') }}"
                                class="w-full border border-gray-300 rounded px-3 py-2">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Color</label>
                            <input type="text" name="color" value="{{ old('color') }}"
                                class="w-full border border-gray-300 rounded px-3 py-2">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Estado</label>
                            <select name="estado"
                                class="w-full border border-gray-300 rounded px-3 py-2">
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                                <option value="discontinuado">Discontinuado</option>
                            </select>
                        </div>

                        <div class="mb-4 col-span-2">
                            <label class="block text-gray-700 font-bold mb-2">Descripción</label>
                            <textarea name="descripcion"
                                class="w-full border border-gray-300 rounded px-3 py-2"
                                rows="3">{{ old('descripcion') }}</textarea>
                        </div>
                    </div>

                    <div class="flex gap-4 mt-4">
                        <button type="submit"
                            class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
                            Guardar Producto
                        </button>
                        <a href="{{ route('productos.index') }}"
                            class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>