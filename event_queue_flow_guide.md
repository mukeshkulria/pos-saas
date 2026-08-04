# Event & Queue Workflow Guide (Interview Demo)

This document explains the complete flow of how our POS system handles asynchronous background tasks (like sending a receipt or an email) using Laravel's **Event-Driven Architecture and Queue System**.

## 🔄 The Flow
```text
Controller 
    ↓
Sale Saved in DB (via Service) 
    ↓
Event Fired (`SaleCompleted`)
    ↓
Sent to Queue (Database Queue)
    ↓
Listener Picks Up (`SendSaleReceipt`)
    ↓
Done (Receipt generated and logged)
```

---

## 🛠️ Step-by-Step Implementation

If you want to explain to the interviewer how you built this, use the following steps:

### 1. Created the Event
**Command Run:**
```bash
php artisan make:event SaleCompleted
```
**Code Added:** (`app/Events/SaleCompleted.php`)
- I injected the `$sale` model into the event so that the listener can access the sale data.
- The event acts as a simple data carrier.

### 2. Created the Queued Listener
**Command Run:**
```bash
php artisan make:listener SendSaleReceipt --event=SaleCompleted
```
**Code Added:** (`app/Listeners/SendSaleReceipt.php`)
- I added the `implements ShouldQueue` interface to the class. This is the **most important** step! It tells Laravel *not* to run this code immediately, but to push it into the database queue table.
- Inside the `handle(SaleCompleted $event)` method, I used Laravel's `Mail` facade to send a real email (`OrderReceiptMail`) to the customer:
```php
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderReceiptMail;

public function handle(SaleCompleted $event): void
{
    $sale = $event->sale;
    Log::info("QUEUE JOB STARTED: Sending receipt for Sale ID: {$sale->id}");
    
    // Check if customer has an email
    if ($sale->customer && $sale->customer->email) {
        // This takes 2-3 seconds to connect to SMTP, but the user doesn't wait!
        Mail::to($sale->customer->email)->send(new OrderReceiptMail($sale));
        Log::info("Receipt emailed to " . $sale->customer->email);
    } else {
        Log::info("No email provided for walk-in customer. Skipping.");
    }
}
```

### 3. Created the Mailable (Email Template)
**Command Run:**
```bash
php artisan make:mail OrderReceiptMail --markdown=emails.orders.receipt
```
- I passed the `$sale` object into `OrderReceiptMail` and built a beautiful Markdown table in `resources/views/emails/orders/receipt.blade.php` to display the items and total price.

### 4. Fired the Event from Controller
**Code Added:** (`app/Http/Controllers/Tenant/POSController.php`)
Once the POS transaction is completed and the Database Transaction successfully commits, I dispatched the event so the queue can take over.
```php
use App\Events\SaleCompleted;

// After $posService->checkout(...)
SaleCompleted::dispatch($sale);
```

---

## 🧪 How to Test it Live in the Interview

To demonstrate that the background queue works without slowing down the customer's checkout experience:

1. **Start the Queue Worker**
   Open a new terminal tab and run:
   ```bash
   php artisan queue:work
   ```
   *(This worker listens to the `jobs` table in the database).*

2. **Perform a Checkout**
   Go to your POS frontend and complete a sale.
   - **Result in Browser:** The POS will say "Checkout Successful" *instantly* (0 seconds delay).
   - **Result in Terminal:** You will see the queue worker pick up `App\Listeners\SendSaleReceipt` and process it in the background for 3 seconds.

This perfectly demonstrates your knowledge of **Non-Blocking Architecture**, **Event-Driven Design**, and **Background Jobs**!
