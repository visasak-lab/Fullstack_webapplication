import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const routes = [
  { path: '/',            component: () => import('@/views/Home.vue') },
  { path: '/about',       component: () => import('@/views/About.vue') },
  { path: '/contact',     component: () => import('@/views/Contact.vue') },
  { path: '/test-login',  component: () => import('@/views/MaranathaLogin.vue') },
  { path: '/products',    component: () => import('@/views/Products.vue') },
  { path: '/products/:id',component: () => import('@/views/ProductDetail.vue'), name: 'product-detail' },
  { path: '/login',       component: () => import('@/views/Login.vue'),    meta: { guestOnly: true } },
  { path: '/register',    component: () => import('@/views/Register.vue'), meta: { guestOnly: true } },
  { path: '/auth/callback', component: () => import('@/views/SocialCallback.vue') },
  { path: '/cart',        component: () => import('@/views/Cart.vue'),      meta: { requiresAuth: true } },
  { path: '/wishlist',    component: () => import('@/views/Wishlist.vue'),  meta: { requiresAuth: true } },
  { path: '/checkout',    component: () => import('@/views/Checkout.vue'),  meta: { requiresAuth: true } },
  { path: '/orders',      component: () => import('@/views/Orders.vue'),    meta: { requiresAuth: true } },
  { path: '/orders/:id',  component: () => import('@/views/OrderDetail.vue'), meta: { requiresAuth: true } },
  { path: '/profile',     component: () => import('@/views/Profile.vue'),   meta: { requiresAuth: true } },
  { path: '/:pathMatch(.*)*', redirect: '/' },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior: () => ({ top: 0 }),
})

router.beforeEach((to) => {
  const auth = useAuthStore()
  if (to.meta.requiresAuth && !auth.isLoggedIn) {
    return { path: '/login', query: { redirect: to.fullPath } }
  }
  if (to.meta.guestOnly && auth.isLoggedIn) {
    return { path: '/' }
  }
})

export default router
