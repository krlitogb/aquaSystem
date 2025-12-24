<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Comprobante - {{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .invoice-details {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>COMPROBANTE DE FACTURA</h1>
            <p>{{ $invoice->invoice_number }}</p>
        </div>

        <div class="invoice-details">
            <p><strong>Cliente:</strong> {{ $invoice->user->client->full_name ?? $invoice->user->name }}</p>
            <p><strong>CI:</strong> {{ $client->ci ?? '—' }}</p>
            <p><strong>Período:</strong> {{ date_format(date_create($invoice->period_start), 'd/m') }} a
                {{ date_format(date_create($invoice->period_end), 'd/m/y') }}</p>
            <p><strong>Fecha de emisión:</strong> {{ date_format(date_create($invoice->issue_date), 'd/m/Y') }}</p>
            <p><strong>Estado:</strong> {{ ucfirst($invoice->status) }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Concepto</th>
                    <th class="text-right">Monto (PYG)</th>
                </tr>
            </thead>
            <tbody>
                @if ($invoice->fixed_amount > 0)
                    <tr>
                        <td>Tarifa fija mensual</td>
                        <td class="text-right">
                            {{ number_format($invoice->fixed_amount, 0, ',', '.') }}
                        </td>
                    </tr>
                @else
                    <tr>
                        <td>Consumo: {{ number_format($invoice->consumption, 3, ',', '.') }} m³</td>
                        <td class="text-right">{{ number_format($invoice->total, 0, ',', '.') }}</td>
                    </tr>
                @endif
            </tbody>
            <tfoot>
                <tr>
                    <th>Total a pagar</th>
                    <th class="text-right">PYG {{ number_format($invoice->total, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>

        <div class="footer">
            <p>Este es un comprobante válido generado electrónicamente.</p>
            <p>{{ now()->format('d/m/Y H:i') }}</p>
        </div>
    </div>
</body>

</html>
