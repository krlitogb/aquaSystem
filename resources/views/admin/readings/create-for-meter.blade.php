<x-app-layout>
    <div class="container mx-auto px-4 py-8 max-w-md">
        <h1 class="text-2xl text-lime-800 font-bold mb-4">Registrar lectura</h1>
        <p class="mb-6 text-gray-300">
            <strong>Medidor:</strong> {{ $meter->serial_number }}<br>
            <strong>Cliente:</strong> {{ $meter->user->name ?? '—' }}
        </p>

        @if ($lastReading)
            <div class="bg-blue-50 p-2 rounded mb-6">
                <p class="text-1xl text-gray-700">
                    <strong>Última lectura: </strong>
                    {{ number_format($lastReading->value, 0, ',', '.') }} m³ <br>
                    ({{ date_format(date_create($lastReading->reading_date), 'd/m/Y') }})
                </p>
            </div>
        @else
            <div class="bg-yellow-50 p-4 rounded mb-6">
                <p class="text-sm text-gray-700">
                    ⚠️ Este medidor no tiene lecturas anteriores.
                </p>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.readings.store') }}">
            @csrf
            <input type="hidden" name="meter_id" value="{{ $meter->id }}">

            <div class="mb-4">
                <label for="reading_date" class="block text-sm font-medium text-gray-400">Fecha de lectura</label>
                <input type="date" name="reading_date" id="reading_date"
                    value="{{ old('reading_date', date('Y-m-d')) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" readonly required>
            </div>

            <div class="mb-4">
                <label for="value" class="block text-sm font-medium text-gray-400">Lectura actual (m³)</label>
                <input type="number" step="0.001" name="value" id="value" value="{{ old('value') }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 text-lg" placeholder="Ej: 125.750"
                    required>
                @error('value')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            @if ($lastReading)
                <div class="mb-6 p-3 bg-green-50 rounded">
                    <p class="text-sm text-gray-700">
                        <strong>Consumo estimado:</strong>
                        <span id="consumption">—</span> m³
                    </p>
                </div>
            @endif

            <div class="flex flex-col space-y-3">
                <button type="submit" class="bg-green-600 text-white py-3 rounded hover:bg-green-700 text-lg">
                    Registrar lectura
                </button>
                <a href="{{ route('admin.readings.create') }}" class="text-center text-blue-600 hover:underline">
                    ← Buscar otro medidor
                </a>
            </div>
        </form>
    </div>

    @if ($lastReading)
        <script>
            document.getElementById('value').addEventListener('input', function() {
                const last = {{ $lastReading->value }};
                const current = parseFloat(this.value) || 0;
                const consumption = current - last;
                document.getElementById('consumption').textContent =
                    consumption >= 0 ? consumption.toFixed(3).replace('.', ',') : '—';
            });
        </script>
    @endif
</x-app-layout>
