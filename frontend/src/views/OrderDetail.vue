<script setup>
import { onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useOrdersStore } from '@/stores/orders'

const route  = useRoute()
const orders = useOrdersStore()

onMounted(() => orders.fetchOrder(route.params.id))

const statusConfig = {
  pending:    { color: '#f59e0b', bg: '#fffbeb', label: 'Pending' },
  processing: { color: '#3b82f6', bg: '#eff6ff', label: 'Processing' },
  completed:  { color: '#22c55e', bg: '#f0fdf4', label: 'Completed' },
  cancelled:  { color: '#ef4444', bg: '#fff1f2', label: 'Cancelled' },
}

function getStatus(s) {
  return statusConfig[s] ?? { color: '#888', bg: '#f5f5f5', label: s }
}
</script>

<template>
  <div class="order-detail-page">
    <div class="page-hero">
      <div class="container hero-inner">
        <RouterLink to="/orders" class="back-link">← My Orders</RouterLink>
        <div>
          <h1>Order Details</h1>
          <p v-if="orders.currentOrder">#{{ orders.currentOrder.id }}</p>
        </div>
      </div>
    </div>

    <div class="container page-body">
      <div v-if="orders.loading" class="spinner-wrap"><div class="spinner"></div></div>

      <div v-else-if="!orders.currentOrder" class="empty-state">
        <p>Order not found.</p>
        <RouterLink to="/orders" class="btn-accent">Back to Orders</RouterLink>
      </div>

      <div v-else class="detail-layout">

        <!-- Order items -->
        <div class="items-card">
          <h2 class="card-title">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            Items Ordered
          </h2>

          <div class="items-table">
            <div class="table-head">
              <span>Product</span>
              <span>Unit Price</span>
              <span>Qty</span>
              <span>Subtotal</span>
            </div>
            <div
              v-for="item in orders.currentOrder.items"
              :key="item.id"
              class="table-row"
            >
              <div class="product-cell">
                <img
                  :src="item.product?.primary_image_url || 'https://placehold.co/48x48/f1f1f1/aaa?text=?'"
                  :alt="item.product?.name"
                  class="product-thumb"
                />
                <div>
                  <span class="product-name">{{ item.product?.name ?? 'Product' }}</span>
                  <span class="product-cat">{{ item.product?.category?.name }}</span>
                </div>
              </div>
              <span class="price-cell">${{ Number(item.unit_price).toFixed(2) }}</span>
              <span class="qty-cell">× {{ item.quantity }}</span>
              <span class="subtotal-cell">${{ Number(item.unit_price * item.quantity).toFixed(2) }}</span>
            </div>
          </div>
        </div>

        <!-- Order info sidebar -->
        <div class="info-sidebar">

          <!-- Status -->
          <div class="info-card">
            <h3 class="card-title">Order Status</h3>
            <div class="status-display">
              <span
                class="status-badge-lg"
                :style="{ color: getStatus(orders.currentOrder.status).color, background: getStatus(orders.currentOrder.status).bg }"
              >
                {{ getStatus(orders.currentOrder.status).label }}
              </span>
            </div>
            <div class="info-rows">
              <div class="info-row">
                <span>Order ID</span>
                <span>#{{ orders.currentOrder.id }}</span>
              </div>
              <div class="info-row">
                <span>Date Placed</span>
                <span>{{ new Date(orders.currentOrder.created_at).toLocaleDateString('en-US', { year:'numeric', month:'long', day:'numeric' }) }}</span>
              </div>
            </div>
          </div>

          <!-- Total -->
          <div class="info-card total-card">
            <h3 class="card-title">Payment Summary</h3>
            <div class="info-rows">
              <div class="info-row">
                <span>Subtotal</span>
                <span>${{ Number(orders.currentOrder.total_amount).toFixed(2) }}</span>
              </div>
              <div class="info-row">
                <span>Shipping</span>
                <span class="free-label">FREE</span>
              </div>
            </div>
            <div class="total-line">
              <span>Total Paid</span>
              <span>${{ Number(orders.currentOrder.total_amount).toFixed(2) }}</span>
            </div>
          </div>

          <RouterLink to="/orders" class="back-btn">← Back to All Orders</RouterLink>
          <RouterLink to="/products" class="shop-btn">Continue Shopping</RouterLink>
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
.hero-inner { display: flex; flex-direction: column; gap: .5rem; }
.back-link { color: rgba(255,255,255,.65); font-size: .88rem; margin-bottom: .25rem; transition: color .2s; }
.back-link:hover { color: #fff; }
.page-hero h1 { font-size: 2rem; font-weight: 800; color: #fff; margin-bottom: .1rem; }
.page-hero p  { color: rgba(255,255,255,.65); font-size: .95rem; }

.page-body { padding-bottom: 3rem; }

.empty-state { text-align: center; padding: 4rem 1rem; }
.empty-state p { color: #aaa; margin-bottom: 1rem; }
.btn-accent { display: inline-block; background: var(--accent); color: #fff; padding: .75rem 1.75rem; border-radius: 8px; font-weight: 600; }

/* Layout */
.detail-layout {
  display: grid; grid-template-columns: 1fr 320px; gap: 1.75rem; align-items: start;
}
@media(max-width: 900px) { .detail-layout { grid-template-columns: 1fr; } }

/* Cards */
.items-card, .info-card {
  background: #fff; border: 1.5px solid var(--border);
  border-radius: 14px; padding: 1.5rem;
}
.info-sidebar { display: flex; flex-direction: column; gap: 1rem; }

.card-title {
  display: flex; align-items: center; gap: .5rem;
  font-size: 1rem; font-weight: 700; color: var(--primary);
  margin-bottom: 1.25rem;
}
.card-title svg { color: var(--accent); }

/* Table */
.items-table { display: flex; flex-direction: column; }
.table-head {
  display: grid; grid-template-columns: 1fr 100px 60px 90px;
  padding: .5rem .75rem; background: var(--bg); border-radius: 8px;
  font-size: .8rem; font-weight: 700; color: #aaa; text-transform: uppercase;
  letter-spacing: .5px; margin-bottom: .5rem;
}
.table-row {
  display: grid; grid-template-columns: 1fr 100px 60px 90px;
  align-items: center; padding: .75rem; border-bottom: 1px solid var(--border);
}
.table-row:last-child { border-bottom: none; }

.product-cell { display: flex; align-items: center; gap: .75rem; }
.product-thumb { width: 48px; height: 48px; object-fit: cover; border-radius: 8px; flex-shrink: 0; }
.product-name { font-weight: 600; font-size: .92rem; color: var(--primary); display: block; }
.product-cat  { font-size: .75rem; color: #aaa; }

.price-cell    { font-size: .9rem; color: var(--text-muted); }
.qty-cell      { font-size: .9rem; color: var(--text-muted); }
.subtotal-cell { font-weight: 700; color: var(--primary); text-align: right; }

/* Status */
.status-display { margin-bottom: 1rem; }
.status-badge-lg {
  display: inline-block; padding: .4rem 1.2rem; border-radius: 999px;
  font-size: .9rem; font-weight: 700; text-transform: capitalize;
}

/* Info rows */
.info-rows { display: flex; flex-direction: column; gap: .5rem; }
.info-row { display: flex; justify-content: space-between; font-size: .88rem; color: var(--text-muted); }

/* Total card */
.total-line {
  display: flex; justify-content: space-between;
  font-size: 1.1rem; font-weight: 800; color: var(--primary);
  border-top: 1.5px solid var(--border); padding-top: .85rem; margin-top: .85rem;
}
.free-label { color: #22c55e; font-weight: 700; font-size: .88rem; }

.back-btn {
  display: block; text-align: center; padding: .75rem; border: 1.5px solid var(--border);
  border-radius: 8px; font-weight: 600; color: var(--primary); transition: all .2s;
}
.back-btn:hover { border-color: var(--primary); background: var(--primary); color: #fff; }

.shop-btn {
  display: block; text-align: center; padding: .75rem; background: var(--accent);
  border-radius: 8px; font-weight: 600; color: #fff; transition: background .2s;
}
.shop-btn:hover { background: #c73652; }
</style>
