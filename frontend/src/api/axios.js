import axios from 'axios'

const api = axios.create({
  baseURL: '/api',
  headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
})

// Attach Bearer token
api.interceptors.request.use(config => {
  const token = localStorage.getItem('token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

// Normalise errors so every catch block gets { message, errors, status }
api.interceptors.response.use(
  res => res,
  err => {
    const response = err.response

    // Auto-logout on 401 only if NOT on a login/register call
    if (response?.status === 401 && !err.config?.url?.includes('/login') && !err.config?.url?.includes('/register')) {
      localStorage.removeItem('token')
      window.location.href = '/login'
    }

    const data = response?.data ?? {}

    // Laravel validation errors come in data.errors (object of arrays)
    // Laravel auth errors come in data.message
    const normalised = {
      message: data.message || err.message || 'An unexpected error occurred.',
      errors:  data.errors  || {},
      status:  response?.status ?? 0,
    }

    return Promise.reject(normalised)
  }
)

export default api
