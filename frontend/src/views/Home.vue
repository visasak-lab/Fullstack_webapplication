<script setup>
import { onMounted, ref } from 'vue'
import ProductCard from '../components/ProductCard.vue'
import { useCartStore } from '../stores/cart'
import { useWishlistStore } from '../stores/wishlist'
import { useAuthStore } from '../stores/auth'
import api from '../api/axios'

const cart = useCartStore()
const wishlist = useWishlistStore()
const auth = useAuthStore()
const categories = ref([])
const products = ref([])
const loading = ref(true)
const toast = ref('')

function showToast(msg) {
  toast.value = msg
  setTimeout(() => (toast.value = ''), 3000)
}

onMounted(async () => {
  try {
    const [catRes, prodRes] = await Promise.all([
      api.get('/categories'),
      api.get('/products', { params: { per_page: 8 } }),
    ])
    categories.value = catRes.data.data ?? []
    products.value = prodRes.data.data?.data ?? prodRes.data.data ?? []
    if (auth.isLoggedIn) {
      await wishlist.fetchWishlist()
    }
  } finally {
    loading.value = false
  }
})

async function addToCart(productId) {
  if (!auth.isLoggedIn) { showToast('Please login to add to cart'); return }
  try {
    await cart.addItem(productId)
    showToast('Added to cart!')
  } catch (err) {
    showToast(err.message)
  }
}

async function toggleWishlist(productId) {
  if (!auth.isLoggedIn) { showToast('Please login to use wishlist'); return }
  try {
    const isWishlisted = wishlist.items.some(item => item.id === productId)
    if (isWishlisted) {
      await wishlist.removeItem(productId)
      showToast('Removed from wishlist')
    } else {
      await wishlist.addItem(productId)
      showToast('Added to wishlist!')
    }
  } catch (err) {
    showToast(err.message)
  }
}

function isProductWishlisted(productId) {
  return wishlist.items.some(item => item.id === productId)
}

const features = [
  {
    label: 'Products', to: '/products', color: '#d8f3dc', iconColor: 'var(--primary)',
    svg: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>`
  },
  {
    label: 'Search', to: '/products', color: '#e8f5e9', iconColor: 'var(--accent)',
    svg: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>`
  },
  {
    label: 'Wishlist', to: '/wishlist', color: '#f1f8e9', iconColor: 'var(--primary-light)',
    svg: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>`
  },
  {
    label: 'Cart', to: '/cart', color: '#e8f5e9', iconColor: 'var(--primary)',
    svg: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>`
  },
  {
    label: 'Login / Register', to: '/login', color: '#f1f8e9', iconColor: 'var(--accent)',
    svg: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>`
  },
  {
    label: 'Checkout', to: '/checkout', color: '#d8f3dc', iconColor: 'var(--primary-light)',
    svg: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>`
  },
  {
    label: 'Orders', to: '/orders', color: '#e8f5e9', iconColor: 'var(--primary)',
    svg: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>`
  },
  {
    label: 'Profile', to: '/profile', color: '#f1f8e9', iconColor: 'var(--accent)',
    svg: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>`
  },
  {
    label: 'Reviews', to: '/products', color: '#fff9c4', iconColor: 'var(--primary-light)',
    svg: `<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>`
  },
]
</script>

<template>
  <div>
    <!-- Toast -->
    <div v-if="toast" class="toast">{{ toast }}</div>

    <!-- ── Hero ── -->
    <section class="hero-section">
      <div class="container hero-inner">
        <div class="hero-text">
          <p class="hero-tag">🍎 Fresh & Organic</p>
          <h1 class="hero-title">Healthy Organic<br>Fruits & Vegetables</h1>
          <p class="hero-sub">Discover the freshest organic produce delivered straight to your door. Farm-fresh quality you can taste.</p>
          <div class="hero-btns">
            <RouterLink to="/products" class="btn btn-primary hero-btn">Shop Now</RouterLink>
            <RouterLink to="/products?show=categories" class="btn btn-outline hero-btn-outline">Browse Categories</RouterLink>
          </div>
        </div>
        <div class="hero-img-wrap">
          <div class="hero-fruit-visual">
            <div class="fruit-circle fruit-1">🥦</div>
            <div class="fruit-circle fruit-2">🥑</div>
            <div class="fruit-circle fruit-3">🍎</div>
            <div class="fruit-circle fruit-4">🍊</div>
          </div>
        </div>
      </div>
    </section>

    <!-- ── Feature Icons ── -->
    <section class="features-section">
      <div class="container">
        <div class="features-grid">
          <RouterLink
            v-for="f in features"
            :key="f.label"
            :to="f.to"
            class="feature-item"
          >
            <div class="feature-icon-wrap" :style="{ background: f.color }">
              <span class="feature-svg" :style="{ color: f.iconColor }" v-html="f.svg" />
            </div>
            <span class="feature-label">{{ f.label }}</span>
          </RouterLink>
        </div>
      </div>
    </section>

    <!-- ── Categories ── -->
    <section class="section" v-if="categories.length">
      <div class="container">
        <div class="section-header">
          <h2>Shop by Category</h2>
          <RouterLink to="/products" class="see-all">See all →</RouterLink>
        </div>
        <div class="category-strip">
          <RouterLink
            v-for="cat in categories"
            :key="cat.id"
            :to="`/products?category_id=${cat.id}`"
            class="category-chip"
          >
            {{ cat.name }}
          </RouterLink>
        </div>
      </div>
    </section>

    <!-- ── Featured Products ── -->
    <section class="section products-section">
      <div class="container">
        <div class="section-header">
          <h2>Featured Products</h2>
          <RouterLink to="/products" class="see-all">View all →</RouterLink>
        </div>
        <div v-if="loading" class="spinner-wrap"><div class="spinner"></div></div>
        <div v-else-if="products.length" class="product-grid">
          <ProductCard
            v-for="p in products"
            :key="p.id"
            :product="p"
            :is-wishlisted="isProductWishlisted(p.id)"
            @add-to-cart="addToCart"
            @toggle-wishlist="toggleWishlist"
          />
        </div>
        <div v-else class="empty-state"><p>No products yet.</p></div>
      </div>
    </section>
  </div>
