<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\Meter;
use App\Models\RateCategory;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateMonthlyInvoices extends Command
{
    protected $signature = 'invoices:generate {--month= : Mes en formato YYYY-MM}';
    protected $description = 'Genera facturas mensuales para todos los medidores';

    public function handle()
    {
        $month = $this->option('month') ?? Carbon::now()->format('Y-m');
        $periodStart = Carbon::parse($month)->startOfMonth();
        $periodEnd = Carbon::parse($month)->endOfMonth();
        $issueDate = Carbon::now();
        $dueDate = $issueDate->copy()->addDays(15);

        $this->info("Generando facturas para el período: {$periodStart->format('Y-m-d')} a {$periodEnd->format('Y-m-d')}");

        $meters = Meter::with([
            'client.user',      // Carga el User a través de Client
            'client',           // Por si se necesita información del cliente
            'rateCategory',
            'readings'
        ])
            ->whereHas('client')    // Solo medidores con cliente asignado
            ->get();
        $invoiceNumber = 1;

        foreach ($meters as $meter) {
            // Saltar si ya existe una factura para este período
            if ($meter->invoices()->whereBetween('period_start', [$periodStart, $periodEnd])->exists()) {
                $this->warn("Factura ya existe para medidor {$meter->serial_number}");
                continue;
            }

            $user = $meter->client->user;

            $category = $meter->rateCategory;
            $total = 0;
            $readingStart = null;
            $readingEnd = null;
            $consumption = null;
            $unitPrice = 0;
            $fixedAmount = 0;



            if ($category->is_fixed_only) {
                // Tarifa fija
                $total = $category->fixed_amount;
                $fixedAmount = $category->fixed_amount;
            } else {
                // Por consumo
                $readings = $meter->readings
                    ->where('reading_date', '>=', $periodStart)
                    ->where('reading_date', '<=', $periodEnd)
                    ->sortByDesc('reading_date');

                if ($readings->isEmpty()) {
                    $this->warn("Sin lecturas para medidor {$meter->serial_number} en este mes");
                    continue;
                }

                $readingEnd = $readings->first()->value;
                // Buscar lectura anterior (última antes del período)
                $previousReading = $meter->readings()
                    ->where('reading_date', '<', $periodStart)
                    ->orderBy('reading_date', 'desc')
                    ->first();

                $readingStart = $previousReading ? $previousReading->value : 0;
                $consumption = $readingEnd - $readingStart;
                $unitPrice = $category->meter_rate;
                $total = $consumption * $unitPrice;
            }

            Invoice::create([
                'user_id' => $user->id,
                'meter_id' => $meter->id,
                'invoice_number' => 'FAC-' . $periodStart->format('Y-m') . '-' . str_pad($invoiceNumber++, 3, '0', STR_PAD_LEFT),
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
                'reading_start' => $readingStart,
                'reading_end' => $readingEnd,
                'consumption' => $consumption,
                'unit_price' => $unitPrice,
                'fixed_amount' => $fixedAmount,
                'total' => $total,
                'status' => 'pendiente',
                'issue_date' => $issueDate,
                'due_date' => $dueDate,
            ]);

            $this->info("Factura generada: {$meter->serial_number} - Total: PYG " . number_format($total, 0, ',', '.'));
        }

        $this->info('Facturación completada.');
    }
}
