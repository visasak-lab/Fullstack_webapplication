<script setup>
import { onMounted } from 'vue'
import { useOrdersStore } from '@/stores/orders'
import Pagination from '@/components/Pagination.vue'

const orders = useOrdersStore()

onMounted(() => orders.fetchOrders())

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
  <div class="orders-page">
    <div class="page-hero">
      <div class="container">
        <h1>My Orders</h1>
        <p>Track and manage your purchases</p>
      </div>
    </div>

    <div class="container page-body">

      <div v-if="orders.loading" class="spinner-wrap"><div class="spinner"></div></div>

      <div v-else-if="!orders.orders.length" class="empty-state">
        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#ddd" stroke-width="1.2">
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
          <polyline points="14 2 14 8 20 8"/>
          <line x1="16" y1="13" x2="8" y2="13"/>
          <line x1="16" y1="17" x2="8" y2="17"/>
        </svg>
        <p>No orders yet</p>
        <RouterLink to="/products" class="btn-accent">Start Shopping</RouterLink>
      </div>

      <div v-else>
        <div class="orders-list">
          <RouterLink
            v-for="order in orders.orders"
            :key="order.id"
            :to="`/orders/${order.id}`"
            class="order-card"
          >
            <!-- Left: ID + date -->
            <div class="order-left">
              <span class="order-id">#{{ order.id }}</span>
              <span class="order-date">
                {{ new Date(order.created_at).toLocaleDateString('en-US', { year:'numeric', month:'short', day:'numeric' }) }}
              </span>
            </div>

            <!-- Center: item count preview -->
            <div class="order-center">
              <span class="order-items-count">
                {{ order.items_count ?? '—' }} item{{ (order.items_count ?? 1) !== 1 ? 's' : '' }}
              </span>
            </div>

            <!-- Status badge -->
            <div class="order-status-wrap">
              <span
                class="status-badge"
                :style="{ color: getStatus(order.status).color, background: getStatus(order.status).bg }"
              >
                {{ getStatus(order.status).label }}
              </span>
            </div>

            <!-- Total -->
            <div class="order-total">
              ${{ Number(order.total_amount).toFixed(2) }}
            </div>

            <!-- Arrow -->
            <svg class="order-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="9 18 15 12 9 6"/>
            </svg>
          </RouterLink>
        </div>

        <Pagination
          v-if="orders.pagination.lastPage > 1"
          :current-page="orders.pagination.currentPage ?? 1"
          :last-page="orders.pagination.lastPage ?? 1"
          @page-change="orders.fetchOrders"
        />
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
.btn-accent { display: inline-block; background: var(--accent); color: #fff; padding: .75rem 2rem; border-radius: 8px; font-weight: 600; }

.orders-list { display: flex; flex-direction: column; gap: .75rem; margin-bottom: 2rem; }

.order-card {
  display: flex; align-items: center; gap: 1.5rem;
  background: #fff; border: 1.5px solid var(--border);
  border-radius: 12px; padding: 1.1rem 1.5rem;
  transition: all .2s;
}
.order-card:hover { border-color: var(--accent); box-shadow: var(--shadow); transform: translateX(3px); }

.order-left { display: flex; flex-direction: column; gap: .2rem; min-width: 110px; }
.order-id   { font-weight: 800; font-size: 1rem; color: var(--primary); }
.order-date { font-size: .8rem; color: #aaa; }

.order-center { flex: 1; }
.order-items-count { font-size: .88rem; color: var(--text-muted); }

.order-status-wrap { min-width: 110px; }
.status-badge {
  display: inline-block; padding: .3rem .85rem;
  border-radius: 999px; font-size: .8rem; font-weight: 700;
  text-transform: capitalize;
}

.order-total { font-size: 1.05rem; font-weight: 800; color: var(--primary); min-width: 80px; text-align: right; }
.order-arrow { color: #ccc; flex-shrink: 0; }
</style>
