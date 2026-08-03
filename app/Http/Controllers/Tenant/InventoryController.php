<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\InventoryAdjustment;
use App\Models\InventoryTransfer;
use App\Models\Product;
use App\Models\Store;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Exception;

class InventoryController extends Controller
{
    protected InventoryService $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    /**
     * Display inventory levels.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Inventory::class);
        $user = Auth::user();

        $stores = Store::all();
        $selectedStoreId = $request->get('store_id');

        if ($user->hasRole('Head Office')) {
            // Can select any store, default to first store
            $selectedStoreId = $selectedStoreId ?? $stores->first()?->id;
        } else {
            // Managers and cashiers restricted to their own store
            $selectedStoreId = $user->store_id;
        }

        $inventories = [];
        if ($selectedStoreId) {
            $inventories = Inventory::with('product.category')
                ->where('store_id', $selectedStoreId)
                ->get();
        }

        return view('tenant.inventory.index', compact('inventories', 'stores', 'selectedStoreId'));
    }

    /**
     * Show the form to adjust stock.
     */
    public function showAdjustForm()
    {
        $user = Auth::user();
        $products = Product::all();
        
        if ($user->hasRole('Head Office')) {
            $stores = Store::all();
        } else {
            $stores = Store::where('id', $user->store_id)->get();
        }

        return view('tenant.inventory.adjust', compact('products', 'stores'));
    }

    /**
     * Process stock adjustment.
     */
    public function adjust(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'store_id' => 'required|exists:stores,id',
            'quantity' => 'required|integer',
            'reason' => 'required|string|max:255',
        ]);

        $this->authorize('adjust', [Inventory::class, (int) $request->store_id]);

        try {
            $this->inventoryService->adjustStock(
                $request->product_id,
                $request->store_id,
                $request->quantity,
                $request->reason,
                Auth::id()
            );

            return redirect()->route('tenant.inventory.index', ['store_id' => $request->store_id])
                ->with('success', 'Stock adjusted successfully.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form to transfer stock.
     */
    public function showTransferForm()
    {
        $user = Auth::user();
        $products = Product::all();

        if ($user->hasRole('Head Office')) {
            $fromStores = Store::all();
        } else {
            $fromStores = Store::where('id', $user->store_id)->get();
        }

        $toStores = Store::all();

        return view('tenant.inventory.transfer', compact('products', 'fromStores', 'toStores'));
    }

    /**
     * Process stock transfer.
     */
    public function transfer(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'from_store_id' => 'required|exists:stores,id',
            'to_store_id' => 'required|exists:stores,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $this->authorize('transfer', [Inventory::class, (int) $request->from_store_id]);

        try {
            $this->inventoryService->transferStock(
                $request->product_id,
                $request->from_store_id,
                $request->to_store_id,
                $request->quantity,
                Auth::id()
            );

            return redirect()->route('tenant.inventory.index', ['store_id' => $request->from_store_id])
                ->with('success', 'Stock transferred successfully.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Display adjustments log.
     */
    public function adjustmentsLog()
    {
        $user = Auth::user();
        if ($user->hasRole('Head Office')) {
            $logs = InventoryAdjustment::with(['product', 'store', 'creator'])->latest()->paginate(15);
        } else {
            $logs = InventoryAdjustment::with(['product', 'store', 'creator'])
                ->where('store_id', $user->store_id)
                ->latest()
                ->paginate(15);
        }

        return view('tenant.inventory.adjustments_log', compact('logs'));
    }

    /**
     * Display transfers log.
     */
    public function transfersLog()
    {
        $user = Auth::user();
        if ($user->hasRole('Head Office')) {
            $logs = InventoryTransfer::with(['product', 'fromStore', 'toStore', 'creator'])->latest()->paginate(15);
        } else {
            $logs = InventoryTransfer::with(['product', 'fromStore', 'toStore', 'creator'])
                ->where('from_store_id', $user->store_id)
                ->orWhere('to_store_id', $user->store_id)
                ->latest()
                ->paginate(15);
        }

        return view('tenant.inventory.transfers_log', compact('logs'));
    }
}
