<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryBatchResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $availableQty = (int) ($this->available_qty ?? 0);
        $reservedQty = (int) ($this->reserved_qty ?? 0);

        return [
            'id' => $this->id,
            'warehouse_id' => $this->warehouse_id,
            'drug_id' => $this->drug_id,
            'batch_number' => $this->batch_number,
            'expiry_date' => $this->expiry_date?->toDateString() ?? (string) $this->expiry_date,
            'available_qty' => $availableQty,
            'reserved_qty' => $reservedQty,
            'sellable_qty' => max(0, $availableQty - $reservedQty),
            'status' => $this->status?->value ?? $this->status,
            'drug' => new MasterDrugResource($this->whenLoaded('drug')),
        ];
    }
}
