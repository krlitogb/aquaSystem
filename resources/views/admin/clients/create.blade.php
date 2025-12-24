<x-app-layout>
    <div class="container mx-auto px-4 py-8 max-w-2xl">
        <h1 class="text-2xl font-bold mb-6 text-blue-600">Registrar nuevo cliente</h1>

        <form method="POST" action="{{ route('admin.clients.store') }}">
            @csrf

            <div class="mb-4">
                <label for="full_name" class="block text-sm font-medium text-gray-400">Nombre completo</label>
                <input type="text" name="full_name" id="full_name" required
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <div class="mb-4">
                <label for="ci" class="block text-sm font-medium text-gray-400">Cédula de identidad (CI)</label>
                <input type="text" name="ci" id="ci" required
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Ej: 1234567">
                <p class="text-xs text-gray-500 mt-1">Se usará como usuario y contraseña inicial</p>
            </div>

            <div class="mb-4">
                <label for="phone" class="block text-sm font-medium text-gray-400">Teléfono</label>
                <input type="text" name="phone" id="phone"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <div class="mb-4">
                <label for="address" class="block text-sm font-medium text-gray-400">Dirección</label>
                <textarea name="address" id="address" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
            </div>

            <div class="mb-6">
                <label for="neighborhood_id" class="block text-sm font-medium text-gray-400">Barrio</label>
                <select name="neighborhood_id" id="neighborhood_id"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    <option value="">Seleccione un barrio</option>
                    @foreach ($neighborhoods as $neighborhood)
                        <option value="{{ $neighborhood->id }}">{{ $neighborhood->name }}
                            ({{ $neighborhood->zone->name }})
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Registrar cliente
            </button>
        </form>
    </div>
</x-app-layout>
