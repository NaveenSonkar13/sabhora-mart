
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product['name'] }} | SABHORA MART</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .detail-page{max-width:1200px;margin:55px auto;padding:0 24px}
        .detail-grid{display:grid;grid-template-columns:1.1fr 1fr;gap:65px;align-items:start}
        .detail-image{
                position:relative;
                background:#f3eee8;
                border-radius:18px;
                overflow:hidden;
            }

            .detail-image img{
                width:100%;
                height:520px;
                object-fit:contain;
                padding:20px;
                box-sizing:border-box;
                display:block;
            }

            .detail-image .product-tag{
                position:absolute;
                top:18px;
                left:18px;
                z-index:2;
            }
        .detail-category{color:#777;font-size:12px;text-transform:uppercase;letter-spacing:2px}
        .detail-title{font:600 42px Georgia,serif;color:#202a24;margin:12px 0}
        .detail-price{font-size:27px;font-weight:750;margin:20px 0}
        .detail-price del{font-size:16px;color:#999;font-weight:400;margin-left:10px}
        .detail-discount{background:#ffe5e1;color:#d94b3e;padding:5px 9px;border-radius:5px;font-size:12px;margin-left:10px}
        .detail-description{color:#646a65;line-height:1.8;margin:22px 0}
        .quantity{display:flex;align-items:center;gap:18px;margin:25px 0}
        .quantity button{width:38px;height:38px;border:1px solid #ddd;border-radius:8px;background:white;font-size:20px}
        .quantity input{width:45px;text-align:center;border:0;font-size:17px}
        .detail-add{width:100%;background:#064b37;color:white;border:0;border-radius:10px;padding:16px;font-weight:700;cursor:pointer}
        .detail-benefits{margin-top:28px;padding:20px;background:#f7f7f4;border-radius:12px;line-height:2.2;font-size:13px}
        .back-link{display:inline-block;margin-bottom:25px;color:#07543d;text-decoration:none;font-weight:600}
        @media(max-width:760px){.detail-grid{grid-template-columns:1fr;gap:25px}.detail-image img{height:340px}.detail-title{font-size:32px}.detail-page{margin:25px auto}}
    </style>
</head>
<body>



    <div class="announcement-bar">
        <div class="announcement-inner">
            <span class="announcement-spacer" aria-hidden="true"></span>
            <div class="announcement-items">
                <span>🚚 Free Delivery on Orders Above ₹999</span>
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

            <form class="search-box" action="{{ url('/') }}" method="GET" role="search">
                <input type="search" name="search" placeholder="Search for products, brands and more..." aria-label="Search products">
                <button type="submit" aria-label="Search">
                    <svg viewBox="0 0 24 24">
                        <circle cx="10.8" cy="10.8" r="7.2"/>
                        <path d="m16.2 16.2 5 5"/>
                    </svg>
                </button>
            </form>

            <div class="header-actions">
                <a class="header-action" href="{{ url('/#products') }}">
                    <span class="action-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M20.8 8.8c0 5.1-8.8 10.2-8.8 10.2S3.2 13.9 3.2 8.8A4.7 4.7 0 0 1 12 6.2a4.7 4.7 0 0 1 8.8 2.6Z"/>
                        </svg>
                    </span>
                    <span>Wishlist</span>
                </a>

                <button class="header-action" type="button" data-toast="Account sign-in will be available in the next release.">
                    <span class="action-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="7.5" r="4"/>
                            <path d="M4 21c.5-4.4 3.4-6.7 8-6.7s7.5 2.3 8 6.7"/>
                        </svg>
                    </span>
                    <span>Account</span>
                </button>

                <a class="header-action" href="{{ url('/#products') }}">
                    <span class="action-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M2.5 3h2.6l2.3 12.1a2 2 0 0 0 2 1.6h9.2a2 2 0 0 0 1.9-1.5L22 7H6"/>
                            <circle cx="9.5" cy="20" r="1.3"/>
                            <circle cx="18" cy="20" r="1.3"/>
                        </svg>
                    </span>
                    <span>Cart</span>
                </a>
            </div>
        </div>

        <nav class="main-nav" aria-label="Main navigation">
            <div class="nav-inner page-shell">
                <a class="category-menu" href="{{ url('/#categories') }}">☰ Categories</a>

                <div class="nav-links">
                    <a href="{{ url('/') }}">Home</a>
                    <a href="{{ url('/#products') }}">Shop</a>
                    <a href="{{ url('/#products') }}">Men</a>
                    <a href="{{ url('/#products') }}">Women</a>
                    <a href="{{ url('/#categories') }}">Home &amp; Living</a>
                    <a href="{{ url('/#products') }}">Electronics</a>
                </div>

                <a class="deals-link" href="{{ url('/#products') }}">🔥 Deals &amp; Offers</a>
            </div>
        </nav>
    </header>


<div class="detail-page">

    <a href="{{ url('/#products') }}" class="back-link">← Back to Shopping</a>

    <div class="detail-grid">

        <div class="detail-image">

            @if($product['tag'])
                <span class="product-tag">{{ $product['tag'] }}</span>
            @endif

            <img
                src="{{ asset('images/' . $product['image']) }}"
                alt="{{ $product['name'] }}"
            >

        </div>

        <div class="detail-info">

            <p class="detail-category">{{ $product['category'] }}</p>

            <h1 class="detail-title">{{ $product['name'] }}</h1>

            

            <div class="detail-price">
                ₹{{ number_format($product['price']) }}
                <del>₹{{ number_format($product['old']) }}</del>
                <span class="detail-discount">{{ $product['discount'] }}</span>
            </div>

            <p class="detail-description">
                {{ $product['description'] }}
            </p>

            <div class="quantity">
                <strong>Quantity:</strong>
                <button type="button" id="minus">−</button>
                <input type="number" id="quantity" value="1" min="1" max="10" readonly>
                <button type="button" id="plus">+</button>
            </div>

            <button
                class="detail-add"
                type="button"
                id="addProduct"
                data-product="{{ $product['name'] }}"
                data-price="{{ $product['price'] }}"
            >
                Add to Cart — ₹{{ number_format($product['price']) }}
            </button>

            <div class="detail-benefits">
                🚚 Free delivery on orders above ₹999<br>
                ↩ Easy 7-day returns<br>
                🔒 Secure shopping experience
            </div>

        </div>

    </div>

</div>

<script>
    const quantity = document.getElementById('quantity');

    document.getElementById('minus').addEventListener('click', () => {
        quantity.value = Math.max(1, Number(quantity.value) - 1);
    });

    document.getElementById('plus').addEventListener('click', () => {
        quantity.value = Math.min(10, Number(quantity.value) + 1);
    });

    document.getElementById('addProduct').addEventListener('click', () => {
        const button = document.getElementById('addProduct');
        const name = button.dataset.product;
        const price = Number(button.dataset.price);
        const qty = Number(quantity.value);

        let cart = JSON.parse(localStorage.getItem('sabhora_cart') || '{}');

        if (!cart[name]) {
            cart[name] = { price: price, quantity: 0 };
        }

        cart[name].quantity += qty;

        localStorage.setItem('sabhora_cart', JSON.stringify(cart));

        button.textContent = '✓ Added to Cart';
    });
</script>

</body>
</html>
