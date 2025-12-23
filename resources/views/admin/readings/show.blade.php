<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Lecturas de medidor {{ $meter->serial_number }}</h1>
            <a href="{{ route('admin.readings.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Nueva lectura
            </a>
        </div>

        @if ($readings->isEmpty())
            <p class="text-gray-600">No hay lecturas registradas.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="py-2 px-4 border">Fecha</th>
                            <th class="py-2 px-4 border">Valor (m³)</th>
                            <th class="py-2 px-4 border">Registrado por</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($readings as $reading)
                            <tr class="hover:bg-gray-50">
                                <td class="py-2 px-4 border text-center">
                                    {{ date_format(date_create($reading->reading_date), 'd-m-Y') }}</td>
                                <td class="py-2 px-4 border text-right">
                                    {{ number_format($reading->value, 3, ',', '.') }}</td>
                                <td class="py-2 px-4 border text-center">{{ $reading->createdBy->name ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="mt-6">
            <a href="{{ route('admin.meters.index') }}" class="text-blue-600 hover:underline">← Volver a medidores</a>
        </div>
    </div>
</x-app-layout>
