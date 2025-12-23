<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl text-cyan-600 font-bold">Facturas</h1>
            <form method="POST" action="{{ route('admin.invoices.generate') }}">
                @csrf
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-700">
                    Generar facturas de este mes
                </button>
            </form>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if ($invoices->isEmpty())
            <p class="text-gray-600">No hay facturas generadas.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="py-2 px-4 border">N° Factura</th>
                            <th class="py-2 px-4 border">Cliente</th>
                            <th class="py-2 px-4 border">Medidor</th>
                            <th class="py-2 px-4 border">Período</th>
                            <th class="py-2 px-4 border">Total</th>
                            <th class="py-2 px-4 border">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoices as $invoice)
                            <tr class="hover:bg-gray-50">
                                <td class="py-2 px-4 border">{{ $invoice->invoice_number }}</td>
                                <td class="py-2 px-4 border">{{ $invoice->user->name }}</td>
                                <td class="py-2 px-4 border">{{ $invoice->meter->serial_number }}</td>
                                <td class="py-2 px-4 border">
                                    {{ date_format(date_create($invoice->period_start), 'd/m') }} -
                                    {{ date_format(date_create($invoice->period_end), 'd/m') }} -
                                </td>
                                <td class="py-2 px-4 border text-right">
                                    {{ number_format($invoice->total, 0, ',', '.') }} G.</td>
                                <td class="py-2 px-4 border text-center">
                                    <span
                                        class="px-2 py-1 rounded text-xs
                                        @if ($invoice->status == 'pendiente') bg-yellow-100 text-yellow-800
                                        @elseif($invoice->status == 'pagado') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800 @endif">
                                        {{ $invoice->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
