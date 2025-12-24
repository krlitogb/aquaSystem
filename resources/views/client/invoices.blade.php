<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Historial de facturas</h1>
            <a href="{{ route('client.dashboard') }}" class="text-blue-600 hover:underline">
                ← Volver al resumen
            </a>
        </div>

        @if ($invoices->isEmpty())
            <p class="text-gray-600">No tienes facturas registradas.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="py-2 px-4 border">N° Factura</th>
                            <th class="py-2 px-4 border">Período</th>
                            <th class="py-2 px-4 border">Total</th>
                            <th class="py-2 px-4 border">Estado</th>
                            <th class="py-2 px-4 border">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoices as $invoice)
                            <tr class="hover:bg-gray-50">
                                <td class="py-2 px-4 border">{{ $invoice->invoice_number }}</td>
                                <td class="py-2 px-4 border">
                                    {{ $invoice->period_start->format('d/m') }} -
                                    {{ $invoice->period_end->format('d/m/Y') }}
                                </td>
                                <td class="py-2 px-4 border">PYG {{ number_format($invoice->total, 0, ',', '.') }}</td>
                                <td class="py-2 px-4 border">
                                    <span
                                        class="px-2 py-1 rounded text-xs
                                        @if ($invoice->status == 'pendiente') bg-yellow-100 text-yellow-800
                                        @elseif($invoice->status == 'pagado') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800 @endif">
                                        {{ $invoice->status }}
                                    </span>
                                </td>
                                <td class="py-2 px-4 border">
                                    <a href="{{ route('client.invoices.print', $invoice) }}"
                                        class="text-blue-600 hover:underline text-sm" target="_blank">
                                        Imprimir
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
