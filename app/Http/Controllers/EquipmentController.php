<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipment;
use Illuminate\Http\JsonResponse;

class EquipmentController extends Controller
{
    public function createEquipment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'      => 'required|string',
            'usage'     => 'required|string',
            'model_no'  => 'required|string|max:100',
            'value'     => 'required|numeric|min:0',
            'status'    => 'required|string|in:ACTIVE,UNDER_MAINTENANCE,FAULTY,DECOMMISSIONED',
            'gym_id'    => 'required|integer|exists:gyms,id',
        ]);

        try {
            $equipment = Equipment::create($validated);
            return response()->json($equipment, 201);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to save equipment',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

public function readAllEquipment(): JsonResponse
{
    try {
        $equipments = Equipment::join('gyms', 'equipment.gym_id', '=', 'gyms.id')
            ->select('equipment.*', 'gyms.name as gym_name')
            ->get();

        return response()->json($equipments);
    } catch (\Exception $e) {
        return response()->json([
            'error'   => 'Failed to fetch equipments',
            'message' => $e->getMessage(),
        ], 500);
    }
}

    public function readEquipment($id): JsonResponse
    {
        try {
            $equipment = Equipment::findOrFail($id);
            return response()->json($equipment);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to fetch the equipment with ID: ' . $id,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    public function updateEquipment(Request $request, $id): JsonResponse
    {
        $validated = $request->validate([
            'name'      => 'required|string',
            'usage'     => 'required|string',
            'model_no'  => 'required|string|max:100',
            'value'     => 'required|numeric|min:0',
            'status'    => 'required|string|in:ACTIVE,UNDER_MAINTENANCE,FAULTY,DECOMMISSIONED',
            'gym_id'    => 'required|integer|exists:gyms,id',
        ]);

        try {
            $equipment = Equipment::findOrFail($id);
            $equipment->update($validated);
            return response()->json($equipment);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to update the equipment with ID: ' . $id,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function deleteEquipment($id): JsonResponse
    {
        try {
            $equipment = Equipment::findOrFail($id);
            $equipment->delete();
            return response()->json(null, 204);
        } catch (\Exception $e) {
            return response()->json([
                'error'   => 'Failed to delete the equipment',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}