<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Inventory;
use Illuminate\Support\Facades\Auth;

class TenantDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $storesCount = Store::count();
        $productsCount = Product::count();
        
        if ($user->hasRole('Head Office')) {
            $salesCount = Sale::where('payment_status', 'paid')->count();
            $revenue = Sale::where('payment_status', 'paid')->sum('payable_amount');
            $lowStock = Inventory::with(['product', 'store'])
                ->where('stock_quantity', '<', 15)
                ->limit(5)
                ->get();
        } else {
            $salesCount = Sale::where('payment_status', 'paid')
                ->where('store_id', $user->store_id)
                ->count();
            $revenue = Sale::where('payment_status', 'paid')
                ->where('store_id', $user->store_id)
                ->sum('payable_amount');
            $lowStock = Inventory::with(['product', 'store'])
                ->where('store_id', $user->store_id)
                ->where('stock_quantity', '<', 15)
                ->limit(5)
                ->get();
        }

        return view('tenant.dashboard', compact('storesCount', 'productsCount', 'salesCount', 'revenue', 'lowStock'));
    }
}
