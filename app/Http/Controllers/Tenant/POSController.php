<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;
use App\Services\POSService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Exception;

class POSController extends Controller
{
    protected POSService $posService;

    public function __construct(POSService $posService)
    {
        $this->posService = $posService;
    }

    /**
     * Show the POS billing screen.
     */
    public function index()
    {
        $this->authorize('create', Sale::class);

        $user = Auth::user();
        $store = $user->store;

        // Fetch products and inventory for the current store
        $products = Product::with(['inventories' => function ($q) use ($store) {
            $q->where('store_id', $store->id);
        }])->get()->map(function ($product) {
            $inventory = $product->inventories->first();
            $product->stock = $inventory ? $inventory->stock_quantity : 0;
            return $product;
        });

        $customers = Customer::all();

        return view('tenant.pos.index', compact('products', 'customers', 'store'));
    }

    /**
     * Handle the POS checkout request.
     */
    public function checkout(Request $request)
    {
        $this->authorize('create', Sale::class);

        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'discount_amount' => 'nullable|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'payment_method' => 'required|string|in:cash,card,upi,upi_fail',
            'customer_id' => 'nullable|exists:customers,id',
            'idempotency_key' => 'required|string',
        ]);

        $user = Auth::user();

        $data = [
            'store_id' => $user->store_id,
            'cashier_id' => $user->id,
            'customer_id' => $request->customer_id,
            'items' => $request->items,
            'discount_amount' => $request->discount_amount ?? 0,
            'tax_rate' => $request->tax_rate ?? 18, // default 18% tax
            'payment_method' => $request->payment_method,
            'idempotency_key' => $request->idempotency_key,
        ];

        try {
            $sale = $this->posService->checkout($data);
            return redirect()->route('tenant.pos.receipt', $sale->id)
                ->with('success', 'Transaction completed successfully.');
        } catch (Exception $e) {
            Log::error("POS Checkout failed: " . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Show the receipt of a sale.
     */
    public function receipt($id)
    {
        $sale = Sale::with(['items.product', 'customer', 'store', 'cashier', 'payments'])->findOrFail($id);
        $this->authorize('view', $sale);

        return view('tenant.pos.receipt', compact('sale'));
    }

    /**
     * Show sales history.
     */
    public function history()
    {
        $this->authorize('viewAny', Sale::class);
        $user = Auth::user();

        if ($user->hasRole('Head Office')) {
            $sales = Sale::with(['store', 'customer', 'cashier'])->latest()->paginate(10);
        } else {
            $sales = Sale::with(['store', 'customer', 'cashier'])
                ->where('store_id', $user->store_id)
                ->latest()
                ->paginate(10);
        }

        return view('tenant.pos.history', compact('sales'));
    }
}
