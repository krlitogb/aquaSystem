<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Panel de Administración</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Gestión de clientes -->
            <a href="{{ route('admin.clients.index') }}"
                class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                <h2 class="text-xl font-semibold text-gray-800">👥 Clientes</h2>
                <p class="mt-2 text-gray-600">Registrar, editar y gestionar clientes</p>
            </a>

            <!-- Gestión de medidores -->
            <a href="{{ route('admin.meters.index') }}"
                class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                <h2 class="text-xl font-semibold text-gray-800">💧 Medidores</h2>
                <p class="mt-2 text-gray-600">Asignar medidores y categorías de tarifa</p>
            </a>

            <!-- Lecturas -->
            <a href="{{ route('admin.readings.create') }}"
                class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                <h2 class="text-xl font-semibold text-gray-800">📖 Lecturas</h2>
                <p class="mt-2 text-gray-600">Registrar lecturas en campo</p>
            </a>

            <!-- Facturación -->
            <a href="{{ route('admin.invoices.index') }}"
                class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                <h2 class="text-xl font-semibold text-gray-800">🧾 Facturación</h2>
                <p class="mt-2 text-gray-600">Generar y gestionar facturas mensuales</p>
            </a>

            <!-- Zonas y barrios -->
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">🌍 Ubicaciones</h2>
                <div class="space-y-2">
                    <a href="#" class="block text-blue-600 hover:underline">Gestionar zonas</a>
                    <a href="#" class="block text-blue-600 hover:underline">Gestionar barrios</a>
                </div>
            </div>

            <!-- Reportes (futuro) -->
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">📊 Reportes</h2>
                <p class="text-gray-600">Próximamente...</p>
            </div>
        </div>
    </div>
</x-app-layout>
