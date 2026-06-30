<script setup>
const year = new Date().getFullYear()
</script>

<template>
  <footer class="footer">

    <!-- ── Top section ── -->
    <div class="container footer-top">

      <!-- Brand -->
      <div class="footer-brand">
        <RouterLink to="/" class="footer-logo">🛒 ShopZone</RouterLink>
        <p class="footer-desc">
          Your one-stop shop for quality products at unbeatable prices.
          Shop with confidence and get fast delivery to your door.
        </p>
        <div class="social-links">
          <a href="#" class="social-link" aria-label="Facebook">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
          </a>
          <a href="#" class="social-link" aria-label="Twitter">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
          </a>
          <a href="#" class="social-link" aria-label="Instagram">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg>
          </a>
          <a href="#" class="social-link" aria-label="YouTube">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
          </a>
        </div>
      </div>

      <!-- Shop -->
      <div class="footer-col">
        <h4>Shop</h4>
        <ul>
          <li><RouterLink to="/products">All Products</RouterLink></li>
          <li><RouterLink to="/products?category_id=1">Electronics</RouterLink></li>
          <li><RouterLink to="/products?category_id=2">Clothing</RouterLink></li>
          <li><RouterLink to="/products?category_id=3">Home & Living</RouterLink></li>
          <li><RouterLink to="/products?category_id=4">Books</RouterLink></li>
          <li><RouterLink to="/products?category_id=5">Sports</RouterLink></li>
        </ul>
      </div>

      <!-- Account -->
      <div class="footer-col">
        <h4>Account</h4>
        <ul>
          <li><RouterLink to="/login">Login</RouterLink></li>
          <li><RouterLink to="/register">Register</RouterLink></li>
          <li><RouterLink to="/profile">My Profile</RouterLink></li>
          <li><RouterLink to="/orders">My Orders</RouterLink></li>
          <li><RouterLink to="/wishlist">Wishlist</RouterLink></li>
          <li><RouterLink to="/cart">Cart</RouterLink></li>
        </ul>
      </div>

      <!-- Support -->
      <div class="footer-col">
        <h4>Support</h4>
        <ul>
          <li><RouterLink to="/about">About Us</RouterLink></li>
          <li><RouterLink to="/contact">Contact Us</RouterLink></li>
          <li><a href="#">Help Center</a></li>
          <li><a href="#">Track Order</a></li>
          <li><a href="#">Returns & Refunds</a></li>
          <li><a href="#">FAQs</a></li>
        </ul>
      </div>

      <!-- Newsletter -->
      <div class="footer-newsletter">
        <h4>Stay Updated</h4>
        <p>Subscribe to get exclusive deals and new product alerts.</p>
        <form class="newsletter-form" @submit.prevent>
          <input type="email" placeholder="Enter your email" class="newsletter-input" />
          <button type="submit" class="newsletter-btn">Subscribe</button>
        </form>
        <div class="trust-badges">
          <div class="badge-item">
            <span class="badge-icon">🔒</span>
            <span>Secure Payments</span>
          </div>
          <div class="badge-item">
            <span class="badge-icon">🚚</span>
            <span>Fast Delivery</span>
          </div>
          <div class="badge-item">
            <span class="badge-icon">↩️</span>
            <span>Easy Returns</span>
          </div>
        </div>
      </div>

    </div>

    <!-- ── Bottom bar ── -->
    <div class="footer-bottom">
      <div class="container footer-bottom-inner">
        <p>© {{ year }} ShopZone. All rights reserved.</p>
        <div class="footer-legal">
          <a href="#">Privacy Policy</a>
          <a href="#">Terms of Service</a>
          <a href="#">Cookie Policy</a>
        </div>
        <div class="payment-icons">
          <span class="pay-icon">💳</span>
          <span class="pay-icon">🏦</span>
          <span class="pay-icon">📱</span>
        </div>
      </div>
    </div>

  </footer>
</template>

<style scoped>
.footer {
  background: var(--primary);
  color: rgba(255,255,255,.75);
  margin-top: 4rem;
}

