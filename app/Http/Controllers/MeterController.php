<?php

namespace App\Http\Controllers;

use App\Models\Meter;
use App\Models\Client;
use App\Models\RateCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MeterController extends Controller
{
    // Mostrar lista de todos los medidores
    public function index()
    {
        $meters = Meter::with(['client', 'rateCategory'])->latest()->get();
        return view('admin.meters.index', compact('meters'));
    }

    // Mostrar formulario para crear medidor
    public function create()
    {
        // Solo usuarios con rol "cliente"
        $clients = Client::where('is_active', 1)->orderBy('full_name')->get();
        $categories = RateCategory::orderBy('name')->get();

        return view('admin.meters.create', compact('clients', 'categories'));
    }

    // Guardar nuevo medidor
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'serial_number' => ['required', 'string', 'max:255', 'unique:meters'],
            'rate_category_id' => ['required', 'exists:rate_categories,id'],
        ]);

        Meter::create($validated);

        return redirect()->route('admin.meters.index')
            ->with('success', 'Medidor registrado correctamente.');
    }
}
