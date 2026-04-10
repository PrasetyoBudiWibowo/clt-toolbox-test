<?php

namespace App\Services;

use App\Models\Supplier;

class SupplierService
{
    public function getAll()
    {
        return Supplier::all();
    }

    public function create(array $data)
    {
        return Supplier::create([
            'name' => $data['name']
        ]);
    }

    public function getById($id)
    {
        return Supplier::with('layups.layers')->findOrFail($id);
    }

    public function update($id, array $data)
    {
        $supplier = Supplier::findOrFail($id);

        $supplier->update([
            'name' => $data['name']
        ]);

        return $supplier;
    }

    public function delete($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();
    }

    public function export($id)
    {
        return Supplier::with('layups.layers')->findOrFail($id);
    }

    public function import($id, array $data)
    {
        $supplier = Supplier::findOrFail($id);

        foreach ($data['layups'] as $layupData) {

            $layup = $supplier->layups()
                ->where('name', $layupData['name'])
                ->first();

            if (!$layup) {
                $layup = $supplier->layups()->create([
                    'name' => $layupData['name']
                ]);
            }

            foreach ($layupData['layers'] as $layerData) {

                $existingLayers = $layup->layers()
                    ->where('layer_order', $layerData['layer_order'])
                    ->get();

                if ($existingLayers->count() > 0) {

                    $layer = $existingLayers->first();

                    $layer->update([
                        'thickness' => $layerData['thickness'],
                        'width' => $layerData['width'],
                        'angle' => $layerData['angle'],
                    ]);

                    if ($existingLayers->count() > 1) {
                        $existingLayers->slice(1)->each->delete();
                    }
                } else {
                    $layup->layers()->create($layerData);
                }
            }
        }

        return true;
    }
}