</template>

<style scoped>
/* ── Hero ───────────────────────────────────────────────────── */
.hero-section {
  background: linear-gradient(135deg, #d8f3dc 0%, #b7e4c7 50%, #95d5b2 100%);
  color: var(--primary); padding: 5rem 0;
}
.hero-inner {
  display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;
}
@media(max-width:768px){ .hero-inner { grid-template-columns:1fr; text-align:center; } .hero-img-wrap { display:none; } }

.hero-tag { font-size:.9rem; font-weight:700; text-transform:uppercase; letter-spacing:2px; color:var(--primary); margin-bottom:.75rem; }
.hero-title { font-size:3.2rem; font-weight:800; line-height:1.15; margin-bottom:1rem; color:var(--primary); }
.hero-sub { color:var(--text-muted); font-size:1.1rem; margin-bottom:2rem; line-height:1.7; }
.hero-btns { display:flex; gap:1rem; flex-wrap:wrap; }
.hero-btn { padding:.85rem 2.2rem; font-size:1rem; background:var(--primary); color:#fff; }
.hero-btn:hover { background:var(--primary-light); }
.hero-btn-outline {
  padding:.85rem 2.2rem; font-size:1rem;
  border:2px solid var(--primary); color:var(--primary); background:transparent;
  border-radius:8px; font-weight:600; transition:all .2s;
}
.hero-btn-outline:hover { background:var(--primary); color:#fff; }

.hero-img-wrap { display:flex; justify-content:center; align-items:center; position:relative; }
.hero-fruit-visual {
  position: relative; width: 320px; height: 320px;
}
.fruit-circle {
  position: absolute; width: 100px; height: 100px;
  background: #fff; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: 3rem; box-shadow: 0 8px 24px rgba(45, 106, 79, .15);
  animation: float 3s ease-in-out infinite;
}
.fruit-1 { top: 0; left: 50%; transform: translateX(-50%); animation-delay: 0s; }
.fruit-2 { top: 50%; right: 0; transform: translateY(-50%); animation-delay: 0.5s; }
.fruit-3 { bottom: 0; left: 50%; transform: translateX(-50%); animation-delay: 1s; }
.fruit-4 { top: 50%; left: 0; transform: translateY(-50%); animation-delay: 1.5s; }

@keyframes float {
  0%,100%{ transform:translateY(0) translateX(-50%); }
  50%{ transform:translateY(-12px) translateX(-50%); }
}
.fruit-2, .fruit-4 {
  animation-name: floatSide;
}
@keyframes floatSide {
  0%,100%{ transform:translateY(-50%); }
  50%{ transform:translateY(-50%) translateX(-8px); }
}

/* ── Features ───────────────────────────────────────────────── */
.features-section { padding: 2.5rem 0; background: #fff; border-bottom: 1px solid var(--border); }
.features-grid {
  display: grid;
  grid-template-columns: repeat(9, 1fr);
  gap: 1rem;
}
@media(max-width: 900px) { .features-grid { grid-template-columns: repeat(5, 1fr); } }
@media(max-width: 500px) { .features-grid { grid-template-columns: repeat(3, 1fr); } }

.feature-item {
  display: flex; flex-direction: column; align-items: center; gap: .65rem;
  padding: 1.25rem .5rem; border-radius: 12px; border: 1.5px solid var(--border);
  background: #fff; transition: all .22s; text-decoration: none;
  cursor: pointer;
}
.feature-item:hover {
  border-color: var(--accent);
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(0,0,0,.10);
}

.feature-icon-wrap {
  width: 52px; height: 52px; border-radius: 14px;
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
}
.feature-svg {
  width: 26px; height: 26px;
  display: flex; align-items: center; justify-content: center;
}
.feature-svg :deep(svg) { width: 26px; height: 26px; }

.feature-label {
  font-size: .78rem; font-weight: 600; color: #444;
  text-align: center; line-height: 1.3;
}

/* ── Section header ─────────────────────────────────────────── */
.section-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; }
.section-header h2 { font-size:1.5rem; font-weight:700; color:var(--primary); }
.see-all { font-size:.9rem; color:var(--accent); font-weight:600; }
.see-all:hover { text-decoration:underline; }

/* ── Category chips ─────────────────────────────────────────── */
.category-strip { display:flex; flex-wrap:wrap; gap:.75rem; }
.category-chip {
  padding:.5rem 1.25rem; border-radius:999px;
  background:#f1f1f1; color:var(--text); font-size:.9rem; font-weight:500;
  transition:all .2s;
}
.category-chip:hover { background:var(--primary); color:#fff; }

/* ── Products section ───────────────────────────────────────── */
.products-section { background: var(--bg); }
</style>
