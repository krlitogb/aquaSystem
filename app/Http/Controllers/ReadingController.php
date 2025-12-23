<?php

namespace App\Http\Controllers;

use App\Models\Meter;
use App\Models\Reading;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReadingController extends Controller
{
    // Mostrar formulario inicial: solo número de serie
    public function create()
    {
        return view('admin.readings.create');
    }

    // Buscar medidor por número de serie
    public function lookup(Request $request)
    {
        $request->validate([
            'serial_number' => 'required|string|exists:meters,serial_number',
        ]);

        $meter = Meter::where('serial_number', $request->serial_number)->first();

        // Redirigir al formulario de lectura con el medidor
        return redirect()->route('admin.readings.create.for.meter', $meter);
    }

    // Mostrar formulario de lectura para un medidor específico
    public function createForMeter(Meter $meter)
    {
        $lastReading = $meter->readings()->orderBy('reading_date', 'desc')->first();
        return view('admin.readings.create-for-meter', compact('meter', 'lastReading'));
    }

    // Guardar nueva lectura
    public function store(Request $request)
    {
        $validated = $request->validate([
            'meter_id' => ['required', 'exists:meters,id'],
            'value' => ['required', 'numeric', 'min:0'],
            'reading_date' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $meter = Meter::findOrFail($validated['meter_id']);

        // Validación adicional: la lectura debe ser >= la última
        $lastReading = $meter->readings()->orderBy('reading_date', 'desc')->first();
        if ($lastReading && $validated['value'] < $lastReading->value) {
            return back()->withErrors([
                'value' => 'La lectura no puede ser menor que la anterior (' . $lastReading->value . ' m³).'
            ])->withInput();
        }

        Reading::create([
            'meter_id' => $validated['meter_id'],
            'reading_date' => $validated['reading_date'],
            'value' => $validated['value'],
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.meters.readings', $meter)
            ->with('success', 'Lectura registrada correctamente.');
    }

    // Mostrar historial de lecturas de un medidor
    public function show(Meter $meter)
    {
        $readings = $meter->readings;
        return view('admin.readings.show', compact('meter', 'readings'));
    }
}
