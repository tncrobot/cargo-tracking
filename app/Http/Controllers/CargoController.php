<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CargoController extends Controller
{
    public function track(Request $request): View
    {
        $validated = $request->validate([
            'tracking_number' => 'required|string|max:255',
        ]);

        $trackingNumber = strtoupper(trim($validated['tracking_number']));
        $cargo = Cargo::with(['histories' => fn ($query) => $query->latest()])
            ->where('tracking_number', $trackingNumber)
            ->first();

        return view('welcome', compact('cargo', 'trackingNumber'));
    }

    public function index()
    {
        $cargos = Cargo::latest()->get();

        return view('cargos.index', compact('cargos'));
    }

    public function create()
    {
        return view('cargos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sender_name' => 'required|string|max:255',
            'sender_contact' => 'nullable|string|max:50',

            'receiver_name' => 'required|string|max:255',
            'receiver_contact' => 'nullable|string|max:50',

            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',

            'cargo_type' => 'nullable|string|max:255',
            'weight' => 'nullable|numeric|min:0',
            'shipping_fee' => 'nullable|numeric|min:0',

            'estimated_delivery' => 'nullable|date',
        ]);

        $validated['tracking_number'] =
            'TRK-' . date('Y') . '-' . strtoupper(Str::random(6));

        $validated['status'] = 'Pending';

        $cargo = Cargo::create($validated);

        $cargo->histories()->create([
            'status' => 'Pending',
            'location' => $cargo->origin,
            'remarks' => 'Cargo shipment created.',
        ]);

        return redirect()
            ->route('cargos.show', $cargo)
            ->with('success', 'Cargo created successfully.');
    }

    public function show(Cargo $cargo)
    {
        $cargo->load('histories');

        return view('cargos.show', compact('cargo'));
    }

    public function edit(Cargo $cargo)
    {
        return view('cargos.edit', compact('cargo'));
    }

    public function update(Request $request, Cargo $cargo)
    {
        $validated = $request->validate([
            'sender_name' => 'required|string|max:255',
            'sender_contact' => 'nullable|string|max:50',

            'receiver_name' => 'required|string|max:255',
            'receiver_contact' => 'nullable|string|max:50',

            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',

            'cargo_type' => 'nullable|string|max:255',
            'weight' => 'nullable|numeric|min:0',
            'shipping_fee' => 'nullable|numeric|min:0',

            'status' => 'required|string',
            'estimated_delivery' => 'nullable|date',
        ]);

        $oldStatus = $cargo->status;

        $cargo->update($validated);

        if ($oldStatus !== $cargo->status) {

            $cargo->histories()->create([
                'status' => $cargo->status,
                'location' => $cargo->destination,
                'remarks' => 'Cargo status updated.',
            ]);
        }

        return redirect()
            ->route('cargos.show', $cargo)
            ->with('success', 'Cargo updated successfully.');
    }

    public function destroy(Cargo $cargo)
    {
        $cargo->delete();

        return redirect()
            ->route('cargos.index')
            ->with('success', 'Cargo deleted successfully.');
    }
}