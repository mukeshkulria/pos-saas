<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Models\User;
use App\Models\Store;
use App\Services\POSService;
use Illuminate\Console\Command;

class CheckoutWorkerCommand extends Command
{
    protected $signature = 'pos:checkout-worker {tenant_id} {store_id} {cashier_id} {items}';
    protected $description = 'Worker command to run a POS checkout (used for concurrency testing)';

    public function handle(POSService $posService)
    {
        $tenantId = $this->argument('tenant_id');
        $storeId = $this->argument('store_id');
        $cashierId = $this->argument('cashier_id');
        $itemsArg = $this->argument('items'); // e.g., "1,2"

        // Initialize Tenancy
        $tenant = Tenant::find($tenantId);
        if (!$tenant) {
            $this->error("Tenant not found.");
            return 1;
        }
        tenancy()->initialize($tenant);

        // Parse items
        $productIds = explode(',', $itemsArg);
        $items = [];
        foreach ($productIds as $pid) {
            $items[] = [
                'product_id' => $pid,
                'quantity' => 1
            ];
        }

        $this->info("Worker started for items: {$itemsArg}");

        try {
            $sale = $posService->checkout([
                'store_id' => $storeId,
                'cashier_id' => $cashierId,
                'items' => $items,
                'payment_method' => 'cash',
                'demo_sleep' => true, // Triggers the delay in POSService to force deadlock
            ]);
            $this->info("SUCCESS: Checkout completed. Sale ID: {$sale->id}");
        } catch (\Exception $e) {
            $this->error("FAILED: " . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
