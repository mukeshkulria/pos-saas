<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Inventory;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class POSService
{
    /**
     * Process a POS Checkout.
     * Includes: DB transaction, deadlock retry, pessimistic locking for stock deduction,
     * duplicate payment prevention via idempotency key, and simulated payment rollback.
     *
     * @param array $data
     * @return Sale
     * @throws Exception
     */
    public function checkout(array $data): Sale
    {
        $idempotencyKey = $data['idempotency_key'] ?? null;
        $storeId = $data['store_id'];
        $cashierId = $data['cashier_id'];
        $customerId = $data['customer_id'] ?? null;
        $items = $data['items'] ?? []; // Array of ['product_id' => X, 'quantity' => Y]
        $discountAmount = $data['discount_amount'] ?? 0;
        $taxRate = $data['tax_rate'] ?? 0; // percentage, e.g., 18 for 18%
        $paymentMethod = $data['payment_method'] ?? 'cash';
        $razorpayPaymentId = $data['razorpay_payment_id'] ?? null;

        // 1. Duplicate Payment Prevention via Idempotency Key
        if ($idempotencyKey) {
            $existingSale = Sale::where('idempotency_key', $idempotencyKey)->first();
            if ($existingSale) {
                Log::warning("Duplicate POS checkout detected for idempotency key: {$idempotencyKey}. Returning existing sale.");
                return $existingSale;
            }
        }

        // 2. Wrap operations in a database transaction with deadlock retry (3 attempts)
        return DB::transaction(function () use ($storeId, $cashierId, $customerId, $items, $discountAmount, $taxRate, $paymentMethod, $idempotencyKey) {
            Log::info("Starting POS checkout transaction for Store ID: {$storeId}, Cashier ID: {$cashierId}");

            $totalAmount = 0;
            $saleItemsData = [];

            // Calculate prices and check stock first
            foreach ($items as $item) {
                $productId = $item['product_id'];
                $quantity = $item['quantity'];

                if ($quantity <= 0) {
                    throw new Exception("Invalid quantity for product ID: {$productId}");
                }

                $product = Product::findOrFail($productId);
                
                // Pessimistic Locking: Acquire lock on inventory record
                $inventory = Inventory::where('store_id', $storeId)
                    ->where('product_id', $productId)
                    ->lockForUpdate()
                    ->first();

                // INTERVIEW DEMO: Force a delay to guarantee a deadlock when testing concurrency
                if (isset($data['demo_sleep']) && $data['demo_sleep']) {
                    Log::channel('stderr')->info("Lock acquired for product {$productId}. Sleeping to simulate race...");
                    usleep(500000); // 0.5 seconds
                }

                if (!$inventory || $inventory->stock_quantity < $quantity) {
                    Log::error("Stock shortage. Product: {$product->name}, Required: {$quantity}, Available: " . ($inventory ? $inventory->stock_quantity : 0));
                    throw new Exception("Product '{$product->name}' is out of stock or does not have sufficient quantity.");
                }

                $itemTotal = $product->price * $quantity;
                $totalAmount += $itemTotal;

                $saleItemsData[] = [
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'price' => $product->price,
                    'total' => $itemTotal,
                    'inventory' => $inventory // Hold reference to inventory model for update
                ];
            }

            // Calculations
            $taxAmount = round(($totalAmount - $discountAmount) * ($taxRate / 100), 2);
            $payableAmount = max(0, ($totalAmount - $discountAmount) + $taxAmount);

            // Deduct Stock
            foreach ($saleItemsData as $itemData) {
                /** @var Inventory $inventory */
                $inventory = $itemData['inventory'];
                $qty = $itemData['quantity'];
                
                $inventory->decrement('stock_quantity', $qty);
                Log::info("Deducted {$qty} unit(s) of product ID {$inventory->product_id} in Store ID {$storeId}. New stock: {$inventory->stock_quantity}");
            }

            // Create Sale Record
            $sale = Sale::create([
                'store_id' => $storeId,
                'cashier_id' => $cashierId,
                'customer_id' => $customerId,
                'total_amount' => $totalAmount,
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxAmount,
                'payable_amount' => $payableAmount,
                'payment_status' => 'pending',
                'return_status' => 'none',
                'idempotency_key' => $idempotencyKey
            ]);

            // Create Sale Items
            foreach ($saleItemsData as $itemData) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $itemData['product_id'],
                    'quantity' => $itemData['quantity'],
                    'price' => $itemData['price'],
                    'total' => $itemData['total'],
                ]);
            }

            // 3. Simulated Payment Rollback
            // If payment method is 'upi_fail', simulate a connection or gateway failure
            if ($paymentMethod === 'upi_fail') {
                Log::error("Simulated payment gateway failure for payment method 'upi_fail'. Triggering transaction rollback.");
                throw new Exception("Payment gateway error: Failed to process UPI payment. The checkout transaction was rolled back.");
            }

            // Create Payment Record
            Payment::create([
                'sale_id' => $sale->id,
                'amount' => $payableAmount,
                'payment_method' => $paymentMethod,
                'transaction_id' => $razorpayPaymentId ?? ('TXN_' . strtoupper(uniqid())),
                'status' => 'successful'
            ]);

            // Update Sale status to paid
            $sale->update(['payment_status' => 'paid']);
            Log::info("POS Checkout successful. Sale ID: {$sale->id}, Payable: {$payableAmount}");

            return $sale;
        }, 3); // 3 attempts for deadlock retries
    }
}
