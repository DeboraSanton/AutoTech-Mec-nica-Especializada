<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use App\Http\Requests\OwnerRequest;

class OwnerController extends Controller
{
    // Mostra todos os proprietários cadastrados.
    public function index()
    {
        $owners = Owner::all();

        return response()->json($owners);
    }

    // Cadastra um novo proprietário.
    public function store(OwnerRequest $request)
    {
        $owner = Owner::create($request->validated());

        return response()->json($owner, 201);
    }

    // Mostra os dados de um proprietário específico.
    public function show(Owner $owner)
    {
        return response()->json($owner);
    }

    // Atualiza os dados de um proprietário.
    public function update(OwnerRequest $request, Owner $owner)
    {
        $owner->update($request->validated());

        return response()->json($owner);
    }

    // Exclui um proprietário.
    public function destroy(Owner $owner)
    {
        $owner->delete();

        return response()->json([
            'message' => 'Proprietário excluído com sucesso.'
        ]);
    }
}