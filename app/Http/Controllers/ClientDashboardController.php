<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use Illuminate\Http\Request;

class ClientDashboardController extends Controller
{
    public function index()
    {
        $client = Client::where('user_id', auth()->id())->firstOrFail();
        $pendingInvoices = $client->user->invoices()->where('status', 'pendiente')->get();
        $totalPending = $pendingInvoices->sum('total');

        return view('client.dashboard', compact('client', 'pendingInvoices', 'totalPending'));
    }

    public function invoices()
    {
        $client = Client::where('user_id', auth()->id())->firstOrFail();
        $invoices = $client->user->invoices()->latest()->get();

        return view('client.invoices', compact('client', 'invoices'));
    }

    public function printInvoice(Invoice $invoice)
    {
        // Verificar que la factura pertenece al cliente actual
        if ($invoice->user_id !== auth()->id()) {
            abort(403);
        }

        $client = Client::where('user_id', auth()->id())->firstOrFail();

        return view('client.print-invoice', compact('invoice', 'client'));
    }
}
