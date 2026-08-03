<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class TenantManagementController extends Controller
{
    /**
     * Display a listing of tenants.
     */
    public function index()
    {
        // Central Super Admin View
        $tenants = Tenant::with('domains')->get();
        return view('central.tenants.index', compact('tenants'));
    }

    /**
     * Show the form for creating a new tenant.
     */
    public function create()
    {
        return view('central.tenants.create');
    }

    /**
     * Store a newly created tenant in database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id' => 'required|string|alpha_num|max:50|unique:tenants,id',
            'company_name' => 'required|string|max:255',
            'domain' => 'required|string|max:255',
        ]);

        try {
            // Create tenant model
            // This will fire TenantCreated event which automatically creates, migrates, and seeds the tenant DB!
            $tenant = Tenant::create([
                'id' => strtolower($request->id),
                'company_name' => $request->company_name,
                'status' => 'active'
            ]);

            // Associate domain
            $tenant->domains()->create([
                'domain' => strtolower($request->domain)
            ]);

            return redirect()->route('central.tenants.index')
                ->with('success', "Tenant '{$request->company_name}' created and database provisioned successfully.");
        } catch (Exception $e) {
            Log::error("Failed to provision tenant: " . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Provisioning failed: ' . $e->getMessage());
        }
    }

    /**
     * Toggle suspension status of a tenant.
     */
    public function toggleSuspension($id)
    {
        $tenant = Tenant::findOrFail($id);
        $newStatus = $tenant->status === 'suspended' ? 'active' : 'suspended';
        
        $tenant->update(['status' => $newStatus]);

        return redirect()->route('central.tenants.index')
            ->with('success', "Tenant status updated to '{$newStatus}' successfully.");
    }

    /**
     * Remove the specified tenant from storage.
     */
    public function destroy($id)
    {
        $tenant = Tenant::findOrFail($id);
        
        // This fires TenantDeleted event which drops the database automatically!
        $tenant->delete();

        return redirect()->route('central.tenants.index')
            ->with('success', 'Tenant deleted and database cleaned up successfully.');
    }
}
