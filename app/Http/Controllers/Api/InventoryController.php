<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\InventoryRequest;
use App\Http\Resources\InventoryResource;
use App\Models\Inventory;

class InventoryController extends Controller
{
    public function index()
    {
        return InventoryResource::collection(Inventory::all());
    }

    public function show(Inventory $inventory)
    {
        return new InventoryResource($inventory);
    }

    public function store(InventoryRequest $request)
    {
        $inventory = Inventory::create($request->validated());

        return (new InventoryResource($inventory))
            ->response()
            ->setStatusCode(201);
    }

    public function update(InventoryRequest $request, Inventory $inventory)
    {
        $inventory->update($request->validated());

        return new InventoryResource($inventory);
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();

        return response()->noContent();
    }
}