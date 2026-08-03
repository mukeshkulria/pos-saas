<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\InventoryTransfer;
use App\Models\InventoryAdjustment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class InventoryService
{
    /**
     * Adjust stock for a product in a store.
     */
    public function adjustStock(int $productId, int $storeId, int $quantityAdjusted, string $reason, int $createdBy): InventoryAdjustment
    {
        return DB::transaction(function () use ($productId, $storeId, $quantityAdjusted, $reason, $createdBy) {
            $inventory = Inventory::where('store_id', $storeId)
                ->where('product_id', $productId)
                ->lockForUpdate()
                ->first();

            if (!$inventory) {
                if ($quantityAdjusted < 0) {
                    throw new Exception("Cannot deduct stock for a product that does not exist in store inventory.");
                }
                $inventory = Inventory::create([
                    'store_id' => $storeId,
                    'product_id' => $productId,
                    'stock_quantity' => 0
                ]);
            }

            if (($inventory->stock_quantity + $quantityAdjusted) < 0) {
                throw new Exception("Insufficient stock to perform adjustment. Current: {$inventory->stock_quantity}, Adjusting: {$quantityAdjusted}");
            }

            $inventory->increment('stock_quantity', $quantityAdjusted);

            return InventoryAdjustment::create([
                'product_id' => $productId,
                'store_id' => $storeId,
                'quantity_adjusted' => $quantityAdjusted,
                'reason' => $reason,
                'created_by' => $createdBy
            ]);
        });
    }

    /**
     * Transfer stock between stores.
     */
    public function transferStock(int $productId, int $fromStoreId, int $toStoreId, int $quantity, int $createdBy): InventoryTransfer
    {
        if ($fromStoreId === $toStoreId) {
            throw new Exception("Source and destination stores cannot be the same.");
        }

        if ($quantity <= 0) {
            throw new Exception("Transfer quantity must be greater than zero.");
        }

        return DB::transaction(function () use ($productId, $fromStoreId, $toStoreId, $quantity, $createdBy) {
            // Lock source inventory first
            $sourceInventory = Inventory::where('store_id', $fromStoreId)
                ->where('product_id', $productId)
                ->lockForUpdate()
                ->first();

            if (!$sourceInventory || $sourceInventory->stock_quantity < $quantity) {
                throw new Exception("Insufficient stock in source store to complete transfer.");
            }

            // Lock destination inventory
            $destInventory = Inventory::where('store_id', $toStoreId)
                ->where('product_id', $productId)
                ->lockForUpdate()
                ->first();

            if (!$destInventory) {
                $destInventory = Inventory::create([
                    'store_id' => $toStoreId,
                    'product_id' => $productId,
                    'stock_quantity' => 0
                ]);
            }

            // Perform transfer
            $sourceInventory->decrement('stock_quantity', $quantity);
            $destInventory->increment('stock_quantity', $quantity);

            Log::info("Transferred {$quantity} of product {$productId} from store {$fromStoreId} to store {$toStoreId}");

            return InventoryTransfer::create([
                'product_id' => $productId,
                'from_store_id' => $fromStoreId,
                'to_store_id' => $toStoreId,
                'quantity' => $quantity,
                'status' => 'completed',
                'created_by' => $createdBy
            ]);
        });
    }
}
