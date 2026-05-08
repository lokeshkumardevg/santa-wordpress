// Slider
const slides = document.querySelectorAll('.hero-slide');
const dots = document.querySelectorAll('.slider-dot');
let current = 0, timer;

function goTo(n) {
  slides[current].classList.remove('active');
  dots[current]?.classList.remove('active');
  current = (n + slides.length) % slides.length;
  slides[current].classList.add('active');
  dots[current]?.classList.add('active');
}

function startTimer() {
  clearInterval(timer);
  timer = setInterval(() => goTo(current + 1), 5000);
}

document.getElementById('slider-next')?.addEventListener('click', () => { goTo(current + 1); startTimer(); });
document.getElementById('slider-prev')?.addEventListener('click', () => { goTo(current - 1); startTimer(); });

dots.forEach((dot, i) => dot.addEventListener('click', () => { goTo(i); startTimer(); }));

if (slides.length) startTimer();

// Search Overlay
document.getElementById('search-trigger')?.addEventListener('click', (e) => {
  e.preventDefault();
  document.getElementById('search-overlay')?.classList.add('active');
  setTimeout(() => document.getElementById('search-input')?.focus(), 300);
});

document.getElementById('search-close')?.addEventListener('click', () => {
  document.getElementById('search-overlay')?.classList.remove('active');
});

document.getElementById('search-overlay')?.addEventListener('click', (e) => {
  if (e.target === e.currentTarget) e.currentTarget.classList.remove('active');
});

document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') document.getElementById('search-overlay')?.classList.remove('active');
});

// Mobile Menu
const mobileToggle = document.getElementById('mobile-toggle');
const mobileNav = document.getElementById('mobile-nav');

mobileToggle?.addEventListener('click', () => {
  mobileNav?.classList.toggle('active');
  const icon = mobileToggle.querySelector('i');
  icon.classList.toggle('fa-bars');
  icon.classList.toggle('fa-times');
});

// CART DRAWER TOGGLES
const cartDrawer = document.getElementById('cart-drawer');
const cartOverlay = document.getElementById('cart-drawer-overlay');
const cartClose = document.getElementById('cart-drawer-close');
const cartTriggers = document.querySelectorAll('.cart-icon-wrap, .cart-wrap > a');

cartTriggers.forEach(trigger => {
  trigger.addEventListener('click', (e) => {
    e.preventDefault();
    cartDrawer?.classList.add('active');
    cartOverlay?.classList.add('active');
  });
});

[cartClose, cartOverlay].forEach(el => {
  el?.addEventListener('click', () => {
    cartDrawer?.classList.remove('active');
    cartOverlay?.classList.remove('active');
  });
});

// AJAX Add to Cart
document.querySelectorAll('.atc-btn, .quick-shop-overlay').forEach(btn => {
  btn.addEventListener('click', function (e) {
    e.preventDefault();
    const productId = this.dataset.productId;
    if (!productId) return;

    const icon = this.querySelector('i');
    const originalClass = icon ? icon.className : '';
    if (icon) { icon.className = 'fas fa-spinner fa-spin'; }

    const params = new URLSearchParams();
    params.append('action', 'sante_add_to_cart');
    params.append('product_id', productId);
    params.append('nonce', santeAjax.nonce);

    fetch(santeAjax.ajaxurl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: params.toString()
    })
    .then(data => {
      if (data.success) {
        const countElements = document.querySelectorAll('.cart-count');
        countElements.forEach(el => el.textContent = data.data.count);
        if (icon) icon.className = 'fas fa-check';
        setTimeout(() => { if (icon) icon.className = originalClass; }, 2000);
        
        // OPEN DRAWER ON SUCCESS
        document.getElementById('cart-drawer')?.classList.add('active');
        document.getElementById('cart-drawer-overlay')?.classList.add('active');
        
        // Refresh mini cart content if fragment not updated automatically
        jQuery(document.body).trigger('added_to_cart', [data.fragments, data.cart_hash]);
      } else {
        console.error('Add to cart failed:', data.data);
        if (icon) icon.className = 'fas fa-exclamation-triangle';
        setTimeout(() => { if (icon) icon.className = originalClass; }, 2000);
      }
    })
    .catch((err) => {
      console.error('Fetch error:', err);
      if (icon) icon.className = originalClass;
    });
  });
});

// Wishlist toggle (UI only, connect to plugin)
document.querySelectorAll('.wishlist-btn').forEach(btn => {
  btn.addEventListener('click', function () {
    const icon = this.querySelector('i');
    icon.classList.toggle('far');
    icon.classList.toggle('fas');
    icon.style.color = icon.classList.contains('fas') ? 'var(--gold)' : '';
  });
});

// Quantity buttons
document.querySelectorAll('.qty-btn').forEach(btn => {
  btn.addEventListener('click', function () {
    const input = this.closest('.qty-wrapper').querySelector('.qty-input');
    let val = parseInt(input.value) || 1;
    if (this.classList.contains('minus')) val = Math.max(1, val - 1);
    else val++;
    input.value = val;
  });
});

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', function (e) {
    const target = document.querySelector(this.getAttribute('href'));
    if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
  });
});
