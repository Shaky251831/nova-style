<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reportes
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-3 gap-6">

                <a href="{{ route('reportes.ventas') }}"
                   class="bg-blue-500 text-white p-6 rounded-lg shadow hover:bg-blue-600 text-center">
                    <div class="text-4xl mb-3">📊</div>
                    <h3 class="text-xl font-bold">Reporte de Ventas</h3>
                    <p class="mt-2 text-blue-100">Ver historial y totales de ventas</p>
                </a>

                <a href="{{ route('reportes.inventario') }}"
                   class="bg-green-500 text-white p-6 rounded-lg shadow hover:bg-green-600 text-center">
                    <div class="text-4xl mb-3">📦</div>
                    <h3 class="text-xl font-bold">Reporte de Inventario</h3>
                    <p class="mt-2 text-green-100">Ver estado actual del inventario</p>
                </a>

                <a href="{{ route('reportes.devoluciones') }}"
                   class="bg-red-500 text-white p-6 rounded-lg shadow hover:bg-red-600 text-center">
                    <div class="text-4xl mb-3">↩️</div>
                    <h3 class="text-xl font-bold">Reporte de Devoluciones</h3>
                    <p class="mt-2 text-red-100">Ver historial de devoluciones</p>
                </a>

            </div>
        </div>
    </div>
</x-app-layout>