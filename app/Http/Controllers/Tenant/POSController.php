<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;
use App\Services\POSService;
use App\Events\SaleCompleted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Exception;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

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
        $tenant = tenant();

        return view('tenant.pos.index', compact('products', 'customers', 'store', 'tenant'));
    }

    /**
     * Create a Razorpay Order for POS Checkout via AJAX
     */
    public function createRazorpayOrder(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1'
        ]);

        $tenant = tenant();

        if (empty($tenant->razorpay_key_id) || empty($tenant->razorpay_key_secret)) {
            return response()->json(['error' => 'Razorpay credentials not configured in settings.'], 400);
        }

        try {
            $api = new Api($tenant->razorpay_key_id, $tenant->razorpay_key_secret);
            $orderData = [
                'receipt'         => 'rcptid_' . time(),
                'amount'          => intval(round($request->amount * 100)), // in paise
                'currency'        => 'INR',
                'payment_capture' => 1 // auto capture
            ];

            $razorpayOrder = $api->order->create($orderData);

            return response()->json([
                'order_id' => $razorpayOrder['id'],
                'amount' => $orderData['amount'],
                'key' => $tenant->razorpay_key_id
            ]);
        } catch (Exception $e) {
            Log::error("Failed to create Razorpay order: " . $e->getMessage());
            return response()->json(['error' => 'Failed to initialize payment gateway.'], 500);
        }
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
            'payment_method' => 'required|string|in:cash,card,upi,upi_fail,razorpay',
            'customer_id' => 'nullable|exists:customers,id',
            'idempotency_key' => 'required|string',
            'razorpay_payment_id' => 'required_if:payment_method,razorpay|string',
            'razorpay_order_id' => 'required_if:payment_method,razorpay|string',
            'razorpay_signature' => 'required_if:payment_method,razorpay|string',
        ]);

        $tenant = tenant();

        // Verify Razorpay Signature if payment method is razorpay
        if ($request->payment_method === 'razorpay') {
            try {
                $api = new Api($tenant->razorpay_key_id, $tenant->razorpay_key_secret);
                $attributes = array(
                    'razorpay_order_id' => $request->razorpay_order_id,
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_signature' => $request->razorpay_signature
                );
                $api->utility->verifyPaymentSignature($attributes);
            } catch (SignatureVerificationError $e) {
                Log::error("Razorpay Signature Verification Failed: " . $e->getMessage());
                return redirect()->back()->withInput()->with('error', 'Payment verification failed. Invalid signature.');
            } catch (Exception $e) {
                Log::error("Razorpay Exception: " . $e->getMessage());
                return redirect()->back()->withInput()->with('error', 'Payment processing error.');
            }
        }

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
            'razorpay_payment_id' => $request->razorpay_payment_id,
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
