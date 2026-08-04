<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * Show the payment settings form.
     */
    public function payment()
    {
        // Tenant's extra attributes are accessible via $tenant->razorpay_key_id, etc.
        $tenant = tenant();
        return view('tenant.settings.payment', compact('tenant'));
    }

    /**
     * Update payment settings.
     */
    public function updatePayment(Request $request)
    {
        $request->validate([
            'razorpay_mode' => 'required|in:testing,production',
            'razorpay_key_id' => 'nullable|string|max:255',
            'razorpay_key_secret' => 'nullable|string|max:255',
        ]);

        $tenant = tenant();
        
        $tenant->update([
            'razorpay_mode' => $request->razorpay_mode,
            'razorpay_key_id' => $request->razorpay_key_id,
            'razorpay_key_secret' => $request->razorpay_key_secret,
        ]);

        return redirect()->route('tenant.settings.payment')->with('success', 'Payment settings updated successfully.');
    }
}
