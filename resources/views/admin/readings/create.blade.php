<x-app-layout>
    <div class="container mx-auto px-4 py-8 max-w-md">
        <h1 class="text-2xl font-bold mb-6 text-center">Registrar lectura en campo</h1>

        <form method="POST" action="{{ route('admin.readings.lookup') }}">
            @csrf

            <div class="mb-6">
                <label for="serial_number" class="block text-sm font-medium text-gray-700 mb-2">
                    Número de serie del medidor
                </label>
                <input type="text" name="serial_number" id="serial_number"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-3 text-lg"
                    placeholder="Ej: M-2025-001" required autofocus>
                @error('serial_number')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded hover:bg-blue-700 text-lg">
                Buscar medidor
            </button>
        </form>
    </div>
</x-app-layout>
