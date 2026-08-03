<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Tenant;
use App\Models\Store;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\Sale;
use App\Services\POSService;
use Illuminate\Support\Facades\DB;
use Exception;

class POSServiceTest extends TestCase
{
    protected Tenant $tenant;
    protected POSService $posService;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Initialize central database and clean up existing test-tenant
        Tenant::where('id', 'test-tenant')->delete();
        DB::statement('DROP DATABASE IF EXISTS `tenanttest-tenant`');

        // 2. Create test tenant (fires events to create, migrate, and seed dynamically)
        $this->tenant = Tenant::create([
            'id' => 'test-tenant',
            'company_name' => 'Test Tenant POS',
            'status' => 'active'
        ]);
        $this->tenant->domains()->create(['domain' => 'test.localhost']);

        // 3. Initialize tenancy for the test execution context
        tenancy()->initialize($this->tenant);

        // 4. Instanciate the POS service
        $this->posService = app(POSService::class);
    }

    protected function tearDown(): void
    {
        // Revert to central context and clean up database
        if (tenancy()->initialized) {
            tenancy()->end();
        }
        $this->tenant->delete();
        DB::statement('DROP DATABASE IF EXISTS `tenanttest-tenant`');

        parent::tearDown();
    }

    /**
     * Test successful POS checkout.
     */
    public function test_checkout_successful()
    {
        $store = Store::first();
        $cashier = User::where('store_id', $store->id)->first();
        $product = Product::first();

        // Check initial stock
        $initialStock = Inventory::where('store_id', $store->id)
            ->where('product_id', $product->id)
            ->first()
            ->stock_quantity;

        $checkoutData = [
            'store_id' => $store->id,
            'cashier_id' => $cashier->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2]
            ],
            'discount_amount' => 10,
            'tax_rate' => 18,
            'payment_method' => 'cash',
            'idempotency_key' => 'test_key_success_' . uniqid()
        ];

        $sale = $this->posService->checkout($checkoutData);

        // Assert sale record is created and total calculations are correct
        $this->assertNotNull($sale);
        $this->assertEquals('paid', $sale->payment_status);

        // Subtotal = price * 2
        $subtotal = $product->price * 2;
        $expectedTax = round(($subtotal - 10) * 0.18, 2);
        $expectedPayable = ($subtotal - 10) + $expectedTax;

        $this->assertEquals($expectedPayable, $sale->payable_amount);

        // Assert stock is deducted correctly
        $finalStock = Inventory::where('store_id', $store->id)
            ->where('product_id', $product->id)
            ->first()
            ->stock_quantity;

        $this->assertEquals($initialStock - 2, $finalStock);
    }

    /**
     * Test checkout fails and rolls back correctly when out of stock.
     */
    public function test_checkout_out_of_stock_fails()
    {
        $store = Store::first();
        $cashier = User::where('store_id', $store->id)->first();
        $product = Product::first();

        // Get initial stock
        $initialInventory = Inventory::where('store_id', $store->id)
            ->where('product_id', $product->id)
            ->first();

        $initialStock = $initialInventory->stock_quantity;

        // Try to purchase quantity more than available stock
        $checkoutData = [
            'store_id' => $store->id,
            'cashier_id' => $cashier->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => $initialStock + 1]
            ],
            'payment_method' => 'cash',
            'idempotency_key' => 'test_key_fail_' . uniqid()
        ];

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("is out of stock or does not have sufficient quantity");

        try {
            $this->posService->checkout($checkoutData);
        } finally {
            // Assert stock remains unchanged (rolled back)
            $finalStock = Inventory::where('store_id', $store->id)
                ->where('product_id', $product->id)
                ->first()
                ->stock_quantity;

            $this->assertEquals($initialStock, $finalStock);
        }
    }

    /**
     * Test simulated payment gateway failure rolls back stock deduction and sale records.
     */
    public function test_checkout_payment_failure_rolls_back()
    {
        $store = Store::first();
        $cashier = User::where('store_id', $store->id)->first();
        $product = Product::first();

        $initialStock = Inventory::where('store_id', $store->id)
            ->where('product_id', $product->id)
            ->first()
            ->stock_quantity;

        $idempotencyKey = 'test_key_rollback_' . uniqid();

        $checkoutData = [
            'store_id' => $store->id,
            'cashier_id' => $cashier->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1]
            ],
            'payment_method' => 'upi_fail', // Simulates payment failure
            'idempotency_key' => $idempotencyKey
        ];

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Failed to process UPI payment");

        try {
            $this->posService->checkout($checkoutData);
        } finally {
            // Assert stock is NOT deducted (rolled back)
            $finalStock = Inventory::where('store_id', $store->id)
                ->where('product_id', $product->id)
                ->first()
                ->stock_quantity;
            $this->assertEquals($initialStock, $finalStock);

            // Assert no Sale record exists with the idempotency key (rolled back)
            $saleExists = Sale::where('idempotency_key', $idempotencyKey)->exists();
            $this->assertFalse($saleExists);
        }
    }

    /**
     * Test duplicate payment prevention via idempotency key.
     */
    public function test_idempotency_key_prevents_duplicate_payments()
    {
        $store = Store::first();
        $cashier = User::where('store_id', $store->id)->first();
        $product = Product::first();

        $idempotencyKey = 'test_idempotency_key_duplicate_' . uniqid();

        $checkoutData = [
            'store_id' => $store->id,
            'cashier_id' => $cashier->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1]
            ],
            'payment_method' => 'cash',
            'idempotency_key' => $idempotencyKey
        ];

        // 1st request
        $sale1 = $this->posService->checkout($checkoutData);
        $this->assertNotNull($sale1);

        // 2nd request with exact same idempotency key
        $sale2 = $this->posService->checkout($checkoutData);

        // Assert that the second call returns the same sale record and does not create a new one
        $this->assertEquals($sale1->id, $sale2->id);
    }
}
