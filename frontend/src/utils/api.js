import axios from 'axios'
import { useAuthStore } from '@/stores/auth'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000/api',
  timeout: 10000,
})

// Gắn token vào mọi request nếu có
api.interceptors.request.use((config) => {
  const auth = useAuthStore()
  if (auth?.token) {
    config.headers.Authorization = `Bearer ${auth.token}`
  }
  return config
})

// Bắt 401 → auto logout và chuyển về /login
api.interceptors.response.use(
  (res) => res,
  (error) => {
    const auth = useAuthStore()
    if (error.response?.status === 401 && auth?.isAuthenticated) {
      auth.logout()
      window.location.href = '/login'
    }
    return Promise.reject(error)
  }
)

export default api
