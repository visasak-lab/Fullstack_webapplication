<script setup>
import { onMounted, ref } from 'vue'
import { useCartStore } from '@/stores/cart'
import { useAuthStore } from '@/stores/auth'

const cart = useCartStore()
const auth = useAuthStore()
const error = ref('')

onMounted(() => {
  if (auth.isLoggedIn) cart.fetchCart()
})

async function update(id, qty) {
  if (qty < 1) return
  error.value = ''
  try { await cart.updateItem(id, qty) }
  catch (err) { error.value = err.message }
}

async function remove(id) {
  await cart.removeItem(id)
}
</script>

<template>
  <div class="cart-page">
    <!-- Page header -->
    <div class="page-hero">
      <div class="container">
        <h1>Shopping Cart</h1>
        <p>Review your items before checkout</p>
      </div>
    </div>

    <div class="container page-body">
      <div v-if="cart.loading" class="spinner-wrap"><div class="spinner"></div></div>

      <div v-else-if="!cart.items.length" class="empty-state">
        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#ddd" stroke-width="1.2">
          <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
          <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
        </svg>
        <p>Your cart is empty</p>
        <RouterLink to="/products" class="btn-accent">Browse Products</RouterLink>
      </div>

      <div v-else class="cart-layout">
        <!-- Items list -->
        <div class="cart-items">
          <p v-if="error" class="alert-error">{{ error }}</p>

          <div v-for="item in cart.items" :key="item.id" class="cart-card">
            <img
              :src="item.product?.primary_image_url || 'https://placehold.co/100x100/f1f1f1/aaa?text=?'"
              :alt="item.product?.name"
              class="item-img"
            />

            <div class="item-info">
              <RouterLink :to="`/products/${item.product_id}`" class="item-name">
                {{ item.product?.name }}
              </RouterLink>
              <span class="item-cat">{{ item.product?.category?.name }}</span>
              <span class="item-price">${{ Number(item.product?.price).toFixed(2) }}</span>
            </div>

            <div class="qty-wrap">
              <button class="qty-btn" @click="update(item.id, item.quantity - 1)" :disabled="item.quantity <= 1">−</button>
              <span class="qty-val">{{ item.quantity }}</span>
              <button class="qty-btn" @click="update(item.id, item.quantity + 1)">+</button>
            </div>

            <span class="item-subtotal">
              ${{ Number((item.product?.price ?? 0) * item.quantity).toFixed(2) }}
            </span>

            <button class="remove-btn" @click="remove(item.id)" title="Remove">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/>
              </svg>
            </button>
          </div>
        </div>

        <!-- Order summary -->
        <div class="cart-summary">
          <h3>Order Summary</h3>

          <div class="summary-rows">
            <div class="summary-row" v-for="item in cart.items" :key="item.id">
              <span>{{ item.product?.name }} × {{ item.quantity }}</span>
              <span>${{ Number((item.product?.price ?? 0) * item.quantity).toFixed(2) }}</span>
            </div>
          </div>

          <div class="summary-divider"></div>

          <div class="summary-total">
            <span>Total</span>
            <span>${{ Number(cart.cartTotal).toFixed(2) }}</span>
          </div>

          <RouterLink to="/checkout" class="checkout-btn">
            Proceed to Checkout →
          </RouterLink>

          <RouterLink to="/products" class="continue-btn">← Continue Shopping</RouterLink>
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

.empty-state { text-align: center; padding: 5rem 1rem; }
.empty-state svg { margin: 0 auto 1.5rem; }
.empty-state p { color: #aaa; font-size: 1.1rem; margin-bottom: 1.5rem; }
.btn-accent {
  display: inline-block; background: var(--accent); color: #fff;
  padding: .75rem 2rem; border-radius: 8px; font-weight: 600;
}

.cart-layout {
  display: grid; grid-template-columns: 1fr 340px; gap: 2rem; align-items: start;
}
@media(max-width: 900px) { .cart-layout { grid-template-columns: 1fr; } }

/* Items */
.cart-items { display: flex; flex-direction: column; gap: 1rem; }
.cart-card {
  display: flex; align-items: center; gap: 1.25rem;
  background: #fff; border: 1.5px solid var(--border);
  border-radius: 12px; padding: 1rem 1.25rem;
  transition: box-shadow .2s;
}
.cart-card:hover { box-shadow: var(--shadow); }

.item-img { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; flex-shrink: 0; }
.item-info { flex: 1; display: flex; flex-direction: column; gap: .2rem; }
.item-name { font-weight: 700; color: var(--primary); font-size: .97rem; }
.item-name:hover { color: var(--accent); }
.item-cat { font-size: .78rem; color: #aaa; }
.item-price { font-size: .9rem; color: var(--text-muted); }

.qty-wrap { display: flex; align-items: center; gap: .5rem; }
.qty-btn {
  width: 30px; height: 30px; border-radius: 6px;
  border: 1.5px solid var(--border); background: #fff;
  font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: all .2s;
  display: flex; align-items: center; justify-content: center;
}
.qty-btn:hover:not(:disabled) { border-color: var(--primary); background: var(--primary); color: #fff; }
.qty-btn:disabled { opacity: .35; cursor: not-allowed; }
.qty-val { font-weight: 700; min-width: 28px; text-align: center; }

.item-subtotal { font-weight: 800; font-size: 1rem; color: var(--primary); min-width: 70px; text-align: right; }

.remove-btn {
  background: none; border: none; color: #ccc; cursor: pointer;
  padding: .3rem; border-radius: 4px; transition: color .2s;
}
.remove-btn:hover { color: var(--accent); }

/* Summary */
.cart-summary {
  background: #fff; border: 1.5px solid var(--border);
  border-radius: 12px; padding: 1.5rem;
  position: sticky; top: calc(var(--nav-h) + 1rem);
}
.cart-summary h3 { font-size: 1.1rem; font-weight: 700; color: var(--primary); margin-bottom: 1.25rem; }

.summary-rows { display: flex; flex-direction: column; gap: .5rem; max-height: 220px; overflow-y: auto; }
.summary-row { display: flex; justify-content: space-between; font-size: .85rem; color: var(--text-muted); }

.summary-divider { height: 1px; background: var(--border); margin: 1rem 0; }

.summary-total {
  display: flex; justify-content: space-between;
  font-size: 1.15rem; font-weight: 800; color: var(--primary); margin-bottom: 1.25rem;
}

.checkout-btn {
  display: block; width: 100%; text-align: center;
  background: var(--accent); color: #fff;
  padding: .85rem; border-radius: 8px; font-weight: 700; font-size: 1rem;
  transition: background .2s; margin-bottom: .75rem;
}
.checkout-btn:hover { background: #c73652; }

.continue-btn {
  display: block; text-align: center; font-size: .88rem;
  color: var(--text-muted); transition: color .2s;
}
.continue-btn:hover { color: var(--primary); }

.alert-error { background:#fff0f2; border:1px solid #fecdd3; color:#b91c1c; padding:.75rem 1rem; border-radius:8px; font-size:.88rem; margin-bottom:1rem; }
</style>
