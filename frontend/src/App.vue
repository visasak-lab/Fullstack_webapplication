<script setup>
import { computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import Navbar from '@/components/Navbar.vue'
import Footer from '@/components/Footer.vue'
import { useAuthStore } from '@/stores/auth'

const auth  = useAuthStore()
const route = useRoute()

// Pages that should NOT have navbar/footer
const hideShell = computed(() =>
  ['/login', '/register'].includes(route.path)
)

onMounted(async () => {
  await auth.initialize()
})
</script>

<template>
  <div id="app-shell">
    <Navbar v-if="!hideShell" />
    <main class="app-main">
      <RouterView />
    </main>
    <Footer v-if="!hideShell" />
  </div>
</template>

<style>
#app-shell {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}
.app-main { flex: 1; }
</style>
