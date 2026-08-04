<x-mail::message>
# Thank you for your purchase!

Hi {{ $sale->customer ? $sale->customer->name : 'Customer' }},

Here is the receipt for your recent order at **{{ tenant('company_name', 'Our Store') }}**.

### Order Details:
- **Receipt ID:** #{{ $sale->id }}
- **Date:** {{ $sale->created_at->format('d M Y, h:i A') }}
- **Payment Method:** {{ ucfirst($sale->payment_method) }}

<x-mail::table>
| Product       | Quantity         | Price  |
| ------------- |:-------------:| --------:|
@foreach($sale->items as $item)
| {{ $item->product->name }} | {{ $item->quantity }} | ₹{{ number_format($item->unit_price * $item->quantity, 2) }} |
@endforeach
</x-mail::table>

**Total Amount: ₹{{ number_format($sale->total_amount, 2) }}**

Thank you for shopping with us!

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
