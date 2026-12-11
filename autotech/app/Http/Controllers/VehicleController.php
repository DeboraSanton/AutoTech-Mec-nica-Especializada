<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Owner;
use App\Http\Requests\VehicleRequest;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    // Lista os veículos com seus proprietários.
    public function index(Request $request)
    {
        $consulta = Vehicle::with('owner');

        if ($request->filled('busca')) {
            $busca = $request->busca;

            $consulta->where(function ($query) use ($busca) {
                $query->where('plate', 'like', "%{$busca}%")
                    ->orWhere('brand', 'like', "%{$busca}%")
                    ->orWhere('model', 'like', "%{$busca}%")
                    ->orWhereHas('owner', function ($ownerQuery) use ($busca) {
                        $ownerQuery->where('name', 'like', "%{$busca}%");
                    });
            });
        }

        $vehicles = $consulta->orderBy('plate')
            ->paginate(10)
            ->withQueryString();

        return view('vehicles.index', compact('vehicles'));
    }

    // Exibe o formulário de cadastro.
    public function create()
    {
        $owners = Owner::orderBy('name')->get();

        return view('vehicles.create', compact('owners'));
    }

    // Salva um novo veículo.
    public function store(VehicleRequest $request)
    {
        $dados = $request->validated();
        $dados['plate'] = strtoupper($dados['plate']);

        Vehicle::create($dados);

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Veículo cadastrado com sucesso!');
    }

    // Exibe os dados de um veículo.
    public function show(Vehicle $vehicle)
    {
        return redirect()->route('vehicles.edit', $vehicle);
    }

    // Exibe o formulário de edição.
    public function edit(Vehicle $vehicle)
    {
        $owners = Owner::orderBy('name')->get();

        return view('vehicles.edit', compact('vehicle', 'owners'));
    }

    // Atualiza um veículo.
    public function update(VehicleRequest $request, Vehicle $vehicle)
    {
        $dados = $request->validated();
        $dados['plate'] = strtoupper($dados['plate']);

        $vehicle->update($dados);

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Veículo atualizado com sucesso!');
    }

    // Exclui um veículo.
    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Veículo excluído com sucesso!');
    }
}
