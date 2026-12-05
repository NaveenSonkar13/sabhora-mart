<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#06432f">
    <meta name="description" content="Shop everyday essentials across fashion, electronics, home and living at SABHORA MART.">
    <title>SABHORA MART — Everyday Essentials, Better Choices</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="announcement-bar">
        <div class="announcement-inner">
            <span class="announcement-spacer" aria-hidden="true"></span>
            <div class="announcement-items">
                <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h12v10H3zM15 10h3l3 3v4h-6z"/><circle cx="7" cy="19" r="1.8"/><circle cx="18" cy="19" r="1.8"/></svg>Free Delivery on Orders Above ₹999</span>
                <i></i>
                <span>Easy Returns</span>
                <i></i>
                <span>Secure Payments</span>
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

            <form class="search-box" id="searchForm" role="search">
                <input id="productSearch" type="search" placeholder="Search for products, brands and more..." autocomplete="off" aria-label="Search products">
                <button type="submit" aria-label="Search"><svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="7.2"/><path d="m16.2 16.2 5 5"/></svg></button>
            </form>

            <div class="header-actions">
                <button class="header-action wishlist-shortcut" type="button" data-scroll-wishlist aria-label="Wishlist">
                    <span class="action-icon"><svg viewBox="0 0 24 24"><path d="M20.8 8.8c0 5.1-8.8 10.2-8.8 10.2S3.2 13.9 3.2 8.8A4.7 4.7 0 0 1 12 6.2a4.7 4.7 0 0 1 8.8 2.6Z"/></svg><b id="wishlistCount">0</b></span>
                    <span>Wishlist</span>
                </button>
                <button class="header-action" type="button" data-toast="Account sign-in will be available in the next release." aria-label="Account">
                    <span class="action-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="7.5" r="4"/><path d="M4 21c.5-4.4 3.4-6.7 8-6.7s7.5 2.3 8 6.7"/></svg></span>
                    <span>Account</span>
                </button>
                <button class="header-action" type="button" data-scroll-cart aria-label="Shopping cart">
                    <span class="action-icon"><svg viewBox="0 0 24 24"><path d="M2.5 3h2.6l2.3 12.1a2 2 0 0 0 2 1.6h9.2a2 2 0 0 0 1.9-1.5L22 7H6"/><circle cx="9.5" cy="20" r="1.3"/><circle cx="18" cy="20" r="1.3"/></svg><b id="cartCount">0</b></span>
                    <span>Cart</span>
                </button>
            </div>
        </div>

        <nav class="main-nav" aria-label="Main navigation">
            <div class="nav-inner page-shell">
                <a class="category-menu" href="#categories"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>Categories</a>
                <div class="nav-links">
                    <a class="active" href="{{ url('/') }}">Home</a>
                    <a href="#products" data-nav-filter="all">Shop</a>
                    <a href="#products" data-nav-filter="Fashion">Men</a>
                    <a href="#products" data-nav-filter="Fashion">Women</a>
                    <a href="#products" data-nav-filter="Home & Living">Home &amp; Living</a>
                    <a href="#products" data-nav-filter="Electronics">Electronics</a>
                </div>
                <a class="deals-link" href="#products" data-nav-filter="all"><span>🔥</span> Deals &amp; Offers</a>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero page-shell" aria-label="Featured collection">
            <div class="hero-copy" id="heroCopy">
                <p class="eyebrow" id="heroEyebrow">NEW ARRIVALS</p>
                <h1 id="heroTitle">Everyday Essentials<br>for a Better You</h1>
                <p class="hero-description" id="heroDescription">Discover quality products for Fashion, Home,<br class="desktop-break"> Gadgets and more — all in one place.</p>
                <div class="hero-buttons">
                    <a href="#products" class="button button-primary">Shop Now <span>→</span></a>
                    <a href="#categories" class="button button-outline">Explore Collection</a>
                </div>
                <div class="hero-perks">
                    <div><svg viewBox="0 0 28 28"><path d="M2 7h15v14H2zM17 11h5l4 4v6h-9z"/><circle cx="7" cy="23" r="2"/><circle cx="21" cy="23" r="2"/></svg><span><strong>Fast Delivery</strong><small>Across India</small></span></div>
                    <div><svg viewBox="0 0 28 28"><path d="M5 9h17l-4-4M23 19H6l4 4"/><path d="M22 9a9 9 0 0 1 1 10M6 19A9 9 0 0 1 5 9"/></svg><span><strong>Easy Returns</strong><small>7-Day Policy</small></span></div>
                    <div><svg viewBox="0 0 28 28"><path d="M14 2 24 6v7c0 6-4 10-10 13C8 23 4 19 4 13V6z"/></svg><span><strong>Secure Payment</strong><small>100% Safe &amp; Secure</small></span></div>
                </div>
            </div>
            <div class="hero-art">
                <img src="{{ asset('images/hero-products.jpg') }}" alt="Everyday lifestyle products">
            </div>
            <button class="hero-arrow hero-prev" type="button" aria-label="Previous banner" data-hero-step="-1">‹</button>
            <button class="hero-arrow hero-next" type="button" aria-label="Next banner" data-hero-step="1">›</button>
            <div class="hero-dots" aria-label="Banner selection">
                <button class="is-active" type="button" aria-label="Banner 1" data-hero-dot="0"></button>
                <button type="button" aria-label="Banner 2" data-hero-dot="1"></button>
                <button type="button" aria-label="Banner 3" data-hero-dot="2"></button>
            </div>
        </section>

        <section class="category-section page-shell" id="categories">
            <div class="section-heading">
                <h2>Shop by Category</h2>
                <a href="#products" data-nav-filter="all">View All Categories <span>→</span></a>
            </div>
            <div class="category-grid">
                <a href="#products" class="category-card" data-category-link="Fashion"><img src="{{ asset('images/category-men.jpg') }}" alt="Men's fashion"><span>Men’s Fashion</span></a>
                <a href="#products" class="category-card" data-category-link="Fashion"><img src="{{ asset('images/category-women.jpg') }}" alt="Women's fashion"><span>Women’s Fashion</span></a>
                <a href="#products" class="category-card" data-category-link="Electronics"><img src="{{ asset('images/category-electronics.jpg') }}" alt="Electronics"><span>Electronics</span></a>
                <a href="#products" class="category-card" data-category-link="Home & Living"><img src="{{ asset('images/category-home.jpg') }}" alt="Home and living"><span>Home &amp; Living</span></a>
                <a href="#products" class="category-card" data-category-link="Beauty"><img src="{{ asset('images/category-beauty.jpg') }}" alt="Beauty and care"><span>Beauty &amp; Care</span></a>
                <a href="#products" class="category-card" data-category-link="Accessories"><img src="{{ asset('images/category-accessories.jpg') }}" alt="Accessories"><span>Accessories</span></a>
            </div>
        </section>

        <section class="products-section page-shell" id="products">
            <div class="products-heading-row">
                <div class="section-heading compact"><h2>Featured Products</h2></div>
                <div class="product-filters" role="group" aria-label="Filter products">
                    <button class="filter-button is-active" type="button" data-filter="all">All</button>
                    <button class="filter-button" type="button" data-filter="Fashion">Fashion</button>
                    <button class="filter-button" type="button" data-filter="Electronics">Electronics</button>
                    <button class="filter-button" type="button" data-filter="Home & Living">Home &amp; Living</button>
                </div>
            </div>

            <div class="product-grid" id="productGrid">
                @php
                    $products = [
                        ['name' => 'Classic White Sneakers', 'category' => 'Fashion', 'price' => 1799, 'old' => 2499, 'discount' => '28% OFF', 'image' => 'product-sneakers.jpg', 'tag' => 'BESTSELLER'],
                        ['name' => 'Wireless Headphones', 'category' => 'Electronics', 'price' => 2999, 'old' => 4499, 'discount' => '33% OFF', 'image' => 'product-headphones.jpg', 'tag' => 'POPULAR'],
                        ['name' => 'Smartwatch Pro', 'category' => 'Electronics', 'price' => 3499, 'old' => 5999, 'discount' => '42% OFF', 'image' => 'product-watch.jpg', 'tag' => 'TRENDING'],
                        ['name' => 'Premium Perfume (100ml)', 'category' => 'Beauty', 'price' => 999, 'old' => 1499, 'discount' => '33% OFF', 'image' => 'product-perfume.jpg', 'tag' => 'NEW'],
                        ['name' => 'Everyday Cotton Shirt', 'category' => 'Fashion', 'price' => 1199, 'old' => 1699, 'discount' => '29% OFF', 'image' => 'category-men.jpg', 'tag' => ''],
                        ['name' => 'Classic Mini Handbag', 'category' => 'Fashion', 'price' => 1899, 'old' => 2499, 'discount' => '24% OFF', 'image' => 'category-women.jpg', 'tag' => ''],
                        ['name' => 'Indoor Green Plant', 'category' => 'Home & Living', 'price' => 599, 'old' => 799, 'discount' => '25% OFF', 'image' => 'category-home.jpg', 'tag' => ''],
                        ['name' => 'Everyday Sunglasses', 'category' => 'Accessories', 'price' => 899, 'old' => 1299, 'discount' => '31% OFF', 'image' => 'category-accessories.jpg', 'tag' => ''],
                    ];
                @endphp
                @foreach ($products as $index => $product)
                    <article class="product-card" data-category="{{ $product['category'] }}" data-name="{{ strtolower($product['name']) }}">
                        <div class="product-image-wrap">
                            @if ($product['tag']) <span class="product-tag">{{ $product['tag'] }}</span> @endif
                            <button class="wishlist-button" type="button" aria-label="Add {{ $product['name'] }} to wishlist" aria-pressed="false"><svg viewBox="0 0 24 24"><path d="M20.8 8.8c0 5.1-8.8 10.2-8.8 10.2S3.2 13.9 3.2 8.8A4.7 4.7 0 0 1 12 6.2a4.7 4.7 0 0 1 8.8 2.6Z"/></svg></button>
                            <img src="{{ asset('images/' . $product['image']) }}" alt="{{ $product['name'] }}" loading="lazy">
                        </div>
                        <div class="product-info">
                            <p class="product-category">{{ $product['category'] }}</p>
                            <h3>{{ $product['name'] }}</h3>
                            <div class="product-pricing"><strong>₹{{ number_format($product['price']) }}</strong><del>₹{{ number_format($product['old']) }}</del><span>{{ $product['discount'] }}</span></div>
                            <button class="add-to-cart" type="button" data-product="{{ $product['name'] }}" data-price="{{ $product['price'] }}"><svg viewBox="0 0 24 24"><path d="M2.5 3h2.6l2.3 12.1a2 2 0 0 0 2 1.6h9.2a2 2 0 0 0 1.9-1.5L22 7H6"/><circle cx="9.5" cy="20" r="1.3"/><circle cx="18" cy="20" r="1.3"/></svg>Add to Cart</button>
                        </div>
                    </article>
                @endforeach
            </div>
            <p class="no-results" id="noResults" hidden>No products found. Try another search.</p>
            <div class="view-all-wrap"><button class="button button-outline view-all-button" type="button" data-show-all>Explore All Products <span>→</span></button></div>
        </section>

        <section class="service-strip page-shell" aria-label="Shopping benefits">
            <div><span class="service-icon">✦</span><span><strong>Quality You Can Trust</strong><small>Carefully selected products</small></span></div>
            <div><span class="service-icon">↗</span><span><strong>Great Value</strong><small>Everyday prices, better choices</small></span></div>
            <div><span class="service-icon">♧</span><span><strong>Customer First</strong><small>Here when you need us</small></span></div>
        </section>

        <section class="newsletter-section">
            <div class="newsletter-inner page-shell">
                <div><p class="eyebrow">THE SABHORA EDIT</p><h2>Good finds. Straight to your inbox.</h2><p>Get new arrivals, handpicked picks and exclusive offers.</p></div>
                <form class="newsletter-form" id="newsletterForm"><label class="sr-only" for="newsletterEmail">Email address</label><input id="newsletterEmail" type="email" placeholder="Enter your email address" required><button type="submit">Subscribe <span>→</span></button></form>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-main page-shell">
            <div class="footer-brand-block">
                <a class="brand footer-brand" href="{{ url('/') }}"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 44 54" fill="none"><path d="M22 3C18 12 7 17 7 29c0 9 6 16 15 20 9-4 15-11 15-20C37 17 26 12 22 3Z" stroke="currentColor" stroke-width="3.2"/><path d="M22 12c-2 7-10 11-10 19 0 5 4 9 10 12 6-3 10-7 10-12 0-8-8-12-10-19Z" stroke="currentColor" stroke-width="2.5"/></svg></span><span class="brand-type"><strong>SABHORA</strong><small>M A R T</small></span></a>
                <p>Everyday essentials, thoughtfully picked. Discover a better way to shop for the things you love.</p>
            </div>
            <div class="footer-column"><h3>Shop</h3><a href="#products">All Products</a><a href="#categories">Categories</a><a href="#products">New Arrivals</a><a href="#products">Best Sellers</a></div>
            <div class="footer-column"><h3>Help</h3><a href="#footer">Contact Us</a><a href="#footer">Shipping &amp; Delivery</a><a href="#footer">Returns &amp; Refunds</a><a href="#footer">FAQs</a></div>
            <div class="footer-column"><h3>Information</h3><a href="#footer">About SABHORA</a><a href="#footer">Privacy Policy</a><a href="#footer">Terms &amp; Conditions</a><a href="#footer">Track Your Order</a></div>
        </div>
        <div class="footer-bottom page-shell" id="footer"><span>© {{ date('Y') }} SABHORA MART. All rights reserved.</span><span>Made for better everyday shopping.</span><span class="payment-note">UPI&nbsp; · &nbsp;Cards&nbsp; · &nbsp;Net Banking</span></div>
    </footer>

    <div class="toast" id="toast" role="status" aria-live="polite"></div>
</body>
</html>
