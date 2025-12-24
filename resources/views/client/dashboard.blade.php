<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl text-slate-400 font-bold mb-6">Estado de cuenta</h1>

        <div class="bg-white shadow rounded-lg p-6 mb-8">
            <h2 class="text-xl font-semibold mb-4">Resumen</h2>
            <p><strong>Cliente:</strong> {{ $client->full_name }}</p>
            <p><strong>CI:</strong> {{ $client->ci }}</p>
            <p><strong>Total adeudado:</strong> PYG {{ number_format($totalPending, 0, ',', '.') }}</p>
        </div>

        @if ($pendingInvoices->isEmpty())
            <p class="text-gray-600">No tienes facturas pendientes.</p>
        @else
            <h2 class="text-xl text-slate-400 font-semibold mb-4">Facturas pendientes</h2>
            <div class="bg-white space-y-4">
                @foreach ($pendingInvoices as $invoice)
                    <div class="border border-gray-200 rounded p-4">
                        <div class="flex justify-between">
                            <div>
                                <p class="font-medium">{{ $invoice->invoice_number }}</p>
                                <p class="text-sm text-gray-600">
                                    {{ date_format(date_create($invoice->period_start), 'd/m') }} -
                                    {{ date_format(date_create($invoice->period_end), 'd/m/y') }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold">PYG {{ number_format($invoice->total, 0, ',', '.') }}</p>
                                <a href="{{ route('client.invoices.print', $invoice) }}"
                                    class="text-blue-600 hover:underline text-sm" target="_blank">
                                    Imprimir
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="mt-8">
            <a href="{{ route('client.invoices') }}" class="text-blue-600 hover:underline">
                Ver historial completo →
            </a>
        </div>
    </div>
</x-app-layout>
