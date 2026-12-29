<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'phone_number' => $this->phone_number,
            'email' => $this->email,
            'role' => $this->role?->value ?? $this->role,
            'account_status' => $this->account_status?->value ?? $this->account_status,
            'warehouse' => $this->whenLoaded('warehouse'),
            'pharmacy' => $this->whenLoaded('pharmacy'),
            'sales_rep' => $this->whenLoaded('salesRep'),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
