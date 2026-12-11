<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use App\Http\Requests\OwnerRequest;

class OwnerController extends Controller
{
    public function index()
    {
        return response()->json(Owner::with('vehicles')->paginate(10));
    }

    public function store(OwnerRequest $request)
    {
        $owner = Owner::create($request->validated());

        return response()->json($owner, 201);
    }

    public function show(Owner $owner)
    {
        return response()->json($owner->load('vehicles'));
    }

    public function update(OwnerRequest $request, Owner $owner)
    {
        $owner->update($request->validated());

        return response()->json($owner);
    }

    public function destroy(Owner $owner)
    {
        $owner->delete();

        return response()->json([
            'message' => 'Proprietário excluído com sucesso.'
        ]);
    }
}
