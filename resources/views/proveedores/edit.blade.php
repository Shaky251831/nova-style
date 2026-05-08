<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Proveedor
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('proveedores.update', $proveedor) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Nombre</label>
                        <input type="text" name="nombre"
                            value="{{ old('nombre', $proveedor->nombre) }}"
                            class="w-full border border-gray-300 rounded px-3 py-2" required>
                        @error('nombre')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">RFC</label>
                        <input type="text" name="rfc"
                            value="{{ old('rfc', $proveedor->rfc) }}"
                            class="w-full border border-gray-300 rounded px-3 py-2">
                        @error('rfc')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Dirección</label>
                        <input type="text" name="direccion"
                            value="{{ old('direccion', $proveedor->direccion) }}"
                            class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Teléfono</label>
                        <input type="text" name="telefono"
                            value="{{ old('telefono', $proveedor->telefono) }}"
                            class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Correo</label>
                        <input type="email" name="correo"
                            value="{{ old('correo', $proveedor->correo) }}"
                            class="w-full border border-gray-300 rounded px-3 py-2" required>
                        @error('correo')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Persona de Contacto</label>
                        <input type="text" name="contacto"
                            value="{{ old('contacto', $proveedor->contacto) }}"
                            class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Estado</label>
                        <select name="estado"
                            class="w-full border border-gray-300 rounded px-3 py-2">
                            <option value="activo" {{ $proveedor->estado == 'activo' ? 'selected' : '' }}>
                                Activo
                            </option>
                            <option value="inactivo" {{ $proveedor->estado == 'inactivo' ? 'selected' : '' }}>
                                Inactivo
                            </option>
                        </select>
                    </div>

                    <div class="flex gap-4 mt-4">
                        <button type="submit"
                            class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
                            Actualizar Proveedor
                        </button>
                        <a href="{{ route('proveedores.index') }}"
                            class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>