<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Http\Requests\VehicleRequest;
use App\Http\Resources\VehicleResource;

class VehicleController extends Controller
{
    // Lista os veículos com seus proprietários.
    public function index()
    {
        return VehicleResource::collection(
            Vehicle::with('owner')->paginate(10)
        );
    }

    // Cadastra um veículo.
    public function store(VehicleRequest $request)
    {
        $vehicle = Vehicle::create($request->validated());

        return (new VehicleResource($vehicle->load('owner')))
            ->response()
            ->setStatusCode(201);
    }

    // Exibe um veículo.
    public function show(Vehicle $vehicle)
    {
        return new VehicleResource($vehicle->load('owner'));
    }

    // Atualiza um veículo.
    public function update(VehicleRequest $request, Vehicle $vehicle)
    {
        $vehicle->update($request->validated());

        return new VehicleResource($vehicle->load('owner'));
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
