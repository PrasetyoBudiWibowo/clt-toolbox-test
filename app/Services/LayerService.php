<?php

namespace App\Services;

use App\Models\Layer;
use App\Models\Layup;

class LayerService
{
    public function getByLayup($layupId)
    {
        $layup = Layup::with('layers')->findOrFail($layupId);
        return $layup->layers;
    }

    public function create($layupId, array $data)
    {
        $layup = Layup::findOrFail($layupId);

        return $layup->layers()->create([
            'layer_order' => $data['layer_order'],
            'thickness'   => $data['thickness'],
            'width'       => $data['width'],
            'angle'       => $data['angle'],
        ]);
    }

    public function getById($id)
    {
        return Layer::findOrFail($id);
    }

    public function update($id, array $data)
    {
        $layer = Layer::findOrFail($id);

        $layer->update([
            'layer_order' => $data['layer_order'] ?? $layer->layer_order,
            'thickness'   => $data['thickness'] ?? $layer->thickness,
            'width'       => $data['width'] ?? $layer->width,
            'angle'       => $data['angle'] ?? $layer->angle,
        ]);

        return $layer;
    }

    public function delete($id)
    {
        $layer = Layer::findOrFail($id);
        $layer->delete();
    }
}
