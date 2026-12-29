<?php

namespace App\Services\Inventory;

use App\Models\InventoryBatch;
use Illuminate\Support\Collection;
use RuntimeException;

class FefoAllocationService
{
    public function previewAllocation(string $warehouseId, string $drugId, int $requiredQty, bool $lockRows = false): array
    {
        if ($requiredQty <= 0) {
            throw new RuntimeException('الكمية المطلوبة يجب أن تكون أكبر من صفر.');
        }

        $query = InventoryBatch::query()
            ->where('warehouse_id', $warehouseId)
            ->where('master_drug_id', $drugId)
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->whereRaw('(COALESCE(available_qty, 0) - COALESCE(reserved_qty, 0)) > 0')
            ->orderBy('expiry_date', 'asc')
            ->orderBy('created_at', 'asc');

        if ($lockRows) {
            $query->lockForUpdate();
        }

        /** @var Collection<int, InventoryBatch> $batches */
        $batches = $query->get();

        $remaining = $requiredQty;
        $allocations = [];

        foreach ($batches as $batch) {
            if ($remaining <= 0) {
                break;
            }

            $available = (int) ($batch->available_qty ?? 0);
            $reserved = (int) ($batch->reserved_qty ?? 0);
            $sellable = max(0, $available - $reserved);

            if ($sellable <= 0) {
                continue;
            }

            $take = min($sellable, $remaining);
            $remaining -= $take;

            $allocations[] = [
                'batch_id' => (string) $batch->id,
                'batch_number' => (string) $batch->batch_number,
                'expiry_date' => $batch->expiry_date?->toDateString() ?? (string) $batch->expiry_date,
                'allocated_qty' => $take,
            ];
        }

        if ($remaining > 0) {
            throw new RuntimeException('الرصيد المتاح بنظام FEFO غير كافٍ لتغطية الكمية المطلوبة.');
        }

        return [
            'allocations' => $allocations,
            'total_allocated' => $requiredQty,
        ];
    }
}
