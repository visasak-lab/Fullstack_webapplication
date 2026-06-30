<template>
  <div v-if="product">
    <div class="flex flex-col md:flex-row gap-8">
      <div class="md:w-1/2">
        <img :src="product.primary_image_url || '/placeholder.png'" alt="product" class="w-full rounded-lg" />
        <div class="flex gap-2 mt-2">
          <img v-for="img in product.images" :key="img.id" :src="img.image_path"
               class="w-16 h-16 object-cover rounded cursor-pointer" @click="product.primary_image_url = img.image_path" />
        </div>
      </div>
      <div class="md:w-1/2">
        <h1 class="text-3xl font-bold">{{ product.name }}</h1>
        <p class="text-2xl text-blue-600">${{ product.price }}</p>
        <p class="text-sm">Stock: {{ product.stock }}</p>
        <p class="mt-4">{{ product.description }}</p>
        <div class="mt-6 flex gap-4">
          <button @click="addToCart" class="bg-blue-600 text-white px-6 py-2 rounded">Add to Cart</button>
          <button @click="toggleWishlist" class="bg-pink-500 text-white px-6 py-2 rounded">Wishlist</button>
        </div>
        <div v-if="auth.isAuthenticated" class="mt-6 border-t pt-4">
          <h3 class="font-bold">Write a Review</h3>
          <select v-model="review.rating" class="border p-2 rounded">
            <option v-for="r in 5" :value="r">{{ r }} star{{ r>1?'s':'' }}</option>
          </select>
          <textarea v-model="review.comment" placeholder="Your comment" class="border p-2 rounded w-full mt-2"></textarea>
          <button @click="submitReview" class="bg-green-600 text-white px-4 py-2 rounded mt-2">Submit</button>
        </div>
        <div class="mt-4">
          <h3 class="font-bold">Reviews ({{ averageRating }})</h3>
          <div v-for="rev in reviews" :key="rev.id" class="border-b py-2">
            <p><strong>{{ rev.user.name }}</strong> – {{ rev.rating }}⭐</p>
            <p>{{ rev.comment }}</p>
            <p class="text-sm text-gray-500">{{ new Date(rev.created_at).toLocaleDateString() }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, reactive } from 'vue'
import { useRoute } from 'vue-router'
import api from '@/api/axios'
import { useAuthStore } from '@/store/auth'

const route = useRoute()
const auth = useAuthStore()
const product = ref(null)
const reviews = ref([])
const averageRating = ref(0)
const review = reactive({ rating: 5, comment: '' })

const fetchProduct = async () => {
  const res = await api.get(`/products/${route.params.id}`)
  product.value = res.data.data
  // fetch reviews
  const revRes = await api.get(`/products/${route.params.id}/reviews`)
  reviews.value = revRes.data.data.data
  averageRating.value = product.value.average_rating
}

const addToCart = async () => {
  if (!auth.isAuthenticated) return alert('Please login')
  await api.post('/cart', { product_id: product.value.id, quantity: 1 })
  alert('Added to cart')
}

const toggleWishlist = async () => {
  if (!auth.isAuthenticated) return alert('Please login')
  try {
    await api.post(`/wishlist/${product.value.id}`)
    alert('Added to wishlist')
  } catch (e) {
    if (e.response?.status === 409) alert('Already in wishlist')
    else alert('Error')
  }
}

const submitReview = async () => {
  if (!auth.isAuthenticated) return alert('Please login')
  try {
    await api.post(`/products/${product.value.id}/reviews`, review)
    alert('Review submitted')
    fetchProduct()
  } catch (e) {
    alert(e.response?.data?.message || 'Error')
  }
}

onMounted(fetchProduct)
</script>