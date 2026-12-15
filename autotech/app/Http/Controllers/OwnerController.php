<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use App\Http\Requests\OwnerRequest;
use App\Http\Resources\OwnerResource;

class OwnerController extends Controller
{
    public function index()
    {
        return OwnerResource::collection(
            Owner::with('vehicles')->paginate(10)
        );
    }

    public function store(OwnerRequest $request)
    {
        $owner = Owner::create($request->validated());

        return new OwnerResource($owner);
    }

    public function show(Owner $owner)
    {
        return new OwnerResource($owner->load('vehicles'));
    }

    public function update(OwnerRequest $request, Owner $owner)
    {
        $owner->update($request->validated());

        return new OwnerResource($owner);
    }

    public function destroy(Owner $owner)
    {
        $owner->delete();

        return response()->json([
            'message' => 'Proprietário excluído com sucesso.'
        ]);
    }
}