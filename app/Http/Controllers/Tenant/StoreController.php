<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Store::class);
        $stores = Store::withCount('users')->get();
        return view('tenant.stores.index', compact('stores'));
    }

    public function create()
    {
        $this->authorize('create', Store::class);
        return view('tenant.stores.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Store::class);

        $request->validate([
            'name' => 'required|string|max:255|unique:stores,name',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        Store::create($request->only('name', 'address', 'phone'));

        return redirect()->route('tenant.stores.index')->with('success', 'Store created successfully.');
    }

    public function edit(Store $store)
    {
        $this->authorize('update', $store);
        return view('tenant.stores.edit', compact('store'));
    }

    public function update(Request $request, Store $store)
    {
        $this->authorize('update', $store);

        $request->validate([
            'name' => 'required|string|max:255|unique:stores,name,' . $store->id,
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $store->update($request->only('name', 'address', 'phone'));

        return redirect()->route('tenant.stores.index')->with('success', 'Store updated successfully.');
    }

    public function destroy(Store $store)
    {
        $this->authorize('delete', $store);
        $store->delete();
        return redirect()->route('tenant.stores.index')->with('success', 'Store deleted successfully.');
    }
}
