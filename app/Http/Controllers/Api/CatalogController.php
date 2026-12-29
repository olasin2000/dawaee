<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InventoryBatchResource;
use App\Http\Resources\MasterDrugResource;
use App\Models\InventoryBatch;
use App\Models\MasterDrug;
use App\Services\Inventory\FefoAllocationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class CatalogController extends Controller
{
    public function __construct(
        private readonly FefoAllocationService $fefoService
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $search = trim((string) $request->query('q', ''));
        $warehouseId = $request->query('warehouse_id');
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);

        $query = MasterDrug::query()
            ->when(
                $search !== '',
                function ($q) use ($search) {
                    $q->where(function ($sub) use ($search) {
                        $sub->where('trade_name', 'like', "%{$search}%")
                            ->orWhere('scientific_name', 'like', "%{$search}%")
                            ->orWhere('sku', 'like', "%{$search}%")
                            ->orWhere('barcode', 'like', "%{$search}%");
                    });
                }
            )
            ->when(
                filled($warehouseId),
                function ($q) use ($warehouseId) {
                    $q->whereHas('batches', function ($b) use ($warehouseId) {
                        $b->where('warehouse_id', $warehouseId)
                            ->whereDate('expiry_date', '>=', now()->toDateString());
                    });
                }
            )
            ->orderBy('trade_name');

        return MasterDrugResource::collection($query->paginate($perPage));
    }

    public function show(Request $request, string $drugId): JsonResponse
    {
        $warehouseId = $request->query('warehouse_id');

        $drug = MasterDrug::query()->findOrFail($drugId);

        $batchesQuery = InventoryBatch::query()
            ->where('master_drug_id', $drug->id)
            ->when(filled($warehouseId), fn ($q) => $q->where('warehouse_id', $warehouseId))
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->orderBy('expiry_date', 'asc')
            ->orderBy('created_at', 'asc');

        $batches = $batchesQuery->get();
        $sellableTotal = $batches->sum(function (InventoryBatch $batch) {
            return max(0, (int) ($batch->available_qty ?? 0) - (int) ($batch->reserved_qty ?? 0));
        });

        return response()->json([
            'drug' => new MasterDrugResource($drug),
            'sellable_total_qty' => $sellableTotal,
            'fefo_batches' => InventoryBatchResource::collection($batches),
        ]);
    }

    public function fefoPreview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'warehouse_id' => ['required', 'string'],
            'drug_id' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $result = $this->fefoService->previewAllocation(
                warehouseId: $validated['warehouse_id'],
                drugId: $validated['drug_id'],
                requiredQty: (int) $validated['quantity'],
                lockRows: false
            );

            return response()->json([
                'warehouse_id' => $validated['warehouse_id'],
                'drug_id' => $validated['drug_id'],
                'requested_qty' => (int) $validated['quantity'],
                'allocation' => $result,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }
    }
}