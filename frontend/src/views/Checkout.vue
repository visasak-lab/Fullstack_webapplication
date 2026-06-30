<script setup>
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useCartStore } from '@/stores/cart'
import { useOrdersStore } from '@/stores/orders'

const cart   = useCartStore()
const orders = useOrdersStore()
const router = useRouter()

const loading = ref(false)
const error   = ref('')
const placed  = ref(null) // holds the new order on success

onMounted(() => cart.fetchCart())

async function placeOrder() {
  loading.value = true
  error.value   = ''
  try {
    const order = await orders.placeOrder()
    cart.clearCart()
    placed.value = order
  } catch (err) {
    error.value = err.message ?? 'Failed to place order.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="checkout-page">

    <!-- Page hero -->
    <div class="page-hero">
      <div class="container">
        <h1>Checkout</h1>
        <p>Review your order and confirm</p>
      </div>
    </div>

    <div class="container page-body">

      <!-- ── Success state ── -->
      <div v-if="placed" class="success-page">
        <!-- Animated checkmark -->
        <div class="success-circle">
          <svg class="checkmark" viewBox="0 0 52 52">
            <circle class="checkmark-circle" cx="26" cy="26" r="25" fill="none"/>
            <path class="checkmark-check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
          </svg>
        </div>

        <h2 class="success-title">Order Placed Successfully!</h2>
        <p class="success-sub">Thank you for your purchase. Your order is confirmed and will be processed shortly.</p>

        <!-- Order meta -->
        <div class="order-meta-grid">
          <div class="meta-card">
            <span class="meta-icon">📦</span>
            <span class="meta-label">Order ID</span>
            <span class="meta-value">#{{ placed.id }}</span>
          </div>
          <div class="meta-card">
            <span class="meta-icon">💰</span>
            <span class="meta-label">Total Paid</span>
            <span class="meta-value">${{ Number(placed.total_amount).toFixed(2) }}</span>
          </div>
          <div class="meta-card">
            <span class="meta-icon">🕐</span>
            <span class="meta-label">Status</span>
            <span class="meta-value status-pending">Pending</span>
          </div>
          <div class="meta-card">
            <span class="meta-icon">🚚</span>
            <span class="meta-label">Shipping</span>
            <span class="meta-value free-ship">FREE</span>
          </div>
        </div>

        <!-- Items ordered -->
        <div v-if="placed.items?.length" class="success-items">
          <h3>Items Ordered</h3>
          <div class="success-item-list">
            <div v-for="item in placed.items" :key="item.id" class="success-item">
              <img
                :src="item.product?.primary_image_url || 'https://placehold.co/48x48/f1f5f9/94a3b8?text=?'"
                :alt="item.product?.name"
                class="success-item-img"
              />
              <div class="success-item-info">
                <span class="success-item-name">{{ item.product?.name }}</span>
                <span class="success-item-qty">Qty: {{ item.quantity }}</span>
              </div>
              <span class="success-item-price">${{ Number(item.unit_price * item.quantity).toFixed(2) }}</span>
            </div>
          </div>
        </div>

        <!-- What's next -->
        <div class="whats-next">
          <div class="next-step">
            <span class="next-num">1</span>
            <div><strong>Order Confirmed</strong><p>Your order has been received</p></div>
          </div>
          <div class="next-divider"></div>
          <div class="next-step">
            <span class="next-num">2</span>
            <div><strong>Processing</strong><p>We're preparing your items</p></div>
          </div>
          <div class="next-divider"></div>
          <div class="next-step">
            <span class="next-num">3</span>
            <div><strong>Shipped</strong><p>On its way to you</p></div>
          </div>
          <div class="next-divider"></div>
          <div class="next-step">
            <span class="next-num">4</span>
            <div><strong>Delivered</strong><p>Enjoy your purchase!</p></div>
          </div>
        </div>

        <div class="success-actions">
          <RouterLink :to="`/orders/${placed.id}`" class="btn-view-order">
            View Order Details →
          </RouterLink>
          <RouterLink to="/products" class="btn-continue">
            Continue Shopping
          </RouterLink>
        </div>
      </div>

      <!-- ── Empty cart ── -->
      <div v-else-if="!cart.loading && !cart.items.length" class="empty-state">
        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#ddd" stroke-width="1.2">
          <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
          <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
        </svg>
        <p>Your cart is empty</p>
        <RouterLink to="/products" class="btn-accent">Shop Now</RouterLink>
      </div>

      <!-- ── Checkout layout ── -->
      <div v-else class="checkout-layout">

        <!-- Order items -->
        <div class="order-items-section">
          <h2 class="section-title">Order Items</h2>

          <div v-if="cart.loading" class="spinner-wrap"><div class="spinner"></div></div>

          <div v-else class="order-items">
            <div v-for="item in cart.items" :key="item.id" class="order-item">
              <img
                :src="item.product?.primary_image_url || 'https://placehold.co/64x64/f1f1f1/aaa?text=?'"
                :alt="item.product?.name"
                class="order-item-img"
              />
              <div class="order-item-info">
                <span class="order-item-name">{{ item.product?.name }}</span>
                <span class="order-item-meta">{{ item.product?.category?.name }}</span>
              </div>
              <div class="order-item-qty">× {{ item.quantity }}</div>
              <div class="order-item-price">
                ${{ Number((item.product?.price ?? 0) * item.quantity).toFixed(2) }}
              </div>
            </div>
          </div>
        </div>

        <!-- Summary & confirm -->
        <div class="order-summary">
          <h2 class="section-title">Summary</h2>

          <div class="summary-lines">
            <div class="summary-line" v-for="item in cart.items" :key="item.id">
              <span>{{ item.product?.name }} × {{ item.quantity }}</span>
              <span>${{ Number((item.product?.price ?? 0) * item.quantity).toFixed(2) }}</span>
            </div>
            <div class="summary-line summary-shipping">
              <span>Shipping</span>
              <span class="free-tag">FREE</span>
            </div>
          </div>

          <div class="summary-total">
            <span>Total</span>
            <span>${{ Number(cart.cartTotal).toFixed(2) }}</span>
          </div>

          <p v-if="error" class="alert-error">{{ error }}</p>

          <button class="place-btn" @click="placeOrder" :disabled="loading || cart.loading">
            <span v-if="loading" class="btn-spinner"></span>
            <span v-else>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align:middle;margin-right:6px"><path d="M20 12V22H4V12"/><path d="M22 7H2v5h20V7z"/><path d="M12 22V7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>
              Place Order
            </span>
          </button>

          <RouterLink to="/cart" class="back-cart">← Back to Cart</RouterLink>

          <div class="trust-row">
            <span>🔒 Secure checkout</span>
            <span>🚚 Free shipping</span>
            <span>↩️ Easy returns</span>
          </div>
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

/* ── Success page ───────────────────────────────────────────── */
.success-page {
  max-width: 700px; margin: 2rem auto;
  background: #fff; border-radius: 20px;
  border: 1.5px solid #d1fae5;
  padding: 3rem 2.5rem;
  text-align: center;
  box-shadow: 0 8px 40px rgba(34,197,94,.1);
  animation: fadeUp .5s ease;
}
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* Animated checkmark */
.success-circle {
  width: 80px; height: 80px; margin: 0 auto 1.5rem;
}
.checkmark {
  width: 80px; height: 80px;
  border-radius: 50%;
  stroke-width: 2;
  stroke: #22c55e;
  stroke-miterlimit: 10;
}
.checkmark-circle {
  stroke-dasharray: 166;
  stroke-dashoffset: 166;
  stroke-width: 2;
  stroke: #22c55e;
  fill: #f0fdf4;
  animation: stroke .6s cubic-bezier(.65,0,.45,1) forwards;
}
.checkmark-check {
  stroke-dasharray: 48;
  stroke-dashoffset: 48;
  stroke: #22c55e;
  stroke-width: 3;
  animation: stroke .4s cubic-bezier(.65,0,.45,1) .6s forwards;
}
@keyframes stroke {
  100% { stroke-dashoffset: 0; }
}

.success-title { font-size: 2rem; font-weight: 800; color: var(--primary); margin-bottom: .5rem; }
.success-sub   { color: #666; font-size: .97rem; margin-bottom: 2rem; line-height: 1.6; }

/* Meta grid */
.order-meta-grid {
  display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem;
  margin-bottom: 2rem;
}
@media(max-width: 600px) { .order-meta-grid { grid-template-columns: repeat(2, 1fr); } }

.meta-card {
  background: #f8fafc; border: 1.5px solid #e2e8f0;
  border-radius: 12px; padding: 1rem .75rem;
  display: flex; flex-direction: column; align-items: center; gap: .3rem;
}
.meta-icon  { font-size: 1.4rem; }
.meta-label { font-size: .72rem; color: #888; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; }
.meta-value { font-size: 1rem; font-weight: 800; color: var(--primary); }
.status-pending { color: #f59e0b !important; }
.free-ship { color: #22c55e !important; }

/* Items ordered */
.success-items {
  background: #f8fafc; border-radius: 12px;
  padding: 1.25rem; margin-bottom: 2rem; text-align: left;
}
.success-items h3 { font-size: .95rem; font-weight: 700; color: var(--primary); margin-bottom: 1rem; }
.success-item-list { display: flex; flex-direction: column; gap: .6rem; }
.success-item {
  display: flex; align-items: center; gap: .85rem;
  background: #fff; border-radius: 8px; padding: .6rem .75rem;
  border: 1px solid #e2e8f0;
}
.success-item-img {
  width: 44px; height: 44px; object-fit: cover;
  border-radius: 6px; flex-shrink: 0;
}
.success-item-info { flex: 1; }
.success-item-name { font-size: .88rem; font-weight: 600; color: var(--primary); display: block; }
.success-item-qty  { font-size: .78rem; color: #aaa; }
.success-item-price { font-weight: 700; font-size: .9rem; color: var(--accent); }

/* What's next */
.whats-next {
  display: flex; align-items: flex-start; justify-content: center;
  gap: 0; margin-bottom: 2.5rem; flex-wrap: wrap;
}
.next-step {
  display: flex; flex-direction: column; align-items: center;
  gap: .4rem; text-align: center; min-width: 120px;
}
.next-num {
  width: 32px; height: 32px; border-radius: 50%;
  background: var(--primary); color: #fff;
  display: flex; align-items: center; justify-content: center;
  font-size: .85rem; font-weight: 700; flex-shrink: 0;
}
.next-step strong { font-size: .85rem; color: var(--primary); display: block; }
.next-step p { font-size: .75rem; color: #aaa; margin: 0; }
.next-divider {
  flex: 1; height: 2px; background: #e2e8f0;
  margin-top: 15px; min-width: 30px; max-width: 60px;
}

/* Actions */
.success-actions { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
.btn-view-order {
  padding: .85rem 2rem; background: var(--accent); color: #fff;
  border-radius: 10px; font-weight: 700; font-size: .97rem;
  transition: all .2s;
}
.btn-view-order:hover { background: #c73652; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(233,69,96,.3); }
.btn-continue {
  padding: .85rem 2rem; border: 2px solid var(--primary); color: var(--primary);
  border-radius: 10px; font-weight: 600; font-size: .97rem;
  transition: all .2s;
}
.btn-continue:hover { background: var(--primary); color: #fff; }

/* Empty */
.empty-state { text-align: center; padding: 5rem 1rem; }
.empty-state svg { margin: 0 auto 1.5rem; }
.empty-state p { color: #aaa; font-size: 1.1rem; margin-bottom: 1.5rem; }
.btn-accent { display: inline-block; background: var(--accent); color: #fff; padding: .75rem 2rem; border-radius: 8px; font-weight: 600; }

/* Layout */
.checkout-layout {
  display: grid; grid-template-columns: 1fr 360px; gap: 2rem; align-items: start;
}
@media(max-width: 900px) { .checkout-layout { grid-template-columns: 1fr; } }

.section-title { font-size: 1.1rem; font-weight: 700; color: var(--primary); margin-bottom: 1.25rem; }

/* Items */
.order-items-section {
  background: #fff; border: 1.5px solid var(--border); border-radius: 14px; padding: 1.5rem;
}
.order-items { display: flex; flex-direction: column; gap: .85rem; }
.order-item {
  display: flex; align-items: center; gap: 1rem;
  padding: .75rem; border-radius: 8px; background: var(--bg);
}
.order-item-img { width: 56px; height: 56px; object-fit: cover; border-radius: 8px; flex-shrink: 0; }
.order-item-info { flex: 1; display: flex; flex-direction: column; }
.order-item-name { font-weight: 600; font-size: .93rem; color: var(--primary); }
.order-item-meta { font-size: .78rem; color: #aaa; }
.order-item-qty  { color: var(--text-muted); font-size: .9rem; min-width: 40px; text-align: center; }
.order-item-price { font-weight: 800; color: var(--primary); min-width: 70px; text-align: right; }

/* Summary */
.order-summary {
  background: #fff; border: 1.5px solid var(--border); border-radius: 14px;
  padding: 1.5rem; position: sticky; top: calc(var(--nav-h) + 1rem);
}
.summary-lines { display: flex; flex-direction: column; gap: .5rem; margin-bottom: 1rem; }
.summary-line { display: flex; justify-content: space-between; font-size: .88rem; color: var(--text-muted); }
.summary-shipping { margin-top: .25rem; }
.free-tag { color: #22c55e; font-weight: 700; }

.summary-total {
  display: flex; justify-content: space-between;
  font-size: 1.2rem; font-weight: 800; color: var(--primary);
  padding-top: 1rem; border-top: 1.5px solid var(--border); margin-bottom: 1.25rem;
}

.place-btn {
  display: flex; align-items: center; justify-content: center;
  width: 100%; padding: .9rem; background: var(--accent); color: #fff;
  border: none; border-radius: 10px; font-size: 1.05rem; font-weight: 700;
  cursor: pointer; transition: all .2s; margin-bottom: .75rem;
}
.place-btn:hover:not(:disabled) { background: #c73652; transform: translateY(-1px); box-shadow: 0 4px 15px rgba(233,69,96,.35); }
.place-btn:disabled { opacity: .55; cursor: not-allowed; }

.btn-spinner {
  width: 18px; height: 18px; border-radius: 50%;
  border: 2px solid rgba(255,255,255,.4); border-top-color: #fff;
  animation: spin .6s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

.back-cart { display: block; text-align: center; color: var(--text-muted); font-size: .88rem; margin-bottom: 1.25rem; }
.back-cart:hover { color: var(--primary); }

.trust-row { display: flex; justify-content: space-around; flex-wrap: wrap; gap: .4rem; }
.trust-row span { font-size: .75rem; color: #aaa; }

.alert-error { background:#fff0f2; border:1px solid #fecdd3; color:#b91c1c; padding:.7rem 1rem; border-radius:8px; font-size:.88rem; margin-bottom:1rem; }
</style>
