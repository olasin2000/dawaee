<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\OrderItemResource;


class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'warehouse_id' => $this->warehouse_id,
            'pharmacy_id' => $this->pharmacy_id,
            'sales_rep_id' => $this->sales_rep_id,
            'status' => $this->status?->value ?? $this->status,
            'payment_type' => $this->payment_type?->value ?? $this->payment_type,
            'currency' => $this->currency?->value ?? ($this->currency ?? 'ILS'),
            'subtotal' => (float) ($this->subtotal ?? 0),
            'discount_total' => (float) ($this->discount_total ?? 0),
            'grand_total' => (float) ($this->grand_total ?? 0),
            'notes' => $this->notes,
            'warehouse' => $this->whenLoaded('warehouse'),
            'pharmacy' => $this->whenLoaded('pharmacy'),
            'sales_rep' => $this->whenLoaded('salesRep'),
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}