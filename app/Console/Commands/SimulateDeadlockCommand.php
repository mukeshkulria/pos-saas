<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Models\Store;
use App\Models\User;
use App\Models\Product;
use App\Models\Inventory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;
use Spatie\Permission\Models\Role;

class SimulateDeadlockCommand extends Command
{
    protected $signature = 'demo:deadlock';
    protected $description = 'Demonstrate Database Deadlock resolution via POS checkout concurrency for interview';

    public function handle()
    {
        $this->info("==================================================");
        $this->info("  Pessimistic Locking & Deadlock Demo (POS SaaS)  ");
        $this->info("==================================================");

        // 1. Setup Test Data
        $tenant = Tenant::first();
        if (!$tenant) {
            $this->error("No tenants found in central database. Please run migrations and seed first.");
            return 1;
        }

        $this->info("Using Tenant: {$tenant->company_name} (ID: {$tenant->id})");
        tenancy()->initialize($tenant);

        // Ensure Store and Cashier exist
        $store = Store::firstOrCreate(['name' => 'Demo Store', 'address' => 'Interview Center']);
        
        $role = Role::firstOrCreate(['name' => 'Cashier', 'guard_name' => 'web']);
        $cashier = User::firstOrCreate(
            ['email' => 'demo_cashier@test.com'],
            ['name' => 'Demo Cashier', 'password' => bcrypt('password'), 'store_id' => $store->id]
        );
        $cashier->assignRole($role);

        // Ensure Products exist
        $productA = Product::firstOrCreate(
            ['sku' => 'DEMO-A'],
            ['name' => 'Product A', 'price' => 100, 'cost' => 50, 'barcode' => 'A111']
        );
        $productB = Product::firstOrCreate(
            ['sku' => 'DEMO-B'],
            ['name' => 'Product B', 'price' => 200, 'cost' => 100, 'barcode' => 'B222']
        );

        // Ensure Inventory exists and reset to 10
        Inventory::updateOrCreate(
            ['store_id' => $store->id, 'product_id' => $productA->id],
            ['stock_quantity' => 10]
        );
        Inventory::updateOrCreate(
            ['store_id' => $store->id, 'product_id' => $productB->id],
            ['stock_quantity' => 10]
        );

        $this->line("");
        $this->info("Initial Stock State:");
        $this->table(
            ['Product', 'SKU', 'Available Stock'],
            [
                [$productA->name, $productA->sku, 10],
                [$productB->name, $productB->sku, 10],
            ]
        );
        $this->line("");

        $this->warn("Simulating 2 concurrent buyers...");
        $this->line(" - Buyer 1 tries to buy: Product A, then Product B");
        $this->line(" - Buyer 2 tries to buy: Product B, then Product A");
        $this->warn("This inverted locking order will GUARANTEE a database deadlock.");
        $this->line("");

        $this->info("Firing concurrent requests (Process Pool)...");

        $artisan = PHP_BINARY . ' artisan';
        $cmd1 = "{$artisan} pos:checkout-worker {$tenant->id} {$store->id} {$cashier->id} {$productA->id},{$productB->id}";
        $cmd2 = "{$artisan} pos:checkout-worker {$tenant->id} {$store->id} {$cashier->id} {$productB->id},{$productA->id}";

        $startTime = microtime(true);

        // Run concurrently
        $pool = Process::pool(function ($pool) use ($cmd1, $cmd2) {
            $pool->path(base_path())->command($cmd1);
            $pool->path(base_path())->command($cmd2);
        })->start(function (string $type, string $output, int|string $key) {
            // Print output as it comes
            $prefix = $key === 0 ? "<fg=cyan>[Buyer 1]</>" : "<fg=magenta>[Buyer 2]</>";
            foreach (explode("\n", trim($output)) as $line) {
                if (!empty($line)) {
                    $this->line("{$prefix} {$line}");
                }
            }
        });

        // Wait for both to finish
        $results = $pool->wait();
        $endTime = microtime(true);

        $this->line("");
        $this->info(sprintf("Execution finished in %.2f seconds.", $endTime - $startTime));

        // Check if both succeeded (one should have retried automatically and succeeded)
        $b1Success = $results[0]->successful();
        $b2Success = $results[1]->successful();

        if ($b1Success && $b2Success) {
            $this->info("✅ Both transactions succeeded!");
            $this->line("Notice how the application did NOT crash. Laravel detected the deadlock and automatically re-ran the failed transaction using our `DB::transaction(..., 3)` configuration.");
        } else {
            $this->error("❌ One or both transactions failed unexpectedly.");
        }

        // Show Final Stock
        $this->line("");
        $this->info("Final Stock State (Should be 8 for both, as each buyer bought 1 of each):");
        $invA = Inventory::where('store_id', $store->id)->where('product_id', $productA->id)->first();
        $invB = Inventory::where('store_id', $store->id)->where('product_id', $productB->id)->first();
        
        $this->table(
            ['Product', 'SKU', 'Available Stock'],
            [
                [$productA->name, $productA->sku, $invA->stock_quantity],
                [$productB->name, $productB->sku, $invB->stock_quantity],
            ]
        );
        $this->line("");
        $this->info("Interview Demo Complete! 🎉");

        return 0;
    }
}
