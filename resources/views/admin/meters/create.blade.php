<x-app-layout>
    <div class="container mx-auto px-4 py-8 max-w-2xl">
        <h1 class="text-2xl text-white font-bold mb-6">Registrar nuevo medidor</h1>

        <form method="POST" action="{{ route('admin.meters.store') }}">
            @csrf

            <!-- Cliente -->
            <div class="mb-4">
                <label for="user_id" class="block text-sm font-medium text-gray-400">Cliente</label>
                <select name="client_id" id="client_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                    required>
                    <option value="">Seleccione un cliente</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->full_name }} (CI: {{ $client->ci }})
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Número de serie -->
            <div class="mb-4">
                <label for="serial_number" class="block text-sm font-medium text-gray-400">Número de serie</label>
                <input type="text" name="serial_number" id="serial_number" value="{{ old('serial_number') }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                @error('serial_number')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Categoría de tarifa -->
            <div class="mb-6">
                <label for="rate_category_id" class="block text-sm font-medium text-gray-400">Categoría de
                    tarifa</label>
                <select name="rate_category_id" id="rate_category_id"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    <option value="">Seleccione una categoría</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('rate_category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                            @if ($category->is_fixed_only)
                                - Fija: PYG {{ number_format($category->fixed_amount, 0, ',', '.') }}
                            @else
                                - Consumo: PYG {{ number_format($category->meter_rate, 0, ',', '.') }}/m³
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('rate_category_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Botones -->
            <div class="flex space-x-4">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-green-600">
                    Registrar medidor
                </button>

                <button class="text-white px-4 py-2 rounded bg-red-700 hover:bg-red-400">
                    <a href="{{ route('admin.meters.index') }}">Cancelar</a>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
