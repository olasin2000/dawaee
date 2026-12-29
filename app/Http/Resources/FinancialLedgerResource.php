<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FinancialLedgerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'warehouse_id' => $this->warehouse_id,
            'pharmacy_id' => $this->pharmacy_id,
            'order_id' => $this->order_id,
            'entry_type' => $this->entry_type?->value ?? $this->entry_type,
            'currency' => $this->currency?->value ?? ($this->currency ?? 'ILS'),
            'amount' => (float) ($this->amount ?? 0),
            'balance_after' => (float) ($this->balance_after ?? 0),
            'reference' => $this->reference,
            'notes' => $this->notes,
            'recorded_at' => $this->created_at?->toIso8601String(),
        ];
    }
}