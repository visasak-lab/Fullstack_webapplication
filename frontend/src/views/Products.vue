<script setup>
import { ref, reactive, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import ProductCard from '@/components/ProductCard.vue'
import Pagination from '@/components/Pagination.vue'
import { useCartStore } from '@/stores/cart'
import { useWishlistStore } from '@/stores/wishlist'
import { useAuthStore } from '@/stores/auth'
import api from '@/api/axios'

const route  = useRoute()
const cart   = useCartStore()
const wishlist = useWishlistStore()
const auth   = useAuthStore()

const products   = ref([])
const categories = ref([])
const loading    = ref(false)
const error      = ref('')
const toast      = ref('')

const meta = ref({ current_page: 1, last_page: 1 })

const filters = reactive({
  search:      route.query.search      ?? '',
  category_id: route.query.category_id ?? '',
  min_price:   '',
  max_price:   '',
})

let debounceTimer = null

function showToast(msg) {
  toast.value = msg
  setTimeout(() => (toast.value = ''), 3000)
}

async function fetchProducts(page = 1) {
  loading.value = true
  error.value   = ''
  try {
    const params = { page }
    if (filters.search)      params.search      = filters.search
    if (filters.category_id) params.category_id = filters.category_id
    if (filters.min_price)   params.min_price   = filters.min_price
    if (filters.max_price)   params.max_price   = filters.max_price

    const res = await api.get('/products', { params })
    products.value = res.data.data.data ?? []
    meta.value = {
      current_page: res.data.data.current_page,
      last_page:    res.data.data.last_page,
    }
  } catch (err) {
    error.value = err.message ?? 'Failed to load products.'
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  const catRes = await api.get('/categories')
  categories.value = catRes.data.data ?? []
  fetchProducts()
  if (auth.isLoggedIn) {
    await wishlist.fetchWishlist()
  }
})

watch(filters, () => {
  clearTimeout(debounceTimer)
  debounceTimer = setTimeout(() => fetchProducts(1), 400)
}, { deep: true })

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
</script>

<template>
  <div class="products-page">
    <div class="toast" v-if="toast">{{ toast }}</div>

    <!-- Page header -->
    <div class="page-hero">
      <div class="container">
        <h1>All Products</h1>
        <p>Discover our full collection of quality products</p>
      </div>
    </div>

    <div class="container page-body">
      <!-- Filters bar -->
      <div class="filters-bar">
        <div class="filter-input-wrap">
          <svg class="filter-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
          <input
            v-model="filters.search"
            type="text"
            placeholder="Search products…"
            class="filter-input"
          />
        </div>

        <select v-model="filters.category_id" class="filter-select">
          <option value="">All Categories</option>
          <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
        </select>

        <div class="price-range">
          <input v-model="filters.min_price" type="number" placeholder="Min $" class="filter-input price-input" />
          <span class="price-sep">—</span>
          <input v-model="filters.max_price" type="number" placeholder="Max $" class="filter-input price-input" />
        </div>

        <button
          v-if="filters.search || filters.category_id || filters.min_price || filters.max_price"
          class="clear-btn"
          @click="filters.search=''; filters.category_id=''; filters.min_price=''; filters.max_price=''"
        >
          ✕ Clear
        </button>
      </div>

      <!-- Results count -->
      <div class="results-meta" v-if="!loading">
        <span v-if="products.length">Showing {{ products.length }} products</span>
      </div>

      <!-- Loading -->
      <div v-if="loading" class="spinner-wrap"><div class="spinner"></div></div>

      <!-- Error -->
      <div v-else-if="error" class="alert-error">{{ error }}</div>

      <!-- Products grid -->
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

      <!-- Empty -->
      <div v-else class="empty-state">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#ccc" stroke-width="1.5">
          <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <p>No products found. Try adjusting your filters.</p>
      </div>

      <!-- Pagination -->
      <Pagination
        v-if="meta.last_page > 1"
        :current-page="meta.current_page"
        :last-page="meta.last_page"
        @page-change="fetchProducts"
      />
    </div>
  </div>
</template>

<style scoped>
.products-page { min-height: 70vh; }

/* Hero bar */
.page-hero {
  background: linear-gradient(135deg, var(--primary) 0%, #0f3460 100%);
  padding: 2.5rem 0 2rem; margin-bottom: 2rem;
}
.page-hero h1 { font-size: 2rem; font-weight: 800; color: #fff; margin-bottom: .3rem; }
.page-hero p  { color: rgba(255,255,255,.7); font-size: 1rem; }

/* Filters */
.page-body { padding-bottom: 3rem; }

.filters-bar {
  display: flex; flex-wrap: wrap; align-items: center; gap: .75rem;
  background: #fff; border: 1.5px solid var(--border);
  border-radius: 12px; padding: 1rem 1.25rem;
  margin-bottom: 1.5rem;
  box-shadow: 0 2px 8px rgba(0,0,0,.05);
}

.filter-input-wrap { position: relative; display: flex; align-items: center; flex: 1; min-width: 200px; }
.filter-icon { position: absolute; left: .85rem; color: #aaa; pointer-events: none; }
.filter-input {
  width: 100%; padding: .6rem 1rem .6rem 2.4rem;
  border: 1.5px solid var(--border); border-radius: 8px;
  font-size: .9rem; background: var(--bg); transition: border-color .2s;
}
.filter-input:focus { outline: none; border-color: var(--accent); }

.filter-select {
  padding: .6rem 1rem; border: 1.5px solid var(--border); border-radius: 8px;
  font-size: .9rem; background: var(--bg); cursor: pointer;
  transition: border-color .2s; min-width: 160px;
}
.filter-select:focus { outline: none; border-color: var(--accent); }

.price-range { display: flex; align-items: center; gap: .4rem; }
.price-input { width: 90px; padding-left: .75rem; }
.price-sep { color: #aaa; font-size: .85rem; }

.clear-btn {
  padding: .55rem 1rem; background: #fef2f2; color: var(--accent);
  border: 1.5px solid #fecdd3; border-radius: 8px;
  font-size: .85rem; font-weight: 600; cursor: pointer; transition: all .2s; white-space: nowrap;
}
.clear-btn:hover { background: var(--accent); color: #fff; border-color: var(--accent); }

.results-meta { color: var(--text-muted); font-size: .88rem; margin-bottom: 1rem; }

/* Empty */
.empty-state { text-align: center; padding: 4rem 1rem; color: #aaa; }
.empty-state svg { margin: 0 auto 1rem; }
.empty-state p { font-size: 1rem; }
</style>
