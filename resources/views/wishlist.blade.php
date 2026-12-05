
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist | SABHORA MART</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .wishlist-page{max-width:1200px;margin:45px auto;padding:0 24px}
        .wishlist-heading{font:600 36px Georgia,serif;color:#202a24;margin-bottom:8px}
        .wishlist-subtitle{color:#777;font-size:13px;margin-bottom:30px}
        .wishlist-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:20px}
        .wish-card{border:1px solid #e9e9e4;border-radius:15px;overflow:hidden;background:#fff;position:relative}
        .wish-card img{width:100%;height:205px;object-fit:contain;background:#f5f2ed;padding:12px;display:block}
        .wish-info{padding:15px}
        .wish-category{font-size:10px;color:#888;text-transform:uppercase;letter-spacing:1px}
        .wish-name{font-size:14px;color:#26352d;margin:6px 0 10px}
        .wish-price{font-weight:750;color:#164b37;font-size:15px}
        .wish-price del{font-size:11px;color:#999;font-weight:400;margin-left:6px}
        .wish-actions{display:flex;gap:8px;margin-top:15px}
        .wish-add{flex:1;background:#07513a;color:white;border:0;border-radius:7px;padding:11px 5px;font-size:11px;font-weight:700;cursor:pointer}
        .wish-remove{background:#fff0f1;color:#d3424d;border:0;border-radius:7px;padding:0 12px;cursor:pointer;font-size:12px}
        .wish-empty{text-align:center;padding:65px 20px;background:#fff;border:1px solid #e9e9e4;border-radius:14px}
        .wish-empty-icon{font-size:55px;margin-bottom:15px}
        .wish-empty h2{font:600 27px Georgia,serif;color:#23382c}
        .wish-empty p{color:#777;font-size:13px;margin:12px 0 24px}
        .wish-empty a{display:inline-block;background:#07513a;color:#fff;padding:13px 24px;border-radius:8px;text-decoration:none;font-size:13px}
        @media(max-width:900px){.wishlist-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
        @media(max-width:600px){.wishlist-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.wishlist-page{padding:0 15px;margin:28px auto}.wishlist-heading{font-size:29px}.wish-card img{height:145px}.wish-info{padding:10px}.wish-actions{gap:5px}.wish-add{font-size:10px}.wish-remove{padding:0 8px}}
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
                    <svg viewBox="0 0 24 24"><path d="M20.8 8.8c0 5.1-8.8 10.2-8.8 10.2S3.2 13.9 3.2 8.8A4.7 4.7 0 0 1 12 6.2a4.7 4.7 0 0 1 8.8 2.6Z"/></svg>
                    <b id="wishlistCount">0</b>
                </span>
                <span>Wishlist</span>
            </a>

            <button class="header-action" type="button" data-toast="Account sign-in will be available in the next release.">
                <span class="action-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="7.5" r="4"/><path d="M4 21c.5-4.4 3.4-6.7 8-6.7s7.5 2.3 8 6.7"/></svg></span>
                <span>Account</span>
            </button>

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
            <a class="category-menu" href="{{ url('/#categories') }}">
                <svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>Categories
            </a>
            <div class="nav-links">
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/#products') }}">Shop</a>
                <a class="active" href="{{ url('/wishlist') }}">Wishlist</a>
                <a href="{{ url('/#products') }}">Men</a>
                <a href="{{ url('/#products') }}">Women</a>
                <a href="{{ url('/#categories') }}">Home &amp; Living</a>
            </div>
            <a class="deals-link" href="{{ url('/#products') }}"><span>🔥</span> Deals &amp; Offers</a>
        </div>
    </nav>
</header>

<main class="wishlist-page">
    <h1 class="wishlist-heading">My Wishlist <span id="headingCount"></span></h1>
    <p class="wishlist-subtitle">Your favourite products, all in one place.</p>

    <div id="wishlistContent">
        <div class="wishlist-grid" id="wishlistGrid"></div>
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
const products = @json(array_values($products));
const content = document.getElementById('wishlistContent');
const toast = document.getElementById('toast');
let toastTimer;

function readWishlist() {
    try {
        return JSON.parse(localStorage.getItem('sabhora_wishlist') || '[]');
    } catch {
        return [];
    }
}

function readCart() {
    try {
        return JSON.parse(localStorage.getItem('sabhora_cart') || '{}');
    } catch {
        return {};
    }
}

function notify(message) {
    toast.textContent = message;
    toast.classList.add('is-visible');

    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        toast.classList.remove('is-visible');
    }, 2600);
}

function money(amount) {
    return '₹' + Number(amount).toLocaleString('en-IN');
}

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

function renderWishlist() {
    const wishlist = readWishlist();

    const savedProducts = products.filter(product =>
        wishlist.includes(product.name.toLowerCase())
    );

    document.getElementById('wishlistCount').textContent = savedProducts.length;
    document.getElementById('headingCount').textContent = `(${savedProducts.length})`;

    const cart = readCart();
    const cartCount = Object.values(cart).reduce(
        (sum, item) => sum + Number(item.quantity || 0), 0
    );

    document.getElementById('cartCount').textContent = cartCount;

    if (savedProducts.length === 0) {
        content.innerHTML = `
            <div class="wish-empty">
                <div class="wish-empty-icon">♡</div>
                <h2>Your wishlist is empty</h2>
                <p>Save your favourite products and find them here whenever you need them.</p>
                <a href="{{ url('/#products') }}">Explore Products</a>
            </div>
        `;
        return;
    }

    content.innerHTML = `
        <div class="wishlist-grid">
            ${savedProducts.map(product => `
                <article class="wish-card">

                    <a href="/products/${encodeURIComponent(product.slug)}"
                       aria-label="View ${escapeHtml(product.name)}">
                        <img
                            src="/images/${encodeURIComponent(product.image)}"
                            alt="${escapeHtml(product.name)}">
                    </a>

                    <div class="wish-info">
                        <div class="wish-category">
                            ${escapeHtml(product.category)}
                        </div>

                        <h2 class="wish-name">
                            <a href="/products/${encodeURIComponent(product.slug)}"
                               style="color:inherit;text-decoration:none;">
                                ${escapeHtml(product.name)}
                            </a>
                        </h2>

                        <div class="wish-price">
                            ${money(product.price)}
                            <del>${money(product.old)}</del>
                        </div>

                        <div class="wish-actions">
                            <button class="wish-add" type="button"
                                data-add="${escapeHtml(product.name)}">
                                Add to Cart
                            </button>

                            <button class="wish-remove" type="button"
                                data-remove="${escapeHtml(product.name.toLowerCase())}"
                                aria-label="Remove ${escapeHtml(product.name)}">
                                ✕
                            </button>
                        </div>
                    </div>
                </article>
            `).join('')}
        </div>
    `;
}

// Stable parent par click handling
content.addEventListener('click', event => {
    const removeButton = event.target.closest('[data-remove]');
    const addButton = event.target.closest('[data-add]');

    // Remove from wishlist
    if (removeButton) {
        const name = removeButton.dataset.remove;

        const wishlist = readWishlist().filter(item => item !== name);

        localStorage.setItem('sabhora_wishlist', JSON.stringify(wishlist));

        renderWishlist();
        notify('Removed from your wishlist.');
        return;
    }

    // Add to cart and remove from wishlist
    if (addButton) {
        const name = addButton.dataset.add;
        const product = products.find(item => item.name === name);

        if (!product) return;

        const cart = readCart();

        if (!cart[name]) {
            cart[name] = {
                price: Number(product.price),
                quantity: 0
            };
        }

        cart[name].quantity += 1;

        localStorage.setItem('sabhora_cart', JSON.stringify(cart));

        const wishlist = readWishlist().filter(
            item => item !== name.toLowerCase()
        );

        localStorage.setItem('sabhora_wishlist', JSON.stringify(wishlist));

        renderWishlist();
        notify(`${name} added to your cart.`);
    }
});

window.addEventListener('storage', renderWishlist);
window.addEventListener('pageshow', renderWishlist);

renderWishlist();
</script>


</body>
</html>
