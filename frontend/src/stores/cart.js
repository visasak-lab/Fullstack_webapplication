import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../api/axios'

export const useCartStore = defineStore('cart', () => {
  const items = ref([])
  const cartTotal = ref(0)
  const loading = ref(false)

  async function fetchCart() {
    loading.value = true
    try {
      const res = await api.get('/cart')
      items.value = res.data.data.items ?? []
      cartTotal.value = res.data.data.cart_total ?? 0
    } finally {
      loading.value = false
    }
  }

  async function addItem(productId, quantity = 1) {
    const res = await api.post('/cart', { product_id: productId, quantity })
    await fetchCart()
    return res.data
  }

  async function updateItem(cartItemId, quantity) {
    await api.put(`/cart/${cartItemId}`, { quantity })
    await fetchCart()
  }

  async function removeItem(cartItemId) {
    await api.delete(`/cart/${cartItemId}`)
    await fetchCart()
  }

  function clearCart() {
    items.value = []
    cartTotal.value = 0
  }

  return { items, cartTotal, loading, fetchCart, addItem, updateItem, removeItem, clearCart }
})
