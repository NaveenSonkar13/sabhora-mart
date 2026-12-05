<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#06432f">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Checkout | SABHORA MART</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .checkout-page {
            --checkout-green: #06432f;
            --checkout-cream: #f3e8dc;
            --checkout-border: #e8e4de;
            background: #fbfaf8;
            color: #252c28;
            min-height: 65vh;
        }
        .checkout-page *, .checkout-page *::before, .checkout-page *::after { box-sizing: border-box; }
        .checkout-container { max-width: 1240px; margin: 0 auto; padding: 34px 24px 64px; }
        .checkout-heading { margin-bottom: 26px; }
        .checkout-heading > a { color: var(--checkout-green); text-decoration: none; font-size: 13px; font-weight: 600; }
        .checkout-heading h1 { margin: 13px 0 6px; color: #202923; font-family: Georgia, serif; font-size: 36px; line-height: 1.15; font-weight: 700; }
        .checkout-heading p { margin: 0; color: #737b75; font-size: 14px; }
        .checkout-layout { display: grid; grid-template-columns: minmax(0, 1.55fr) minmax(320px, .9fr); gap: 25px; align-items: start; }
        .checkout-left { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
        .checkout-card { background: #fff; border: 1px solid var(--checkout-border); border-radius: 12px; padding: 24px; box-shadow: 0 5px 18px rgba(35, 45, 38, .035); }
        .checkout-card h2 { display: flex; align-items: center; margin: 0 0 20px; color: #202923; font-size: 18px; font-weight: 700; }
        .checkout-card h2 > span { display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; margin-right: 10px; border-radius: 50%; background: #edf4ef; color: var(--checkout-green); font-size: 13px; }
        .checkout-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .checkout-field { min-width: 0; }
        .checkout-field.full { grid-column: 1 / -1; }
        .checkout-field label { display: block; margin-bottom: 7px; color: #414a44; font-size: 13px; font-weight: 600; }
        .checkout-page .checkout-field input { display: block; width: 100%; height: 46px; margin: 0; padding: 0 13px; border: 1px solid #dcded9; border-radius: 6px; background: #fff; color: #252c28; font: inherit; font-size: 14px; box-shadow: none; outline: none; }
        .checkout-page .checkout-field input:focus { border-color: var(--checkout-green); box-shadow: 0 0 0 3px rgba(6, 67, 47, .08); }
        .payment-option { display: flex; align-items: center; gap: 13px; margin-top: 11px; padding: 15px; border: 1px solid var(--checkout-border); border-radius: 8px; cursor: pointer; }
        .payment-option:has(input:checked) { border-color: var(--checkout-green); background: #f5f8f5; }
        .payment-option input { width: 17px; height: 17px; margin: 0; accent-color: var(--checkout-green); }
        .payment-option strong { display: block; margin-bottom: 4px; font-size: 14px; }
        .payment-option small { color: #777f79; font-size: 12px; }
        .checkout-summary { position: sticky; top: 18px; }
        .checkout-summary h2 { margin-bottom: 16px; }
        .checkout-item { display: flex; justify-content: space-between; gap: 12px; padding: 14px 0; border-bottom: 1px solid #efeee9; font-size: 13px; }
        .checkout-item-name { color: #303a33; font-weight: 650; }
        .checkout-item-qty { margin-top: 5px; color: #858b86; font-size: 12px; }
        .checkout-item-price { white-space: nowrap; color: #27342c; font-weight: 700; }
        .checkout-totals { padding-top: 17px; }
        .checkout-total-row { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 14px; color: #737b75; font-size: 14px; }
        .checkout-total-row strong { color: #303a33; }
        .checkout-total-row.final { margin-top: 17px; padding-top: 17px; border-top: 1px solid var(--checkout-border); color: #202923; font-size: 19px; font-weight: 800; }
        .checkout-total-row.final strong { color: var(--checkout-green); font-size: 20px; }
        .checkout-place-order { display: block; width: 100%; margin-top: 20px; padding: 15px 18px; border: 0; border-radius: 7px; background: var(--checkout-green); color: #fff; font-size: 14px; font-weight: 700; cursor: pointer; transition: background .2s ease; }
        .checkout-place-order:hover { background: #043624; }
        .checkout-place-order:disabled { opacity: .5; cursor: not-allowed; }
        .checkout-note { margin: 13px 0 0; color: #858b86; text-align: center; font-size: 12px; }
        .checkout-message { margin: 10px 0 0; color: #b33b32; text-align: center; font-size: 13px; }
        
        @media (max-width: 850px) { .checkout-layout { grid-template-columns: minmax(0, 1fr); } .checkout-summary { position: static; grid-row: 1; } }
        @media (max-width: 560px) { .checkout-container { padding: 25px 14px 42px; } .checkout-card { padding: 19px 15px; } .checkout-heading h1 { font-size: 30px; } .checkout-fields { grid-template-columns: minmax(0, 1fr); } .checkout-field.full { grid-column: auto; } }
    </style>
</head>
<body>
    <div class="announcement-bar">
        <div class="announcement-inner">
            <span class="announcement-spacer" aria-hidden="true"></span>
            <div class="announcement-items">
                <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h12v10H3zM15 10h3l3 3v4h-6zM7 19a1.8 1.8 0 1 0 0-3.6A1.8 1.8 0 0 0 7 19Zm11 0a1.8 1.8 0 1 0 0-3.6A1.8 1.8 0 0 0 18 19Z"/></svg>Free Delivery on Orders Above ₹999</span>
                <i></i><span>Easy Returns</span><i></i><span>Secure Payments</span>
            </div>
            <span class="announcement-spacer" aria-hidden="true"></span>
        </div>
    </div>

    <header class="site-header">
        <div class="header-main page-shell">
            <a class="brand" href="{{ url('/') }}" aria-label="Sabhora Mart home">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 44 54" fill="none"><path d="M22 3C18 12 7 17 7 29c0 9 6 16 15 20 9-4 15-11 15-20C37 17 26 12 22 3Z" stroke="currentColor" stroke-width="3.2" stroke-linejoin="round"/><path d="M22 12c-2 7-10 11-10 19 0 5 4 9 10 12 6-3 10-7 10-12 0-8-8-12-10-19Z" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/><path d="M22 22c-1 4-5 6-5 10 0 3 2 5 5 7 3-2 5-4 5-7 0-4-4-6-5-10Z" fill="currentColor"/></svg>
                </span>
                <span class="brand-type"><strong>SABHORA</strong><small>M A R T</small></span>
            </a>
            <form class="search-box" action="{{ url('/') }}" method="GET" role="search">
                <input type="search" name="search" placeholder="Search for products, brands and more..." autocomplete="off" aria-label="Search products">
                <button type="submit" aria-label="Search"><svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="7.2"/><path d="m16.2 16.2 5 5"/></svg></button>
            </form>
            <div class="header-actions">
                <a class="header-action wishlist-shortcut" href="{{ url('/wishlist') }}" aria-label="Wishlist"><span class="action-icon"><svg viewBox="0 0 24 24"><path d="M20.8 8.8c0 5.1-8.8 10.2-8.8 10.2S3.2 13.9 3.2 8.8A4.7 4.7 0 0 1 12 6.2a4.7 4.7 0 0 1 8.8 2.6Z"/></svg><b id="wishlistCount">0</b></span><span>Wishlist</span></a>
                <a class="header-action" href="{{ url('/') }}" aria-label="Account"><span class="action-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="7.5" r="4"/><path d="M4 21c.5-4.4 3.4-6.7 8-6.7s7.5 2.3 8 6.7"/></svg></span><span>Account</span></a>
                <a class="header-action" href="{{ url('/cart') }}" aria-label="Shopping cart"><span class="action-icon"><svg viewBox="0 0 24 24"><path d="M2.5 3h2.6l2.3 12.1a2 2 0 0 0 2 1.6h9.2a2 2 0 0 0 1.9-1.5L22 7H6"/><circle cx="9.5" cy="20" r="1.3"/><circle cx="18" cy="20" r="1.3"/></svg><b id="cartCount">0</b></span><span>Cart</span></a>
            </div>
        </div>
        <nav class="main-nav" aria-label="Main navigation">
            <div class="nav-inner page-shell">
                <a class="category-menu" href="{{ url('/') }}#categories"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>Categories</a>
                <div class="nav-links">
                    <a href="{{ url('/') }}">Home</a><a href="{{ url('/') }}#products">Shop</a><a href="{{ url('/') }}#products">Men</a><a href="{{ url('/') }}#products">Women</a><a href="{{ url('/') }}#categories">Home &amp; Living</a><a href="{{ url('/') }}#products">Electronics</a>
                </div>
                <a class="deals-link" href="{{ url('/') }}#products"><span>🔥</span> Deals &amp; Offers</a>
            </div>
        </nav>
    </header>

    <div class="checkout-page">
        <main class="checkout-container">
            <div class="checkout-heading">
                <a href="{{ url('/cart') }}">← Back to Shopping Cart</a>
                <h1>Checkout</h1>
                <p>You're just one step away from your order.</p>
            </div>

            <div class="checkout-layout">
                <form id="checkoutForm" class="checkout-left">
                    <section class="checkout-card">
                        <h2><span>1</span> Contact Information</h2>
                        <div class="checkout-fields">
                            <div class="checkout-field"><label for="customerName">Full Name *</label><input id="customerName" name="name" type="text" placeholder="Enter your full name" required></div>
                            <div class="checkout-field"><label for="customerEmail">Email Address *</label><input id="customerEmail" name="email" type="email" placeholder="Enter your email" required></div>
                            <div class="checkout-field full"><label for="customerPhone">Mobile Number *</label><input id="customerPhone" name="phone" type="tel" placeholder="10-digit mobile number" pattern="[6-9][0-9]{9}" maxlength="10" required></div>
                        </div>
                    </section>

                    <section class="checkout-card">
                        <h2><span>2</span> Shipping Address</h2>
                        <div class="checkout-fields">
                            <div class="checkout-field full"><label for="customerAddress">House / Street Address *</label><input id="customerAddress" name="address" type="text" placeholder="House number, street, area" required></div>
                            <div class="checkout-field"><label for="customerCity">City *</label><input id="customerCity" name="city" type="text" placeholder="City" required></div>
                            <div class="checkout-field"><label for="customerState">State *</label><input id="customerState" name="state" type="text" placeholder="State" required></div>
                            <div class="checkout-field"><label for="customerPincode">PIN Code *</label><input id="customerPincode" name="pincode" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" placeholder="6-digit PIN" required></div>
                            <div class="checkout-field"><label for="customerLandmark">Landmark</label><input id="customerLandmark" name="landmark" type="text" placeholder="Nearby landmark (optional)"></div>
                        </div>
                    </section>

                    <section class="checkout-card">
                        <h2><span>3</span> Payment Method</h2>
                        <label class="payment-option"><input type="radio" name="payment" value="cod" checked><span><strong>Cash on Delivery</strong><small>Pay when your order arrives at your doorstep.</small></span></label>
                        <label class="payment-option"><input type="radio" name="payment" value="online"><span><strong>Online Payment</strong><small>UPI, Debit Card, Credit Card and more — coming soon.</small></span></label>
                    </section>

                    <div>
                        <button type="submit" class="checkout-place-order">Place Order →</button>
                        <p id="checkoutMessage" class="checkout-message" role="status"></p>
                    </div>
                </form>

                <aside class="checkout-card checkout-summary">
                    <h2>Order Summary</h2>
                    <div id="checkoutItems"></div>
                    <div class="checkout-totals">
                        <div class="checkout-total-row"><span>Subtotal</span><strong id="checkoutSubtotal">₹0</strong></div>
                        <div class="checkout-total-row"><span>Shipping</span><strong id="checkoutShipping">₹0</strong></div>
                        <div class="checkout-total-row final"><span>Total</span><strong id="checkoutTotal">₹0</strong></div>
                    </div>
                    <p class="checkout-note">🔒 Your information is safe and secure.</p>
                </aside>
            </div>
        </main>
    </div>

    
<footer class="site-footer">
    <div class="footer-main page-shell">
        <div class="footer-brand-block">
            <a class="brand footer-brand" href="{{ url('/') }}">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 44 54" fill="none">
                        <path d="M22 3C18 12 7 17 7 29c0 9 6 16 15 20 9-4 15-11 15-20C37 17 26 12 22 3Z" stroke="currentColor" stroke-width="3.2"/>
                        <path d="M22 12c-2 7-10 11-10 19 0 5 4 9 10 12 6-3 10-7 10-12 0-8-8-12-10-19Z" stroke="currentColor" stroke-width="2.5"/>
                    </svg>
                </span>
                <span class="brand-type"><strong>SABHORA</strong><small>M A R T</small></span>
            </a>
            <p>Everyday essentials, thoughtfully picked. Discover a better way to shop for the things you love.</p>
        </div>

        <div class="footer-column">
            <h3>Shop</h3>
            <a href="{{ url('/#products') }}">All Products</a>
            <a href="{{ url('/#categories') }}">Categories</a>
            <a href="{{ url('/#products') }}">New Arrivals</a>
            <a href="{{ url('/#products') }}">Best Sellers</a>
        </div>

        <div class="footer-column">
            <h3>Help</h3>
            <a href="{{ url('/#footer') }}">Contact Us</a>
            <a href="{{ url('/#footer') }}">Shipping &amp; Delivery</a>
            <a href="{{ url('/#footer') }}">Returns &amp; Refunds</a>
            <a href="{{ url('/#footer') }}">FAQs</a>
        </div>

        <div class="footer-column">
            <h3>Information</h3>
            <a href="{{ url('/#footer') }}">About SABHORA</a>
            <a href="{{ url('/#footer') }}">Privacy Policy</a>
            <a href="{{ url('/#footer') }}">Terms &amp; Conditions</a>
            <a href="{{ url('/#footer') }}">Track Your Order</a>
        </div>
    </div>

    <div class="footer-bottom page-shell" id="footer">
        <span>© {{ date('Y') }} SABHORA MART. All rights reserved.</span>
        <span>Made for better everyday shopping.</span>
        <span class="payment-note">UPI&nbsp; · &nbsp;Cards&nbsp; · &nbsp;Net Banking</span>
    </div>
</footer>


    <script>
        const products = @json($products);
        let cart = {};
        try { cart = JSON.parse(localStorage.getItem('sabhora_cart') || '{}'); } catch (error) { cart = {}; }

        const money = amount => '₹' + amount.toLocaleString('en-IN');
        const itemsContainer = document.getElementById('checkoutItems');
        const messageElement = document.getElementById('checkoutMessage');
        const submitButton = document.querySelector('.checkout-place-order');
        let subtotal = 0;

        const cartItems = Object.entries(cart).map(([name, item]) => {
            const product = products.find(p => p.name === name);
            if (!product) return null;
            const quantity = Math.max(1, Number(item.quantity) || 1);
            const price = Number(product.price);
            subtotal += price * quantity;
            return { product, quantity, price };
        }).filter(Boolean);

        if (cartItems.length === 0) {
            itemsContainer.innerHTML = '<p style="color:#77817b;font-size:13px;">Your cart is empty.</p><a href="/" style="color:#06432f;font-size:13px;">Continue Shopping</a>';
            submitButton.disabled = true;
        } else {
            itemsContainer.innerHTML = cartItems.map(({product, quantity, price}) => `
                <div class="checkout-item"><div><div class="checkout-item-name">${product.name}</div><div class="checkout-item-qty">Quantity: ${quantity}</div></div><div class="checkout-item-price">${money(price * quantity)}</div></div>
            `).join('');
        }

        const shipping = subtotal === 0 || subtotal >= 999 ? 0 : 99;
        document.getElementById('checkoutSubtotal').textContent = money(subtotal);
        document.getElementById('checkoutShipping').textContent = shipping === 0 ? 'FREE' : money(shipping);
        document.getElementById('checkoutTotal').textContent = money(subtotal + shipping);

        // Keep header counters in sync with the same localStorage data used by the storefront.
        const cartCount = Object.values(cart).reduce((sum, item) => sum + Math.max(0, Number(item.quantity) || 0), 0);
        document.getElementById('cartCount').textContent = cartCount;
        let wishlist = [];
        try { wishlist = JSON.parse(localStorage.getItem('sabhora_wishlist') || '[]'); } catch (error) { wishlist = []; }
        document.getElementById('wishlistCount').textContent = wishlist.length;

        document.getElementById('checkoutForm').addEventListener('submit', async function(event) {
            event.preventDefault();
            messageElement.textContent = '';

            if (cartItems.length === 0) {
                messageElement.textContent = 'Your cart is empty.';
                return;
            }

            if (!this.reportValidity()) return;

            const form = this;
            const originalButtonText = submitButton.textContent;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            submitButton.disabled = true;
            submitButton.textContent = 'Processing...';
            messageElement.style.color = '#737b75';

            const formData = Object.fromEntries(new FormData(form).entries());

            const payload = {
                ...formData,
                cart: cartItems.map(({ product, quantity }) => ({
                    slug: product.slug,
                    quantity: quantity
                }))
            };

            function showError(message) {
                messageElement.style.color = '#c0392b';
                messageElement.textContent = message;
                submitButton.disabled = false;
                submitButton.textContent = originalButtonText;
            }

            try {
                const response = await fetch('{{ route('checkout.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    const firstError = result.errors
                        ? Object.values(result.errors).flat()[0]
                        : result.message;

                    throw new Error(firstError || 'Unable to process your order.');
                }

                // COD: Existing successful order flow.
                if (result.redirect && !result.payment_required) {
                    localStorage.removeItem('sabhora_cart');
                    window.location.href = result.redirect;
                    return;
                }

                // Online Payment: Open Razorpay Checkout.
                if (result.payment_required) {

                    if (typeof window.Razorpay !== 'function') {
                        throw new Error('Razorpay Checkout could not be loaded. Please refresh the page.');
                    }

                    submitButton.textContent = 'Waiting for Payment...';

                    const options = {
                        key: result.key,
                        amount: result.amount,
                        currency: result.currency,
                        name: result.name,
                        description: result.description,
                        order_id: result.razorpay_order_id,
                        prefill: result.prefill,
                        theme: result.theme,

                        handler: async function(paymentResponse) {
                            messageElement.style.color = '#737b75';
                            messageElement.textContent = 'Verifying your payment...';

                            try {
                                const verifyResponse = await fetch(
                                    '{{ route('checkout.razorpay.verify') }}',
                                    {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'Accept': 'application/json',
                                            'X-CSRF-TOKEN': csrfToken
                                        },
                                        body: JSON.stringify({
                                            razorpay_order_id: paymentResponse.razorpay_order_id,
                                            razorpay_payment_id: paymentResponse.razorpay_payment_id,
                                            razorpay_signature: paymentResponse.razorpay_signature
                                        })
                                    }
                                );

                                const verifyResult = await verifyResponse.json();

                                if (!verifyResponse.ok || !verifyResult.success) {
                                    throw new Error(
                                        verifyResult.message || 'Payment verification failed.'
                                    );
                                }

                                localStorage.removeItem('sabhora_cart');
                                window.location.href = verifyResult.redirect;

                            } catch (error) {
                                showError(error.message);
                            }
                        },

                        modal: {
                            ondismiss: function() {
                                showError('Payment window closed. Your cart is safe. You can try again.');
                            }
                        }
                    };

                    const razorpay = new window.Razorpay(options);

                    razorpay.on('payment.failed', async function(response) {
                        const error = response.error || {};
                        const metadata = error.metadata || {};

                        const errorMessage =
                            error.description || 'Payment failed. Please try again.';

                        const orderId = metadata.order_id;
                        const paymentId = metadata.payment_id;

                        // Show the error even if Razorpay did not provide payment IDs.
                        if (!orderId || !paymentId) {
                            showError(errorMessage);
                            return;
                        }

                        try {
                            const failureResponse = await fetch(
                                '{{ route('checkout.razorpay.failure') }}',
                                {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': csrfToken
                                    },
                                    body: JSON.stringify({
                                        razorpay_order_id: orderId,
                                        razorpay_payment_id: paymentId
                                    })
                                }
                            );

                            const failureResult = await failureResponse.json();

                            if (!failureResponse.ok || !failureResult.success) {
                                throw new Error(
                                    failureResult.message || 'Unable to verify failed payment.'
                                );
                            }

                            showError(
                                errorMessage + ' Failed payment recorded. You can try again.'
                            );

                        } catch (verificationError) {
                            showError(
                                errorMessage + ' Server could not confirm the failure status.'
                            );
                        }
                    });

                    razorpay.open();
                    return;
                }

                throw new Error('Unexpected server response.');

            } catch (error) {
                showError(error.message);
            }
        });
    </script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        function checkCompletedOrder() {
            if (sessionStorage.getItem('sabhora_order_completed') === 'yes') {
                sessionStorage.removeItem('sabhora_order_completed');
                window.location.replace('/');
            }
        }

        checkCompletedOrder();

        window.addEventListener('pageshow', checkCompletedOrder);
    </script>
</body>
</html>
