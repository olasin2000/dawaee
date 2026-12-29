<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WarehouseInventoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $totalAvailable = (int) ($this->total_available_qty ?? $this->available_qty ?? 0);
        $totalReserved = (int) ($this->total_reserved_qty ?? $this->reserved_qty ?? 0);

        return [
            'warehouse_id' => $this->warehouse_id,
            'drug_id' => $this->drug_id,
            'total_available_qty' => $totalAvailable,
            'total_reserved_qty' => $totalReserved,
            'sellable_qty' => max(0, $totalAvailable - $totalReserved),
            'nearest_expiry_date' => $this->nearest_expiry_date ?? null,
            'drug' => new MasterDrugResource($this->whenLoaded('drug')),
            'batches' => InventoryBatchResource::collection($this->whenLoaded('batches')),
        ];
    }
}
