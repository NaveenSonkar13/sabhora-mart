<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#06432f">
    <title>Order Confirmed | SABHORA MART</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .success-page { min-height: 65vh; padding: 48px 20px 70px; background: #fbfaf8; color: #252c28; }
        .success-wrap { max-width: 760px; margin: 0 auto; }
        .success-card { padding: 38px; border: 1px solid #e8e4de; border-radius: 14px; background: #fff; box-shadow: 0 8px 28px rgba(35,45,38,.05); }
        .success-icon { display:flex; align-items:center; justify-content:center; width:66px; height:66px; margin:0 auto 18px; border-radius:50%; background:#edf4ef; color:#06432f; font-size:32px; }
        .success-title { margin:0; text-align:center; color:#06432f; font:700 32px Georgia,serif; }
        .success-subtitle { margin:10px 0 25px; text-align:center; color:#737b75; font-size:14px; }
        .success-order-number { padding:16px; border:1px dashed #b7c9bd; border-radius:9px; background:#f6f9f6; text-align:center; }
        .success-order-number small { display:block; margin-bottom:6px; color:#737b75; font-size:12px; }
        .success-order-number strong { color:#06432f; font-size:19px; letter-spacing:.5px; }
        .success-section { margin-top:25px; }
        .success-section h2 { margin:0 0 13px; color:#252c28; font-size:17px; }
        .success-line { display:flex; justify-content:space-between; gap:15px; padding:11px 0; border-bottom:1px solid #efeee9; font-size:13px; }
        .success-line span:first-child { color:#737b75; }
        .success-line strong { text-align:right; }
        .success-total { margin-top:5px; color:#06432f; font-size:17px; font-weight:800; }
        .success-address { color:#59635c; font-size:13px; line-height:1.7; }
        .success-button { display:block; width:100%; margin-top:28px; padding:15px; border-radius:7px; background:#06432f; color:white; text-align:center; text-decoration:none; font-size:14px; font-weight:700; }
        .success-button:hover { background:#043624; }
        @media(max-width:520px) { .success-card { padding:25px 18px; } .success-title { font-size:27px; } }
    </style>
</head>
<body>
    <div class="announcement-bar">
        <div class="announcement-inner">
            <span class="announcement-spacer" aria-hidden="true"></span>
            <div class="announcement-items">
                <span>🚚 Free Delivery on Orders Above ₹999</span><i></i>
                <span>Easy Returns</span><i></i>
                <span>Secure Payments</span>
            </div>
            <span class="announcement-spacer" aria-hidden="true"></span>
        </div>
    </div>

    <header class="site-header">
        <div class="header-main page-shell">
            <a class="brand" href="{{ url('/') }}" aria-label="Sabhora Mart home">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 44 54" fill="none">
                        <path d="M22 3C18 12 7 17 7 29c0 9 6 16 15 20 9-4 15-11 15-20C37 17 26 12 22 3Z" stroke="currentColor" stroke-width="3.2" stroke-linejoin="round"/>
                        <path d="M22 12c-2 7-10 11-10 19 0 5 4 9 10 12 6-3 10-7 10-12 0-8-8-12-10-19Z" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/>
                        <path d="M22 22c-1 4-5 6-5 10 0 3 2 5 5 7 3-2 5-4 5-7 0-4-4-6-5-10Z" fill="currentColor"/>
                    </svg>
                </span>
                <span class="brand-type"><strong>SABHORA</strong><small>M A R T</small></span>
            </a>

            <form class="search-box" action="{{ url('/') }}" method="GET" role="search">
                <input type="search" name="search" placeholder="Search for products, brands and more..." autocomplete="off" aria-label="Search products">
                <button type="submit" aria-label="Search">
                    <svg viewBox="0 0 24 24">
                        <circle cx="10.8" cy="10.8" r="7.2"/>
                        <path d="m16.2 16.2 5 5"/>
                    </svg>
                </button>
            </form>

            <div class="header-actions">
                <a class="header-action wishlist-shortcut" href="{{ url('/wishlist') }}" aria-label="Wishlist">
                    <span class="action-icon">
                        <svg viewBox="0 0 24 24"><path d="M20.8 8.8c0 5.1-8.8 10.2-8.8 10.2S3.2 13.9 3.2 8.8A4.7 4.7 0 0 1 12 6.2a4.7 4.7 0 0 1 8.8 2.6Z"/></svg>
                        <b id="wishlistCount">0</b>
                    </span>
                    <span>Wishlist</span>
                </a>

                <a class="header-action" href="{{ url('/') }}" aria-label="Account">
                    <span class="action-icon">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="7.5" r="4"/><path d="M4 21c.5-4.4 3.4-6.7 8-6.7s7.5 2.3 8 6.7"/></svg>
                    </span>
                    <span>Account</span>
                </a>

                <a class="header-action" href="{{ url('/cart') }}" aria-label="Shopping cart">
                    <span class="action-icon">
                        <svg viewBox="0 0 24 24"><path d="M2.5 3h2.6l2.3 12.1a2 2 0 0 0 2 1.6h9.2a2 2 0 0 0 1.9-1.5L22 7H6"/><circle cx="9.5" cy="20" r="1.3"/><circle cx="18" cy="20" r="1.3"/></svg>
                        <b id="cartCount">0</b>
                    </span>
                    <span>Cart</span>
                </a>
            </div>
        </div>

        <nav class="main-nav" aria-label="Main navigation">
            <div class="nav-inner page-shell">
                <a class="category-menu" href="{{ url('/') }}#categories">
                    <svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    Categories
                </a>
                <div class="nav-links">
                    <a href="{{ url('/') }}">Home</a>
                    <a href="{{ url('/') }}#products">Shop</a>
                    <a href="{{ url('/') }}#products">Men</a>
                    <a href="{{ url('/') }}#products">Women</a>
                    <a href="{{ url('/') }}#categories">Home &amp; Living</a>
                    <a href="{{ url('/') }}#products">Electronics</a>
                </div>
                <a class="deals-link" href="{{ url('/') }}#products"><span>🔥</span> Deals &amp; Offers</a>
            </div>
        </nav>
    </header>

    <main class="success-page">
        <div class="success-wrap">
            <section class="success-card">
                <div class="success-icon">✓</div>
                <h1 class="success-title">Thank you for your order!</h1>
                <p class="success-subtitle">Your order has been placed successfully. We’ll contact you with delivery updates.</p>

                <div class="success-order-number">
                    <small>YOUR ORDER NUMBER</small>
                    <strong>{{ $order->order_number }}</strong>
                </div>

                <div class="success-section">
                    <h2>Order Summary</h2>
                    @foreach ($order->items as $item)
                        <div class="success-line">
                            <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                            <strong>₹{{ number_format((float) $item->line_total, 2) }}</strong>
                        </div>
                    @endforeach
                    <div class="success-line"><span>Subtotal</span><strong>₹{{ number_format((float) $order->subtotal, 2) }}</strong></div>
                    <div class="success-line"><span>Shipping</span><strong>{{ (float) $order->shipping === 0.0 ? 'FREE' : '₹' . number_format((float) $order->shipping, 2) }}</strong></div>
                    <div class="success-line success-total"><span>Total</span><strong>₹{{ number_format((float) $order->total, 2) }}</strong></div>
                </div>

                <div class="success-section">
                    <h2>Delivery Address</h2>
                    <div class="success-address">
                        <strong>{{ $order->customer_name }}</strong><br>
                        {{ $order->address }}<br>
                        {{ $order->city }}, {{ $order->state }} - {{ $order->pincode }}
                        @if ($order->landmark)<br>Landmark: {{ $order->landmark }}@endif<br>
                        Phone: {{ $order->customer_phone }}
                    </div>
                </div>

                <div class="success-section">
                    <div class="success-line"><span>Payment Method</span>
                        <strong>
                            {{ $order->payment_method === 'online' ? 'Razorpay (Online Payment)' : 'Cash on Delivery' }}
                        </strong>
                    </div>
                    <div class="success-line"><span>Order Status</span><strong>{{ ucfirst($order->order_status) }}</strong></div>
                </div>

                <a href="{{ url('/') }}" class="success-button">Continue Shopping</a>
            </section>
        </div>
    </main>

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
    sessionStorage.setItem('sabhora_order_completed', 'yes');
</script>

</body>
</html>
