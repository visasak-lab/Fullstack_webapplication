<script setup>
import { ref, computed } from 'vue'
import { useAuthStore } from '../stores/auth'
import { useCartStore } from '../stores/cart'
import { useRouter } from 'vue-router'

const auth = useAuthStore()
const cart = useCartStore()
const router = useRouter()
const menuOpen = ref(false)

const cartCount = computed(() => cart.items.reduce((n, i) => n + i.quantity, 0))

async function logout() {
  await auth.logout()
  menuOpen.value = false
  router.push('/')
}
</script>

<template>
  <header class="navbar">
    <div class="container nav-inner">

      <!-- Logo -->
      <RouterLink to="/" class="logo">
        <img src="/logo.jpg" alt="FreshMarket" class="logo-img" />
        <span class="logo-text">FreshMarket</span>
      </RouterLink>

      <!-- Center links -->
      <nav class="nav-links">
        <RouterLink to="/">Home</RouterLink>
        <RouterLink to="/products">Products</RouterLink>
        <RouterLink to="/products?show=categories">Categories</RouterLink>
        <RouterLink v-if="auth.isLoggedIn" to="/orders">Orders</RouterLink>
        <RouterLink to="/about">About</RouterLink>
        <RouterLink to="/contact">Contact</RouterLink>
      </nav>

      <!-- Right actions -->
      <div class="nav-actions">
        <!-- Search icon -->
        <RouterLink to="/products" class="icon-btn" title="Search">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
          </svg>
        </RouterLink>

        <!-- Wishlist icon (auth only) -->
        <RouterLink v-if="auth.isLoggedIn" to="/wishlist" class="icon-btn" title="Wishlist">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
          </svg>
        </RouterLink>

        <!-- Cart icon -->
        <RouterLink to="/cart" class="icon-btn cart-btn" title="Cart">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
          </svg>
          <span v-if="cartCount" class="badge">{{ cartCount }}</span>
        </RouterLink>

        <!-- Auth -->
        <template v-if="auth.isLoggedIn">
          <div class="user-menu">
            <RouterLink to="/profile" class="icon-btn" title="Profile">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
              </svg>
            </RouterLink>
            <div class="dropdown">
              <RouterLink to="/orders">My Orders</RouterLink>
              <RouterLink to="/profile">Profile</RouterLink>
              <button @click="logout">Logout</button>
            </div>
          </div>
        </template>
        <template v-else>
          <RouterLink to="/login" class="btn btn-outline nav-auth-btn">Login</RouterLink>
          <RouterLink to="/register" class="btn btn-primary nav-auth-btn">Register</RouterLink>
        </template>
      </div>

      <!-- Mobile hamburger -->
      <button class="hamburger" @click="menuOpen = !menuOpen">
        <span /><span /><span />
      </button>
    </div>

    <!-- Mobile menu -->
    <div v-if="menuOpen" class="mobile-menu">
      <RouterLink to="/" @click="menuOpen=false">Home</RouterLink>
      <RouterLink to="/products" @click="menuOpen=false">Products</RouterLink>
      <RouterLink to="/about" @click="menuOpen=false">About</RouterLink>
      <RouterLink to="/contact" @click="menuOpen=false">Contact</RouterLink>
      <RouterLink to="/cart" @click="menuOpen=false">Cart ({{ cartCount }})</RouterLink>
      <template v-if="auth.isLoggedIn">
        <RouterLink to="/wishlist" @click="menuOpen=false">Wishlist</RouterLink>
        <RouterLink to="/orders" @click="menuOpen=false">Orders</RouterLink>
        <RouterLink to="/profile" @click="menuOpen=false">Profile</RouterLink>
        <button @click="logout">Logout</button>
      </template>
      <template v-else>
        <RouterLink to="/login" @click="menuOpen=false">Login</RouterLink>
        <RouterLink to="/register" @click="menuOpen=false">Register</RouterLink>
      </template>
    </div>
  </header>
</template>

<style scoped>
.navbar {
  position: sticky; top: 0; z-index: 100;
  background: var(--primary);
  box-shadow: 0 2px 12px rgba(0,0,0,.25);
}
.nav-inner {
  display: flex; align-items: center; gap: 1rem;
  height: var(--nav-h);
}
.logo {
  display: flex; align-items: center; gap: .5rem;
  font-weight: 800; font-size: 1.25rem; color: #fff;
  flex-shrink: 0;
}
.logo-img {
  width: 40px; height: 40px; border-radius: 50%; object-fit: cover;
}
.logo-text { letter-spacing: -.5px; }

.nav-links {
  display: flex; align-items: center; gap: 2rem;
  margin: 0 auto;
}
.nav-links a {
  color: rgba(255,255,255,.75); font-size: .95rem; font-weight: 500;
  transition: color .2s; padding: .25rem 0; position: relative;
}
.nav-links a::after {
  content: ''; position: absolute; bottom: -2px; left: 0;
  width: 0; height: 2px; background: var(--accent); transition: width .2s;
}
.nav-links a:hover, .nav-links a.router-link-active { color: #fff; }
.nav-links a.router-link-active::after { width: 100%; }

.nav-actions {
  display: flex; align-items: center; gap: .75rem; flex-shrink: 0;
}
.icon-btn {
  display: flex; align-items: center; justify-content: center;
  width: 38px; height: 38px; border-radius: 8px;
  color: rgba(255,255,255,.8); background: rgba(255,255,255,.08);
  transition: all .2s; position: relative;
}
.icon-btn:hover { background: rgba(255,255,255,.18); color: #fff; }
.cart-btn { position: relative; }
.cart-btn .badge { position: absolute; top: -5px; right: -5px; }

.nav-auth-btn { padding: .4rem 1rem; font-size: .88rem; }
.btn-outline { border-color: rgba(255,255,255,.4); color: rgba(255,255,255,.85); }
.btn-outline:hover { border-color: #fff; color: #fff; background: rgba(255,255,255,.1); }

/* User dropdown */
.user-menu { position: relative; }
.user-menu:hover .dropdown { display: flex; }
.dropdown {
  display: none; flex-direction: column;
  position: absolute; top: calc(100% + 8px); right: 0;
  background: #fff; border-radius: 10px; min-width: 160px;
  box-shadow: var(--shadow-lg); overflow: hidden; border: 1px solid var(--border);
}
.dropdown a, .dropdown button {
  display: block; padding: .75rem 1.1rem; font-size: .9rem;
  color: var(--text); text-align: left; background: none; border: none;
  width: 100%; transition: background .15s;
}
.dropdown a:hover, .dropdown button:hover { background: var(--bg); }
.dropdown button { color: var(--accent); font-weight: 600; border-top: 1px solid var(--border); }

/* Hamburger */
.hamburger {
  display: none; flex-direction: column; gap: 5px;
  background: none; border: none; padding: .4rem; margin-left: .5rem;
}
.hamburger span { display: block; width: 22px; height: 2px; background: #fff; border-radius: 2px; }

/* Mobile menu */
.mobile-menu {
  background: var(--primary-light); padding: 1rem 1.5rem;
  display: flex; flex-direction: column; gap: .5rem;
  border-top: 1px solid rgba(255,255,255,.1);
}
.mobile-menu a, .mobile-menu button {
  color: rgba(255,255,255,.85); padding: .6rem 0; font-size: 1rem;
  border: none; background: none; text-align: left; border-bottom: 1px solid rgba(255,255,255,.07);
}

@media (max-width: 768px) {
  .nav-links { display: none; }
  .nav-auth-btn { display: none; }
  .hamburger { display: flex; }
}
</style>
