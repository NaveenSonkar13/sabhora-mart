const toast = document.getElementById('toast');
let toastTimer;
let cartCount = 0;
let wishlistCount = 0;
let activeFilter = 'all';

function notify(message) {
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add('is-visible');
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => toast.classList.remove('is-visible'), 2600);
}

function filterProducts(filter = activeFilter, search = '') {
    activeFilter = filter;
    const query = search.trim().toLowerCase();
    const cards = [...document.querySelectorAll('.product-card')];
    let visible = 0;

    cards.forEach((card) => {
        const category = card.dataset.category || '';
        const name = card.dataset.name || '';
        const matchesFilter = filter === 'all' || category === filter;
        const matchesSearch = !query || name.includes(query) || category.toLowerCase().includes(query);
        const show = matchesFilter && matchesSearch;
        card.hidden = !show;
        if (show) visible += 1;
    });

    document.querySelectorAll('[data-filter]').forEach((button) => {
        button.classList.toggle('is-active', button.dataset.filter === filter);
    });

    const noResults = document.getElementById('noResults');
    if (noResults) noResults.hidden = visible !== 0;
}

document.querySelectorAll('[data-filter]').forEach((button) => {
    button.addEventListener('click', () => {
        const search = document.getElementById('productSearch');
        if (search) search.value = '';
        filterProducts(button.dataset.filter || 'all', '');
    });
});

document.querySelectorAll('[data-nav-filter]').forEach((link) => {
    link.addEventListener('click', () => {
        filterProducts(link.dataset.navFilter || 'all', '');
    });
});

document.querySelectorAll('[data-category-link]').forEach((link) => {
    link.addEventListener('click', () => {
        filterProducts(link.dataset.categoryLink || 'all', '');
    });
});

const searchForm = document.getElementById('searchForm');
const searchInput = document.getElementById('productSearch');
if (searchForm && searchInput) {
    searchForm.addEventListener('submit', (event) => {
        event.preventDefault();
        filterProducts('all', searchInput.value);
        document.getElementById('products')?.scrollIntoView({ behavior: 'smooth' });
    });
    searchInput.addEventListener('input', () => filterProducts('all', searchInput.value));
}


function getCart() {
    try {
        return JSON.parse(localStorage.getItem('sabhora_cart') || '{}');
    } catch {
        return {};
    }
}

function updateCartCount() {
    const cart = getCart();

    cartCount = Object.values(cart).reduce(
        (total, item) => total + Number(item.quantity || 0),
        0
    );

    const count = document.getElementById('cartCount');
    if (count) count.textContent = String(cartCount);
}

function getWishlist() {
    try {
        return JSON.parse(localStorage.getItem('sabhora_wishlist') || '[]');
    } catch {
        return [];
    }
}

function updateWishlistCount() {
    const wishlist = getWishlist();

    wishlistCount = wishlist.length;

    const count = document.getElementById('wishlistCount');
    if (count) count.textContent = String(wishlistCount);

    document.querySelectorAll('.wishlist-button').forEach((button) => {
        const name = button.closest('.product-card')?.dataset.name;
        const saved = wishlist.includes(name);

        button.setAttribute('aria-pressed', String(saved));
    });
}
document.querySelectorAll('.add-to-cart').forEach((button) => {
    button.addEventListener('click', () => {
        const name = button.dataset.product;
        const price = Number(button.dataset.price);

        const cart = getCart();

        if (!cart[name]) {
            cart[name] = {
                price: price,
                quantity: 0
            };
        }

        cart[name].quantity += 1;

        localStorage.setItem('sabhora_cart', JSON.stringify(cart));

        updateCartCount();

        notify(`${name} added to your cart.`);
    });
});

updateCartCount();

window.addEventListener('storage', updateCartCount);



document.querySelectorAll('.wishlist-button').forEach((button) => {
    button.addEventListener('click', () => {
        const card = button.closest('.product-card');
        const name = card?.dataset.name;

        if (!name) return;

        const wishlist = getWishlist();
        const index = wishlist.indexOf(name);

        if (index === -1) {
            wishlist.push(name);
            notify('Added to your wishlist.');
        } else {
            wishlist.splice(index, 1);
            notify('Removed from your wishlist.');
        }

        localStorage.setItem('sabhora_wishlist', JSON.stringify(wishlist));
        updateWishlistCount();
    });
});

updateWishlistCount();

window.addEventListener('storage', updateWishlistCount);
window.addEventListener('pageshow', updateWishlistCount);


document.querySelectorAll('[data-toast]').forEach((button) => {
    button.addEventListener('click', () => notify(button.dataset.toast));
});

document.querySelector('[data-scroll-cart]')?.addEventListener('click', () => {
    window.location.href = '/cart';
});

document.querySelector('[data-scroll-wishlist]')?.addEventListener('click', () => {
    window.location.href = '/wishlist';
});

document.querySelector('[data-show-all]')?.addEventListener('click', () => {
    if (searchInput) searchInput.value = '';
    filterProducts('all', '');
    document.getElementById('products')?.scrollIntoView({ behavior: 'smooth' });
});

const heroSlides = [
    { eyebrow: 'NEW ARRIVALS', title: 'Everyday Essentials<br>for a Better You', description: 'Discover quality products for Fashion, Home,<br class="desktop-break"> Gadgets and more — all in one place.' },
    { eyebrow: 'CURATED FOR YOU', title: 'Little Upgrades.<br>Better Everyday.', description: 'Find the pieces that make daily living feel<br class="desktop-break"> simpler, smarter and more enjoyable.' },
    { eyebrow: 'SMARTER SHOPPING', title: 'More to Love.<br>All in One Place.', description: 'Explore thoughtful picks across style, tech<br class="desktop-break"> and home — at prices you will love.' },
];
let currentSlide = 0;
function showHeroSlide(index) {
    currentSlide = (index + heroSlides.length) % heroSlides.length;
    const slide = heroSlides[currentSlide];
    const eyebrow = document.getElementById('heroEyebrow');
    const title = document.getElementById('heroTitle');
    const description = document.getElementById('heroDescription');
    if (eyebrow) eyebrow.textContent = slide.eyebrow;
    if (title) title.innerHTML = slide.title;
    if (description) description.innerHTML = slide.description;
    document.querySelectorAll('[data-hero-dot]').forEach((dot, i) => dot.classList.toggle('is-active', i === currentSlide));
}
document.querySelectorAll('[data-hero-step]').forEach((button) => button.addEventListener('click', () => showHeroSlide(currentSlide + Number(button.dataset.heroStep))));
document.querySelectorAll('[data-hero-dot]').forEach((button) => button.addEventListener('click', () => showHeroSlide(Number(button.dataset.heroDot))));

const newsletterForm = document.getElementById('newsletterForm');
newsletterForm?.addEventListener('submit', (event) => {
    event.preventDefault();
    const email = document.getElementById('newsletterEmail');
    if (email && email.checkValidity()) {
        notify('Thanks for subscribing to the SABHORA edit!');
        newsletterForm.reset();
    }
});
