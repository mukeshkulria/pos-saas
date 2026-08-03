<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Store;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display reports overview dashboard.
     */
    public function index(Request $request)
    {
        $this->authorize('viewReports', Sale::class);

        $user = Auth::user();
        $storeId = $request->get('store_id');

        if (!$user->hasRole('Head Office')) {
            $storeId = $user->store_id;
        }

        // 1. Overall Stats
        $salesQuery = Sale::where('payment_status', 'paid');
        if ($storeId) {
            $salesQuery->where('store_id', $storeId);
        }

        $totalSales = $salesQuery->count();
        $totalRevenue = $salesQuery->sum('payable_amount');
        $totalDiscount = $salesQuery->sum('discount_amount');

        // 2. Daily Sales (last 30 days)
        $dailySales = Sale::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(payable_amount) as revenue'),
                DB::raw('COUNT(id) as count')
            )
            ->where('payment_status', 'paid')
            ->when($storeId, fn($q) => $q->where('store_id', $storeId))
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get();

        // 3. Store-wise Revenue (For Head Office only)
        $storeWise = [];
        if ($user->hasRole('Head Office')) {
            $storeWise = Sale::select('stores.name', DB::raw('SUM(sales.payable_amount) as revenue'))
                ->join('stores', 'stores.id', '=', 'sales.store_id')
                ->where('sales.payment_status', 'paid')
                ->groupBy('stores.id', 'stores.name')
                ->get();
        }

        // 4. Top Selling Products
        $productQuery = SaleItem::select('products.name', 'products.sku', DB::raw('SUM(sale_items.quantity) as quantity_sold'), DB::raw('SUM(sale_items.total) as revenue'))
            ->join('products', 'products.id', '=', 'sale_items.product_id')
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->where('sales.payment_status', 'paid');
        
        if ($storeId) {
            $productQuery->where('sales.store_id', $storeId);
        }

        $topProducts = $productQuery->groupBy('products.id', 'products.name', 'products.sku')
            ->orderBy('quantity_sold', 'desc')
            ->limit(10)
            ->get();

        $stores = Store::all();

        return view('tenant.reports.index', compact(
            'totalSales',
            'totalRevenue',
            'totalDiscount',
            'dailySales',
            'storeWise',
            'topProducts',
            'stores',
            'storeId'
        ));
    }
}
