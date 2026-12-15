<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Http\Requests\VehicleRequest;

class VehicleController extends Controller
{
    // Lista os veículos com seus proprietários.
    public function index()
    {
        return response()->json(
            Vehicle::with('owner')->paginate(10)
        );
    }

    // Cadastra um veículo.
    public function store(VehicleRequest $request)
    {
        $vehicle = Vehicle::create($request->validated());

        return response()->json($vehicle->load('owner'), 201);
    }

    // Exibe um veículo.
    public function show(Vehicle $vehicle)
    {
        return response()->json($vehicle->load('owner'));
    }

    // Atualiza um veículo.
    public function update(VehicleRequest $request, Vehicle $vehicle)
    {
        $vehicle->update($request->validated());

        return response()->json($vehicle->load('owner'));
    }

    // Exclui um veículo.
    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return response()->json([
            'message' => 'Veículo excluído com sucesso.'
        ]);
    }
}