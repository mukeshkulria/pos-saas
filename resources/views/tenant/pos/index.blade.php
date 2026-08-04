@extends('layouts.tenant')

@section('header_title', 'POS Checkout Terminal')

@section('content')
<div class="row">
    <!-- Products Catalog Grid -->
    <div class="col-lg-7 mb-4">
        <div class="glass-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Products Catalog</h5>
                <input type="text" id="search-product" class="form-control w-50" placeholder="Search by name, SKU or barcode...">
            </div>

            <!-- Products List -->
            <div class="row row-cols-1 row-cols-sm-2 g-3 overflow-auto" style="max-height: 60vh;">
                @foreach($products as $product)
                    <div class="col product-card-wrapper" data-name="{{ strtolower($product->name) }}" data-sku="{{ strtolower($product->sku) }}" data-barcode="{{ $product->barcode }}">
                        <div class="card bg-dark text-white border-secondary h-100 p-2 position-relative cursor-pointer hover-effect" 
                             onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, {{ $product->stock }})">
                            <div class="card-body p-2 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <code class="text-info">{{ $product->sku }}</code>
                                        @if($product->stock <= 0)
                                            <span class="badge bg-danger">Sold Out</span>
                                        @elseif($product->stock < 15)
                                            <span class="badge bg-warning text-dark">{{ $product->stock }} Left</span>
                                        @else
                                            <span class="badge bg-success">{{ $product->stock }} In Stock</span>
                                        @endif
                                    </div>
                                    <h6 class="card-title fw-bold text-truncate mb-1">{{ $product->name }}</h6>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="text-success fw-bold fs-5">₹{{ number_format($product->price, 2) }}</span>
                                    <button class="btn btn-outline-primary btn-sm p-1 px-2" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                        <i class="bi bi-cart-plus-fill"></i> Add
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- POS Cart Panel -->
    <div class="col-lg-5 mb-4">
        <div class="glass-card d-flex flex-column h-100">
            <h5 class="fw-bold mb-3"><i class="bi bi-cart3"></i> Billing Cart</h5>
            
            <!-- Cart Items List -->
            <div class="flex-grow-1 overflow-auto mb-3" style="max-height: 35vh; min-height: 25vh;">
                <table class="table table-dark table-sm align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th style="width: 100px;">Qty</th>
                            <th class="text-end">Price</th>
                            <th class="text-end" style="width: 50px;"></th>
                        </tr>
                    </thead>
                    <tbody id="cart-items">
                        <!-- Javascript injection -->
                        <tr id="empty-cart-row">
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-cart-x fs-2 d-block mb-1"></i>
                                Cart is empty. Add products.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Checkout Form -->
            <form id="checkout-form" method="POST" action="{{ route('tenant.pos.checkout') }}">
                @csrf
                <input type="hidden" name="idempotency_key" id="idempotency_key">
                
                <!-- Dynamic cart inputs generated in JS -->
                <div id="hidden-cart-inputs"></div>

                <!-- Razorpay Hidden Inputs -->
                <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
                <input type="hidden" name="razorpay_signature" id="razorpay_signature">

                <!-- Customer Details -->
                <div class="mb-3">
                    <label for="customer_id" class="form-label">Customer</label>
                    <select class="form-select" id="customer_id" name="customer_id">
                        <option value="">Walk-in Customer</option>
                        @foreach($customers as $cust)
                            <option value="{{ $cust->id }}">{{ $cust->name }} ({{ $cust->phone }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Discount Input -->
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="discount_amount" class="form-label">Discount (₹)</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="discount_amount" name="discount_amount" value="0" oninput="updateTotals()">
                    </div>
                    <div class="col-6">
                        <label for="tax_rate" class="form-label">Tax Rate (%)</label>
                        <input type="number" step="1" min="0" max="100" class="form-control" id="tax_rate" name="tax_rate" value="18" oninput="updateTotals()">
                    </div>
                </div>

                <!-- Totals Section -->
                <div class="bg-dark p-3 rounded mb-3 border border-secondary">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Subtotal:</span>
                        <span class="fw-semibold">₹<span id="txt-subtotal">0.00</span></span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Discount:</span>
                        <span class="text-danger">-₹<span id="txt-discount">0.00</span></span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Tax (GST):</span>
                        <span class="fw-semibold">₹<span id="txt-tax">0.00</span></span>
                    </div>
                    <div class="d-flex justify-content-between mt-2 pt-2 border-top border-secondary">
                        <span class="fs-5 fw-bold text-white">Grand Total:</span>
                        <span class="fs-4 fw-bold text-success">₹<span id="txt-total">0.00</span></span>
                    </div>
                </div>

                <!-- Payment Method Select -->
                <div class="mb-3">
                    <label class="form-label">Payment Method</label>
                    <div class="d-flex flex-wrap gap-2">
                        <input type="radio" class="btn-check" name="payment_method" id="pay_cash" value="cash" checked>
                        <label class="btn btn-outline-success flex-grow-1" for="pay_cash">Cash</label>

                        <input type="radio" class="btn-check" name="payment_method" id="pay_card" value="card">
                        <label class="btn btn-outline-info flex-grow-1" for="pay_card">Card</label>

                        <input type="radio" class="btn-check" name="payment_method" id="pay_upi" value="upi">
                        <label class="btn btn-outline-primary flex-grow-1" for="pay_upi">UPI</label>

                        <input type="radio" class="btn-check" name="payment_method" id="pay_razorpay" value="razorpay">
                        <label class="btn btn-outline-warning flex-grow-1" for="pay_razorpay">
                            <i class="bi bi-phone"></i> Razorpay
                        </label>

                        <input type="radio" class="btn-check" name="payment_method" id="pay_upi_fail" value="upi_fail">
                        <label class="btn btn-outline-danger flex-grow-1" for="pay_upi_fail">
                            <i class="bi bi-exclamation-triangle"></i> Fail UPI
                        </label>
                    </div>
                    <div class="form-text text-danger mt-1" id="fail-upi-notice" style="display:none;">
                        Selecting 'Fail UPI' triggers a simulated transaction rollback demonstration.
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="btn-pay" class="btn btn-success w-100 py-3 fs-5 fw-bold" disabled>
                    <i class="bi bi-credit-card-2-front-fill me-2"></i> Complete Payment & Checkout
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    .cursor-pointer { cursor: pointer; }
    .hover-effect:hover {
        border-color: var(--accent-color) !important;
        transform: scale(1.02);
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.2);
    }
</style>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    let cart = [];
    let currentTotal = 0;

    // Setup Idempotency Key
    document.addEventListener("DOMContentLoaded", function() {
        generateIdempotencyKey();
        
        // Setup Search
        document.getElementById('search-product').addEventListener('input', function(e) {
            let search = e.target.value.toLowerCase();
            document.querySelectorAll('.product-card-wrapper').forEach(card => {
                let name = card.getAttribute('data-name');
                let sku = card.getAttribute('data-sku');
                let barcode = card.getAttribute('data-barcode');
                if (name.includes(search) || sku.includes(search) || barcode.includes(search)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Payment method warning toggler
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', function(e) {
                if (e.target.value === 'upi_fail') {
                    document.getElementById('fail-upi-notice').style.display = 'block';
                } else {
                    document.getElementById('fail-upi-notice').style.display = 'none';
                }
            });
        });

        // Checkout form submission interception for Razorpay
        document.getElementById('checkout-form').addEventListener('submit', function(e) {
            let paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
            
            if (paymentMethod === 'razorpay') {
                e.preventDefault(); // Prevent default submission
                
                let btnPay = document.getElementById('btn-pay');
                btnPay.disabled = true;
                btnPay.innerHTML = '<i class="bi bi-hourglass-split me-2"></i> Initializing Payment...';

                // Call backend to create Razorpay Order
                fetch('{{ route("tenant.pos.create-razorpay-order") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        amount: currentTotal
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert("Error: " + data.error);
                        resetPayButton();
                        return;
                    }

                    // Initialize Razorpay Checkout
                    var options = {
                        "key": data.key,
                        "amount": data.amount,
                        "currency": "INR",
                        "name": "{{ $tenant->company_name ?? 'POS Store' }}",
                        "description": "POS Transaction",
                        "order_id": data.order_id,
                        "handler": function (response) {
                            // On success, populate hidden fields and submit form
                            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                            document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
                            document.getElementById('razorpay_signature').value = response.razorpay_signature;
                            
                            btnPay.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i> Verifying...';
                            document.getElementById('checkout-form').submit(); // programmatic submit bypasses the event listener
                        },
                        "prefill": {
                            "name": "Walk-in Customer",
                            "contact": "9999999999"
                        },
                        "theme": {
                            "color": "#3399cc"
                        },
                        "modal": {
                            "ondismiss": function(){
                                resetPayButton();
                            }
                        }
                    };
                    var rzp1 = new Razorpay(options);
                    rzp1.on('payment.failed', function (response){
                        alert("Payment Failed: " + response.error.description);
                        resetPayButton();
                    });
                    rzp1.open();
                })
                .catch(error => {
                    console.error("Error:", error);
                    alert("Failed to initialize payment.");
                    resetPayButton();
                });
            }
        });
    });

    function resetPayButton() {
        let btnPay = document.getElementById('btn-pay');
        btnPay.disabled = false;
        btnPay.innerHTML = '<i class="bi bi-credit-card-2-front-fill me-2"></i> Complete Payment & Checkout';
    }

    function generateIdempotencyKey() {
        let key = 'pos_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
        document.getElementById('idempotency_key').value = key;
    }

    function addToCart(id, name, price, stock) {
        if (stock <= 0) return;

        let existingItem = cart.find(item => item.id === id);
        if (existingItem) {
            if (existingItem.quantity < stock) {
                existingItem.quantity++;
            } else {
                alert("Cannot add more. Insufficient store stock.");
            }
        } else {
            cart.push({ id, name, price, quantity: 1, stock });
        }
        renderCart();
    }

    function changeQty(id, change) {
        let item = cart.find(item => item.id === id);
        if (item) {
            item.quantity += change;
            if (item.quantity <= 0) {
                cart = cart.filter(i => i.id !== id);
            } else if (item.quantity > item.stock) {
                alert("Cannot exceed available store stock.");
                item.quantity = item.stock;
            }
        }
        renderCart();
    }

    function removeItem(id) {
        cart = cart.filter(item => item.id !== id);
        renderCart();
    }

    function renderCart() {
        let list = document.getElementById('cart-items');
        let hiddenInputs = document.getElementById('hidden-cart-inputs');
        
        list.innerHTML = '';
        hiddenInputs.innerHTML = '';

        if (cart.length === 0) {
            list.innerHTML = `
                <tr id="empty-cart-row">
                    <td colspan="4" class="text-center py-5 text-muted">
                        <i class="bi bi-cart-x fs-2 d-block mb-1"></i>
                        Cart is empty. Add products.
                    </td>
                </tr>
            `;
            document.getElementById('btn-pay').disabled = true;
            updateTotals();
            return;
        }

        document.getElementById('btn-pay').disabled = false;

        cart.forEach((item, index) => {
            // Cart table row
            let row = document.createElement('tr');
            row.innerHTML = `
                <td>
                    <div class="fw-semibold text-truncate" style="max-width: 150px;">${item.name}</div>
                    <small class="text-muted">₹${item.price.toFixed(2)} each</small>
                </td>
                <td>
                    <div class="input-group input-group-sm" style="width: 80px;">
                        <button class="btn btn-outline-secondary p-0 px-2" type="button" onclick="changeQty(${item.id}, -1)">-</button>
                        <span class="form-control text-center p-0 fw-bold bg-dark text-white border-secondary">${item.quantity}</span>
                        <button class="btn btn-outline-secondary p-0 px-2" type="button" onclick="changeQty(${item.id}, 1)">+</button>
                    </div>
                </td>
                <td class="text-end fw-semibold">₹${(item.price * item.quantity).toFixed(2)}</td>
                <td class="text-end">
                    <button class="btn btn-link text-danger p-0 ms-2" type="button" onclick="removeItem(${item.id})">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            `;
            list.appendChild(row);

            // Hidden inputs for form submission
            hiddenInputs.innerHTML += `
                <input type="hidden" name="items[${index}][product_id]" value="${item.id}">
                <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
            `;
        });

        updateTotals();
    }

    function updateTotals() {
        let subtotal = 0;
        cart.forEach(item => {
            subtotal += item.price * item.quantity;
        });

        let discount = parseFloat(document.getElementById('discount_amount').value) || 0;
        let taxRate = parseFloat(document.getElementById('tax_rate').value) || 0;

        let tax = Math.round((subtotal - discount) * (taxRate / 100) * 100) / 100;
        let total = Math.max(0, (subtotal - discount) + tax);
        
        currentTotal = total;

        document.getElementById('txt-subtotal').innerText = subtotal.toFixed(2);
        document.getElementById('txt-discount').innerText = discount.toFixed(2);
        document.getElementById('txt-tax').innerText = tax.toFixed(2);
        document.getElementById('txt-total').innerText = total.toFixed(2);
    }
</script>
@endsection
