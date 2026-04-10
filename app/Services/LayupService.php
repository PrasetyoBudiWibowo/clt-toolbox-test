<?php

namespace App\Services;

use App\Models\Layup;
use App\Models\Supplier;

class LayupService
{
    public function getBySupplier($supplierId)
    {
        $supplier = Supplier::with('layups')->findOrFail($supplierId);
        return $supplier->layups;
    }

    public function create($supplierId, array $data)
    {
        $supplier = Supplier::findOrFail($supplierId);

        return $supplier->layups()->create([
            'name' => $data['name']
        ]);
    }

    public function getById($id)
    {
        return Layup::with('layers')->findOrFail($id);
    }

    public function update($id, array $data)
    {
        $layup = Layup::findOrFail($id);

        $layup->update([
            'name' => $data['name']
        ]);

        return $layup;
    }

    public function delete($id)
    {
        $layup = Layup::findOrFail($id);
        $layup->delete();
    }
}
