<script setup>
import { onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const auth = useAuthStore()

onMounted(() => {
  // Parse URL parameters for token and user data
  const urlParams = new URLSearchParams(window.location.search)
  const token = urlParams.get('token')
  const userJson = urlParams.get('user')
  
  if (token && userJson) {
    try {
      const user = JSON.parse(decodeURIComponent(userJson))
      auth.token = token
      auth.user = user
      localStorage.setItem('token', token)
      
      // Redirect to home or intended page
      router.push('/')
    } catch (error) {
      console.error('Failed to parse user data:', error)
      router.push('/login?error=social_login_failed')
    }
  } else {
    router.push('/login?error=social_login_failed')
  }
})
</script>

<template>
  <div class="callback-page">
    <div class="loading-container">
      <div class="spinner"></div>
      <p>Completing sign in...</p>
    </div>
  </div>
</template>

<style scoped>
.callback-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f8f9fa;
}

.loading-container {
  text-align: center;
}

.spinner {
  width: 50px;
  height: 50px;
  border: 4px solid #e4e4e7;
  border-top-color: #e94560;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
  margin: 0 auto 1rem;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

p {
  color: #666;
  font-size: 1rem;
}
</style>
