<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'drug_id' => $this->drug_id,
            'inventory_batch_id' => $this->inventory_batch_id,
            'quantity' => (int) ($this->quantity ?? 0),
            'bonus_qty' => (int) ($this->bonus_qty ?? 0),
            'unit_price' => (float) ($this->unit_price ?? 0),
            'line_total' => (float) ($this->line_total ?? 0),
            'drug' => new MasterDrugResource($this->whenLoaded('drug')),
            'batch' => new InventoryBatchResource($this->whenLoaded('batch')),
        ];
    }
}