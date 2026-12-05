
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | SABHORA MART</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .cart-page{max-width:1200px;margin:45px auto;padding:0 24px}
        .cart-heading{font:600 36px Georgia,serif;color:#202a24;margin-bottom:8px}
        .cart-subtitle{color:#777;font-size:13px;margin-bottom:30px}
        .cart-layout{display:grid;grid-template-columns:1.7fr 1fr;gap:28px;align-items:start}
        .cart-panel,.summary-panel{background:#fff;border:1px solid #e9e9e4;border-radius:14px;padding:24px}
        .cart-panel h2,.summary-panel h2{font-size:17px;margin:0 0 20px;color:#202a24}
        .cart-item{display:grid;grid-template-columns:100px 1fr auto;gap:18px;padding:18px 0;border-top:1px solid #eee;align-items:center}
        .cart-item img{width:100px;height:100px;object-fit:contain;background:#f5f3ef;border-radius:10px;padding:8px}
        .cart-item h3{font-size:15px;margin:0 0 7px;color:#25332b}
        .cart-item .category{font-size:11px;color:#888;margin-bottom:8px}
        .cart-item .price{font-weight:700;color:#164b37}
        .cart-item del{font-size:11px;color:#aaa;margin-left:7px}
        .cart-controls{display:flex;align-items:center;gap:10px;margin-top:12px}
        .cart-controls button{width:29px;height:29px;border:1px solid #ddd;background:#fff;border-radius:6px;cursor:pointer}
        .cart-controls span{font-size:13px;font-weight:600;min-width:15px;text-align:center}
        .remove-item{border:0;background:none;color:#c45c50;font-size:12px;cursor:pointer;margin-top:8px;padding:0}
        .item-total{font-weight:700;color:#26352d;white-space:nowrap}
        .summary-line{display:flex;justify-content:space-between;gap:10px;font-size:13px;margin:17px 0;color:#656d67}
        .summary-line.total{border-top:1px solid #e9e9e4;padding-top:18px;margin-top:20px;font-size:17px;font-weight:750;color:#183e2e}
        .shipping-note{background:#f1f6f1;color:#3b684d;padding:12px;border-radius:8px;font-size:11px;line-height:1.6;margin:18px 0}
        .checkout-button{width:100%;padding:15px;background:#07513a;color:white;border:0;border-radius:9px;font-size:13px;font-weight:700;cursor:pointer}
        .continue-link{display:block;text-align:center;color:#285b45;font-size:12px;margin-top:18px;text-decoration:none}
        .empty-cart{text-align:center;padding:55px 20px}
        .empty-cart .empty-icon{font-size:55px;margin-bottom:15px}
        .empty-cart h2{font:600 27px Georgia,serif;color:#23382c}
        .empty-cart p{color:#777;font-size:13px;margin:12px 0 24px}
        .empty-cart a{display:inline-block;background:#07513a;color:#fff;padding:13px 24px;border-radius:8px;text-decoration:none;font-size:13px}
        @media(max-width:760px){
            .cart-layout{grid-template-columns:1fr}
            .cart-heading{font-size:29px}
            .cart-page{margin:28px auto;padding:0 15px}
            .cart-panel,.summary-panel{padding:17px}
            .cart-item{grid-template-columns:75px 1fr;gap:12px}
            .cart-item img{width:75px;height:85px}
            .item-total{grid-column:2}
        }
    </style>
</head>
<body>

<div class="announcement-bar">
    <div class="announcement-inner">
        <span class="announcement-spacer" aria-hidden="true"></span>
        <div class="announcement-items">
            <span>🚚 Free Delivery on Orders Above ₹999</span>
            <i></i><span>Easy Returns</span><i></i><span>Secure Payments</span>
        </div>
        <span class="announcement-spacer" aria-hidden="true"></span>
    </div>
</div>

<header class="site-header">
    <div class="header-main page-shell">
        <a class="brand" href="{{ url('/') }}" aria-label="Sabhora Mart home">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 44 54" fill="none">
                    <path d="M22 3C18 12 7 17 7 29c0 9 6 16 15 20 9-4 15-11 15-20C37 17 26 12 22 3Z" stroke="currentColor" stroke-width="3.2"/>
                    <path d="M22 12c-2 7-10 11-10 19 0 5 4 9 10 12 6-3 10-7 10-12 0-8-8-12-10-19Z" stroke="currentColor" stroke-width="2.5"/>
                </svg>
            </span>
            <span class="brand-type"><strong>SABHORA</strong><small>M A R T</small></span>
        </a>

        <form class="search-box" action="{{ url('/') }}" method="GET" role="search">
            <input type="search" name="search" placeholder="Search for products, brands and more..." aria-label="Search products">
            <button type="submit" aria-label="Search">
                <svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="7.2"/><path d="m16.2 16.2 5 5"/></svg>
            </button>
        </form>

        <div class="header-actions">
            <a class="header-action" href="{{ url('/wishlist') }}" aria-label="Wishlist">
                <span class="action-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M20.8 8.8c0 5.1-8.8 10.2-8.8 10.2S3.2 13.9 3.2 8.8A4.7 4.7 0 0 1 12 6.2a4.7 4.7 0 0 1 8.8 2.6Z"/>
                    </svg>
                    <b id="wishlistCount">0</b>
                </span>
                <span>Wishlist</span>
            </a>
            <button class="header-action" type="button" data-toast="Account sign-in will be available in the next release.">
                <span class="action-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="7.5" r="4"/><path d="M4 21c.5-4.4 3.4-6.7 8-6.7s7.5 2.3 8 6.7"/></svg></span>
                <span>Account</span>
            </button>
            <button class="header-action" type="button" data-cart-current aria-label="Shopping cart">
                <span class="action-icon"><svg viewBox="0 0 24 24"><path d="M2.5 3h2.6l2.3 12.1a2 2 0 0 0 2 1.6h9.2a2 2 0 0 0 1.9-1.5L22 7H6"/><circle cx="9.5" cy="20" r="1.3"/><circle cx="18" cy="20" r="1.3"/></svg><b id="cartCount">0</b></span>
                <span>Cart</span>
            </button>
        </div>
    </div>

    <nav class="main-nav" aria-label="Main navigation">
        <div class="nav-inner page-shell">
            <a class="category-menu" href="{{ url('/#categories') }}">
                <svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>Categories
            </a>
            <div class="nav-links">
                <a href="{{ url('/') }}">Home</a>
                <a class="active" href="{{ url('/cart') }}">Cart</a>
                <a href="{{ url('/#products') }}">Shop</a>
                <a href="{{ url('/#products') }}">Men</a>
                <a href="{{ url('/#products') }}">Women</a>
                <a href="{{ url('/#categories') }}">Home &amp; Living</a>
            </div>
            <a class="deals-link" href="{{ url('/#products') }}"><span>🔥</span> Deals &amp; Offers</a>
        </div>
    </nav>
</header>

<main class="cart-page">
    <h1 class="cart-heading">Your Shopping Cart</h1>
    <p class="cart-subtitle">Review your items and get ready to shop.</p>

    <div id="cartContent">
        <div class="cart-layout">
            <section class="cart-panel">
                <h2>Shopping Items (<span id="cartItemsCount">0</span>)</h2>
                <div id="cartItems"></div>
            </section>

            <aside class="summary-panel">
                <h2>Order Summary</h2>
                <div class="summary-line"><span>Subtotal</span><strong id="subtotal">₹0</strong></div>
                <div class="summary-line"><span>Shipping</span><strong id="shipping">₹0</strong></div>
                <div class="summary-line total"><span>Grand Total</span><strong id="grandTotal">₹0</strong></div>
                <div class="shipping-note" id="shippingNote">Free delivery on orders above ₹999.</div>
                <button class="checkout-button"
                        type="button"
                        onclick="window.location.href='{{ route('checkout') }}'">
                    Proceed to Checkout →
                </button>
                <a class="continue-link" href="{{ url('/#products') }}">← Continue Shopping</a>
            </aside>
        </div>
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
                <span class="brand-type">
                    <strong>SABHORA</strong>
                    <small>M A R T</small>
                </span>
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
const cartItems = document.getElementById('cartItems');
const toast = document.getElementById('toast');
let toastTimer;

function money(amount) {
    return '₹' + Number(amount).toLocaleString('en-IN');
}

function notify(message) {
    toast.textContent = message;
    toast.classList.add('is-visible');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove('is-visible'), 2600);
}

function readCart() {
    try {
        return JSON.parse(localStorage.getItem('sabhora_cart') || '{}');
    } catch {
        return {};
    }
}

function saveCart(cart) {
    localStorage.setItem('sabhora_cart', JSON.stringify(cart));
    renderCart();
}

function renderCart() {
    const cart = readCart();
    const productList = Object.values(products);
    let subtotal = 0;
    let totalQuantity = 0;
    let html = '';

    Object.entries(cart).forEach(([name, item]) => {
        const product = productList.find(p => p.name === name);
        if (!product || !item.quantity || item.quantity < 1) return;

        const quantity = Number(item.quantity);
        const price = Number(product.price);
        const total = price * quantity;

        subtotal += total;
        totalQuantity += quantity;

        html += `
            <article class="cart-item">
                <img src="/images/${product.image}" alt="${product.name}">
                <div>
                    <h3>${product.name}</h3>
                    <p class="category">${product.category}</p>
                    <span class="price">${money(price)}</span>
                    <del>${money(product.old)}</del>
                    <div class="cart-controls">
                        <button type="button" onclick="changeQuantity('${product.name}', -1)">−</button>
                        <span>${quantity}</span>
                        <button type="button" onclick="changeQuantity('${product.name}', 1)">+</button>
                    </div>
                    <button class="remove-item" type="button" onclick="removeItem('${product.name}')">Remove</button>
                </div>
                <strong class="item-total">${money(total)}</strong>
            </article>
        `;
    });

    document.getElementById('cartItemsCount').textContent = totalQuantity;
    document.getElementById('cartCount').textContent = totalQuantity;
    document.getElementById('subtotal').textContent = money(subtotal);

    const shipping = subtotal === 0 || subtotal >= 999 ? 0 : 99;
    document.getElementById('shipping').textContent = shipping === 0 ? 'FREE' : money(shipping);
    document.getElementById('grandTotal').textContent = money(subtotal + shipping);

    document.getElementById('shippingNote').textContent =
        subtotal >= 999 ? 'Congratulations! Your order qualifies for free delivery.' :
        subtotal > 0 ? `Add ${money(999 - subtotal)} more for free delivery.` :
        'Free delivery on orders above ₹999.';

    if (totalQuantity === 0) {
        document.getElementById('cartContent').innerHTML = `
            <div class="cart-panel empty-cart">
                <div class="empty-icon">🛍️</div>
                <h2>Your cart is empty</h2>
                <p>Looks like you haven't added anything to your cart yet.</p>
                <a href="{{ url('/#products') }}">Start Shopping</a>
            </div>
        `;
    } else {
        cartItems.innerHTML = html;
    }
}

function changeQuantity(name, change) {
    const cart = readCart();
    if (!cart[name]) return;

    cart[name].quantity = Math.max(0, Number(cart[name].quantity) + change);

    if (cart[name].quantity === 0) delete cart[name];

    saveCart(cart);
    notify('Cart updated successfully.');
}

function removeItem(name) {
    const cart = readCart();
    delete cart[name];
    saveCart(cart);
    notify('Product removed from your cart.');
}

document.querySelector('[data-cart-current]')?.addEventListener('click', () => {
    notify('You are already viewing your cart.');
});

window.addEventListener('pageshow', renderCart);
renderCart();
</script>

</body>
</html>
