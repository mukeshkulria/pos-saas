<?php

namespace App\Listeners;

use App\Events\SaleCompleted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderReceiptMail;

class SendSaleReceipt implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(SaleCompleted $event): void
    {
        $sale = $event->sale;
        $saleId = $sale->id;
        
        Log::info("QUEUE JOB STARTED: Generating receipt and emailing for Sale ID: {$saleId}");
        
        // Ensure customer email exists before sending
        if ($sale->customer && $sale->customer->email) {
            Mail::to($sale->customer->email)->send(new OrderReceiptMail($sale));
            Log::info("QUEUE JOB COMPLETED: Receipt emailed to " . $sale->customer->email);
        } else {
            // Fallback for walk-in customers or missing emails
            Log::info("QUEUE JOB COMPLETED: No customer email provided for Sale ID: {$saleId}. Skipping email.");
            // sleep(2) here just to simulate background work for the demo if there is no email
            sleep(2);
        }
    }
}
