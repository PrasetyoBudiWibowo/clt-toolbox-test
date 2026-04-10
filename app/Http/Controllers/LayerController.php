<?php

namespace App\Http\Controllers;

use App\Services\LayerService;
use Illuminate\Http\Request;

class LayerController extends Controller
{
    protected $service;

    public function __construct(LayerService $service)
    {
        $this->service = $service;
    }

    public function index($layupId)
    {
        return response()->json(
            $this->service->getByLayup($layupId)
        );
    }

    public function store(Request $request, $layupId)
    {
        $request->validate([
            'layer_order' => 'required|integer',
            'thickness'   => 'required|numeric',
            'width'       => 'required|numeric',
            'angle'       => 'required|numeric',
        ]);

        return response()->json(
            $this->service->create($layupId, $request->all()),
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