/* ── Top ────────────────────────────────────────────────────── */
.footer-top {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1fr 2fr;
  gap: 3rem;
  padding: 4rem 1.5rem 3rem;
}

@media (max-width: 1100px) {
  .footer-top { grid-template-columns: 1fr 1fr 1fr; }
  .footer-brand, .footer-newsletter { grid-column: span 3; }
}
@media (max-width: 640px) {
  .footer-top { grid-template-columns: 1fr 1fr; gap: 2rem; padding: 2.5rem 1.25rem; }
  .footer-brand, .footer-newsletter { grid-column: span 2; }
}

/* Brand */
.footer-logo {
  font-size: 1.4rem; font-weight: 800; color: #fff;
  display: inline-flex; align-items: center; gap: .4rem;
  margin-bottom: 1rem;
}
.footer-desc {
  font-size: .88rem; line-height: 1.7; color: rgba(255,255,255,.6);
  margin-bottom: 1.5rem; max-width: 280px;
}

.social-links { display: flex; gap: .6rem; }
.social-link {
  width: 36px; height: 36px; border-radius: 8px;
  background: rgba(255,255,255,.1); color: rgba(255,255,255,.75);
  display: flex; align-items: center; justify-content: center;
  transition: all .2s;
}
.social-link:hover { background: var(--accent); color: #fff; transform: translateY(-2px); }

/* Columns */
.footer-col h4 {
  font-size: .95rem; font-weight: 700; color: #fff;
  margin-bottom: 1.25rem; letter-spacing: .3px;
}
.footer-col ul { list-style: none; display: flex; flex-direction: column; gap: .6rem; }
.footer-col li a {
  font-size: .88rem; color: rgba(255,255,255,.6);
  transition: color .2s; display: inline-block;
}
.footer-col li a:hover { color: #fff; padding-left: 4px; }

/* Newsletter */
.footer-newsletter h4 {
  font-size: .95rem; font-weight: 700; color: #fff;
  margin-bottom: .6rem; letter-spacing: .3px;
}
.footer-newsletter > p {
  font-size: .85rem; color: rgba(255,255,255,.6);
  margin-bottom: 1rem; line-height: 1.5;
}

.newsletter-form { display: flex; gap: .5rem; margin-bottom: 1.5rem; }
.newsletter-input {
  flex: 1; padding: .6rem 1rem;
  border: 1.5px solid rgba(255,255,255,.15); border-radius: 6px;
  background: rgba(255,255,255,.08); color: #fff; font-size: .88rem;
  transition: border-color .2s;
}
.newsletter-input::placeholder { color: rgba(255,255,255,.35); }
.newsletter-input:focus { outline: none; border-color: var(--accent); }
.newsletter-btn {
  padding: .6rem 1.1rem; background: var(--accent); color: #fff;
  border: none; border-radius: 6px; font-size: .88rem; font-weight: 600;
  cursor: pointer; transition: background .2s; white-space: nowrap;
}
.newsletter-btn:hover { background: var(--primary-light); }

.trust-badges { display: flex; flex-direction: column; gap: .5rem; }
.badge-item {
  display: flex; align-items: center; gap: .5rem;
  font-size: .82rem; color: rgba(255,255,255,.6);
}
.badge-icon { font-size: 1rem; }

/* ── Bottom bar ─────────────────────────────────────────────── */
.footer-bottom {
  border-top: 1px solid rgba(255,255,255,.1);
  padding: 1.25rem 0;
}
.footer-bottom-inner {
  display: flex; align-items: center; justify-content: space-between;
  flex-wrap: wrap; gap: .75rem;
}
.footer-bottom p { font-size: .82rem; color: rgba(255,255,255,.45); }
.footer-legal { display: flex; gap: 1.5rem; }
.footer-legal a { font-size: .82rem; color: rgba(255,255,255,.45); transition: color .2s; }
.footer-legal a:hover { color: #fff; }
.payment-icons { display: flex; gap: .5rem; }
.pay-icon { font-size: 1.3rem; opacity: .6; }
</style>
