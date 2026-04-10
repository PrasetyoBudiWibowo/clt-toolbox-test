<?php

namespace App\Http\Controllers;

use App\Services\LayupService;
use Illuminate\Http\Request;

class LayupController extends Controller
{
    protected $service;

    public function __construct(LayupService $service)
    {
        $this->service = $service;
    }

    public function index($supplierId)
    {
        return response()->json(
            $this->service->getBySupplier($supplierId)
        );
    }

    public function store(Request $request, $supplierId)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        return response()->json(
            $this->service->create($supplierId, $request->all()),
            201
        );
    }

    public function show($id)
    {
        return response()->json(
            $this->service->getById($id)
        );
    }

    public function update(Request $request, $id)
    {
        return response()->json(
            $this->service->update($id, $request->all())
        );
    }

    public function destroy($id)
    {
        $this->service->delete($id);

        return response()->json(['message' => 'Deleted']);
    }
}
