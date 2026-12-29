<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OfferResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'warehouse_id' => $this->warehouse_id,
            'drug_id' => $this->drug_id,
            'unit_price' => (float) ($this->unit_price ?? 0),
            'currency' => $this->currency?->value ?? ($this->currency ?? 'ILS'),
            'min_order_qty' => (int) ($this->min_order_qty ?? 1),
            'bonus_qty' => (int) ($this->bonus_qty ?? 0),
            'discount_percent' => (float) ($this->discount_percent ?? 0),
            'is_active' => (bool) ($this->is_active ?? true),
            'starts_at' => $this->starts_at?->toIso8601String(),
            'ends_at' => $this->ends_at?->toIso8601String(),
            'drug' => new MasterDrugResource($this->whenLoaded('drug')),
            'warehouse' => $this->whenLoaded('warehouse'),
        ];
    }
}
