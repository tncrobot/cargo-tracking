<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cargo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class CargoApiController extends Controller
{
    /**
     * GET /api/cargos
     * Retrieve all shipments.
     */
    public function index(): JsonResponse
    {
        $cargos = Cargo::with('histories')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Shipments retrieved successfully.',
            'data' => $cargos,
        ], 200);
    }

    /**
     * POST /api/cargos
     * Create a shipment.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'sender_name' => ['required', 'string', 'max:255'],
            'sender_contact' => ['nullable', 'string', 'max:50'],
            'receiver_name' => ['required', 'string', 'max:255'],
            'receiver_contact' => ['nullable', 'string', 'max:50'],
            'origin' => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255'],
            'cargo_type' => ['nullable', 'string', 'max:100'],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'shipping_fee' => ['nullable', 'numeric', 'min:0'],
            'estimated_delivery' => ['nullable', 'date'],
        ]);

        try {
            $cargo = DB::transaction(function () use ($validated) {
                $cargo = Cargo::create([
                    ...$validated,
                    'tracking_number' => $this->generateTrackingNumber(),
                    'status' => 'Pending',
                ]);

                $cargo->histories()->create([
                    'status' => 'Pending',
                    'location' => $cargo->origin,
                    'remarks' => 'Shipment created.',
                ]);

                return $cargo->load('histories');
            });

            return response()->json([
                'success' => true,
                'message' => 'Shipment created successfully.',
                'data' => $cargo,
            ], 201);

        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to create shipment.',
            ], 500);
        }
    }

    /**
     * GET /api/cargos/{cargo}
     * Retrieve one shipment.
     */
    public function show(Cargo $cargo): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Shipment retrieved successfully.',
            'data' => $cargo->load('histories'),
        ], 200);
    }

    /**
     * PUT/PATCH /api/cargos/{cargo}
     * Update a shipment.
     */
    public function update(Request $request, Cargo $cargo): JsonResponse
    {
        $validated = $request->validate([
            'sender_name' => ['sometimes', 'required', 'string', 'max:255'],
            'sender_contact' => ['sometimes', 'nullable', 'string', 'max:50'],
            'receiver_name' => ['sometimes', 'required', 'string', 'max:255'],
            'receiver_contact' => ['sometimes', 'nullable', 'string', 'max:50'],
            'origin' => ['sometimes', 'required', 'string', 'max:255'],
            'destination' => ['sometimes', 'required', 'string', 'max:255'],
            'cargo_type' => ['sometimes', 'nullable', 'string', 'max:100'],
            'weight' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'shipping_fee' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'estimated_delivery' => ['sometimes', 'nullable', 'date'],
            'status' => [
                'sometimes',
                'required',
                Rule::in([
                    'Pending',
                    'Picked Up',
                    'In Transit',
                    'Arrived at Hub',
                    'Out for Delivery',
                    'Delivered',
                    'Cancelled',
                ]),
            ],
        ]);

        try {
            DB::transaction(function () use ($cargo, $validated) {
                $oldStatus = $cargo->status;

                $cargo->fill($validated);
                $cargo->save();

                if (
                    isset($validated['status']) &&
                    $oldStatus !== $cargo->status
                ) {
                    $cargo->histories()->create([
                        'status' => $cargo->status,
                        'location' => $cargo->destination,
                        'remarks' => 'Shipment status updated through API.',
                    ]);
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Shipment updated successfully.',
                'data' => $cargo->fresh()->load('histories'),
            ], 200);

        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to update shipment.',
            ], 500);
        }
    }

    /**
     * DELETE /api/cargos/{cargo}
     * Delete a shipment.
     */
    public function destroy(Cargo $cargo): JsonResponse
    {
        try {
            $cargo->delete();

            return response()->json([
                'success' => true,
                'message' => 'Shipment deleted successfully.',
            ], 200);

        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to delete shipment.',
            ], 500);
        }
    }

    /**
     * Generate a unique tracking number.
     */
    private function generateTrackingNumber(): string
    {
        do {
            $trackingNumber = 'TRK-' . now()->format('Y') . '-'
                . Str::upper(Str::random(8));
        } while (
            Cargo::where('tracking_number', $trackingNumber)->exists()
        );

        return $trackingNumber;
    }
}