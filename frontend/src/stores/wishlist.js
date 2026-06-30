import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../api/axios'

export const useWishlistStore = defineStore('wishlist', () => {
  const items = ref([])
  const loading = ref(false)

  async function fetchWishlist() {
    loading.value = true
    try {
      const res = await api.get('/wishlist')
      items.value = res.data.data ?? []
    } finally {
      loading.value = false
    }
  }

  async function addItem(productId) {
    await api.post(`/wishlist/${productId}`)
    await fetchWishlist()
  }

  async function removeItem(productId) {
    await api.delete(`/wishlist/${productId}`)
    await fetchWishlist()
  }

  return { items, loading, fetchWishlist, addItem, removeItem }
})
