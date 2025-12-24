<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-white">Gestión de Medidores</h1>
            <a href="{{ route('admin.meters.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Agregar medidor
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if ($meters->isEmpty())
            <p class="text-gray-600">No hay medidores registrados.</p>
        @else
            <div class="overflow-x-auto">
                <table
                    class="min-w-full bg-transparent text-white border border-gray-200 *
                                rounded-lg divide-y divide-gray-600">
                    <thead>
                        <tr class="text-yellow-100 bg-slate-600">
                            <th class="py-2 px-4 border">Cliente</th>
                            <th class="py-2 px-4 border">N° Serie</th>
                            <th class="py-2 px-4 border">Categoría</th>
                            <th class="py-2 px-4 border">Tarifa</th>
                            <th class="py-2 px-4 border">Tipo</th>
                            <th class="py-2 px-4 border">Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($meters as $meter)
                            <tr class="hover:bg-slate-700  hover:text-black">
                                <td class="py-2 px-4 border">
                                    {{ $meter->client->full_name ?? '—' }} - CI: {{ $meter->client->ci ?? '—' }}
                                </td>
                                <td class="py-2 px-4 border">{{ $meter->serial_number }}</td>
                                <td class="py-2 px-4 border">{{ $meter->rateCategory->name ?? '—' }}</td>
                                <td class="py-2 px-4 border">
                                    {{ number_format($meter->rateCategory->fixed_amount, 0, ',', '.') }} Gs.</td>
                                <td class="py-2 px-4 border">
                                    {{ $meter->rateCategory->is_fixed_only ? 'Fija' : 'Por consumo' }}
                                </td>
                                <td class="py-2 px-4 border">
                                    <a href="{{ route('admin.meters.readings', $meter) }}"
                                        class="text-blue-500 hover:underline mr-4">
                                        Ver lecturas
                                    </a>
                                    <a href="#" class="text-blue-500 hover:underline mr-4">Editar</a>
                                    <button type="submit" class="text-red-500 hover:underline">Eliminar</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
