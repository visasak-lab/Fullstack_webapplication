import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../api/axios'

export const useOrdersStore = defineStore('orders', () => {
  const orders = ref([])
  const currentOrder = ref(null)
  const pagination = ref({})
  const loading = ref(false)

  async function fetchOrders(page = 1) {
    loading.value = true
    try {
      const res = await api.get('/orders', { params: { page } })
      orders.value = res.data.data.data ?? []
      pagination.value = {
        currentPage: res.data.data.current_page,
        lastPage: res.data.data.last_page,
        total: res.data.data.total,
      }
    } finally {
      loading.value = false
    }
  }

  async function fetchOrder(orderId) {
    loading.value = true
    try {
      const res = await api.get(`/orders/${orderId}`)
      currentOrder.value = res.data.data
    } finally {
      loading.value = false
    }
  }

  async function placeOrder() {
    const res = await api.post('/checkout')
    return res.data.data
  }

  return { orders, currentOrder, pagination, loading, fetchOrders, fetchOrder, placeOrder }
})
