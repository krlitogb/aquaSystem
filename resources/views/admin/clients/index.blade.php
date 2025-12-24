<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Clientes</h1>
            <a href="{{ route('admin.clients.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Registrar cliente
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if ($clients->isEmpty())
            <p class="text-gray-600">No hay clientes registrados.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full border-slate-950 bg-slate-300">
                    <thead>
                        <tr class=" border-slate-950">
                            <th class="py-2 px-4 border">Nombre</th>
                            <th class="py-2 px-4 border">CI</th>
                            <th class="py-2 px-4 border">Barrio</th>
                            <th class="py-2 px-4 border">Zona</th>
                            <th class="py-2 px-4 border">Login</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($clients as $client)
                            <tr class="hover:bg-yellow-50">
                                <td class="py-2 px-4 border">{{ $client->full_name }}</td>
                                <td class="py-2 px-4 border">{{ $client->ci }}</td>
                                <td class="py-2 px-4 border">{{ $client->neighborhood?->name ?? '—' }}</td>
                                <td class="py-2 px-4 border">{{ $client->neighborhood?->zone?->name ?? '—' }}</td>
                                <td class="py-2 px-4 border">{{ $client->user?->email ?? 'CI' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
