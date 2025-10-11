<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Building;
use Illuminate\Http\Request;

class BuildingController extends Controller
{
    /**
     * Display a listing of all buildings.
     */
    public function index()
    {
        $buildings = Building::with(['user', 'blocks'])->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $buildings,
        ]);
    }

    /**
     * Store a newly created building in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'address'     => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'user_id'     => 'required|exists:users,id',
        ]);

        $building = Building::create($validated);

        return response()->json([
            'success'  => true,
            'message'  => 'Building created successfully.',
            'data'     => $building->load(['user', 'blocks']),
        ], 201);
    }

    /**
     * Display the specified building.
     */
    public function show(Building $building)
    {
        $building->load(['user', 'blocks']);

        return response()->json([
            'success' => true,
            'data'    => $building,
        ]);
    }

    /**
     * Update the specified building in storage.
     */
    public function update(Request $request, Building $building)
    {
        $validated = $request->validate([
            'name'        => 'sometimes|required|string|max:255',
            'address'     => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'user_id'     => 'sometimes|exists:users,id',
        ]);

        $building->update($validated);

        return response()->json([
            'success'  => true,
            'message'  => 'Building updated successfully.',
            'data'     => $building->load(['user', 'blocks']),
        ]);
    }

    /**
     * Remove the specified building from storage.
     */
    public function destroy(Building $building)
    {
        $building->delete();

        return response()->json([
            'success' => true,
            'message' => 'Building deleted successfully.',
        ]);
    }
}
