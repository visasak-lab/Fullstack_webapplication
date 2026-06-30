import { defineStore } from 'pinia'
import api from '@/api/axios'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user:  null,
    token: localStorage.getItem('token') || null,
    initialized: false,
  }),

  getters: {
    isLoggedIn:      (state) => !!state.token,
    isAuthenticated: (state) => !!state.token, // alias for backward compat
  },

  actions: {
    async initialize() {
      if (this.initialized || !this.token) {
        this.initialized = true
        return
      }
      try {
        const { data } = await api.get('/profile')
        this.user = data.data
      } catch (error) {
        // Token might be invalid, clear it
        this.token = null
        this.user = null
        localStorage.removeItem('token')
      } finally {
        this.initialized = true
      }
    },

    async login({ email, password }) {
      const { data } = await api.post('/login', { email, password })
      this.token = data.data.token
      this.user  = data.data.user
      localStorage.setItem('token', this.token)
      this.initialized = true
    },

    async register({ name, email, password }) {
      const { data } = await api.post('/register', { name, email, password })
      this.token = data.data.token
      this.user  = data.data.user
      localStorage.setItem('token', this.token)
      this.initialized = true
    },

    async logout() {
      try { await api.post('/logout') } catch (_) {}
      this.token = null
      this.user  = null
      this.initialized = false
      localStorage.removeItem('token')
    },

    async fetchProfile() {
      if (!this.token) return
      const { data } = await api.get('/profile')
      this.user = data.data
    },

    updateUser(userData) {
      this.user = { ...this.user, ...userData }
    },
  },
})
