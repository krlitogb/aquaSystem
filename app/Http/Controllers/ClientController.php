<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use App\Models\Neighborhood;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    public function create()
    {
        $neighborhoods = Neighborhood::where('is_active', true)->get();
        return view('admin.clients.create', compact('neighborhoods'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'ci' => 'required|string|unique:clients,ci|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'neighborhood_id' => 'nullable|exists:neighborhoods,id',
        ]);

        // Crear usuario para login
        $user = User::create([
            'name' => $validated['full_name'],
            'email' => $validated['ci'], // CI como email/login
            'password' => Hash::make($validated['ci']), // CI como contraseña inicial
            'is_active' => true,
        ]);

        $user->assignRole('cliente');

        // Crear cliente
        Client::create([
            'user_id' => $user->id,
            'full_name' => $validated['full_name'],
            'ci' => $validated['ci'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'neighborhood_id' => $validated['neighborhood_id'],
            'is_active' => true,
        ]);

        return redirect()->route('admin.clients.create')
            ->with('success', 'Cliente registrado. Login: CI, Contraseña: CI');
    }

    public function index()
    {
        $clients = Client::with(['user', 'neighborhood.zone'])
            ->where('is_active', true)
            ->latest()
            ->get();
        return view('admin.clients.index', compact('clients'));
    }
}
