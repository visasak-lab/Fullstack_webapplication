<script setup>
import { onMounted, ref } from 'vue'
import { useWishlistStore } from '@/stores/wishlist'
import { useCartStore } from '@/stores/cart'
import { useAuthStore } from '@/stores/auth'
import ProductCard from '@/components/ProductCard.vue'

const wishlist = useWishlistStore()
const cart     = useCartStore()
const auth     = useAuthStore()
const toast    = ref('')

function showToast(msg) {
  toast.value = msg
  setTimeout(() => (toast.value = ''), 3000)
}

onMounted(() => {
  if (auth.isLoggedIn) wishlist.fetchWishlist()
})

async function addToCart(productId) {
  try {
    await cart.addItem(productId)
    showToast('Added to cart!')
  } catch (err) {
    showToast(err.message)
  }
}

async function removeFromWishlist(productId) {
  await wishlist.removeItem(productId)
  showToast('Removed from wishlist')
}
</script>

<template>
  <div class="wishlist-page">
    <div v-if="toast" class="toast">{{ toast }}</div>

    <div class="page-hero">
      <div class="container">
        <h1>My Wishlist</h1>
        <p>Products you've saved for later</p>
      </div>
    </div>

    <div class="container page-body">
      <div v-if="wishlist.loading" class="spinner-wrap"><div class="spinner"></div></div>

      <div v-else-if="!wishlist.items.length" class="empty-state">
        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#ddd" stroke-width="1.2">
          <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
        </svg>
        <p>Your wishlist is empty</p>
        <RouterLink to="/products" class="btn-accent">Discover Products</RouterLink>
      </div>

      <div v-else>
        <p class="count-label">{{ wishlist.items.length }} saved item{{ wishlist.items.length > 1 ? 's' : '' }}</p>
        <div class="product-grid">
          <ProductCard
            v-for="item in wishlist.items"
            :key="item.id"
            :product="item"
            :show-remove="true"
            @add-to-cart="addToCart"
            @remove="removeFromWishlist"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.page-hero {
  background: linear-gradient(135deg, var(--primary) 0%, #0f3460 100%);
  padding: 2.5rem 0 2rem; margin-bottom: 2rem;
}
.page-hero h1 { font-size: 2rem; font-weight: 800; color: #fff; margin-bottom: .3rem; }
.page-hero p  { color: rgba(255,255,255,.7); }

.page-body { padding-bottom: 3rem; }
.count-label { color: var(--text-muted); font-size: .9rem; margin-bottom: 1.25rem; }

.empty-state { text-align: center; padding: 5rem 1rem; }
.empty-state svg { margin: 0 auto 1.5rem; }
.empty-state p { color: #aaa; font-size: 1.1rem; margin-bottom: 1.5rem; }
.btn-accent {
  display: inline-block; background: var(--accent); color: #fff;
  padding: .75rem 2rem; border-radius: 8px; font-weight: 600;
}
</style>
