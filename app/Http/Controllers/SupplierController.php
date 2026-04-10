<?php

namespace App\Http\Controllers;

use App\Services\SupplierService;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    protected $service;

    public function __construct(SupplierService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return response()->json($this->service->getAll());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        return response()->json(
            $this->service->create($request->all()),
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

    public function export($id)
    {
        return response()->json(
            $this->service->export($id)
        );
    }

    public function import(Request $request, $id)
    {
        $this->service->import($id, $request->all());

        return response()->json(['message' => 'Import success']);
    }
}
