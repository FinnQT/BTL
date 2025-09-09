import { defineStore } from 'pinia'
import api from '@/utils/api'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,      // object người dùng (tùy backend)
    token: null,     // JWT / access_token
    status: 'idle',  // 'idle' | 'loading' | 'success' | 'error'
    error: null,
  }),
  getters: {
    isAuthenticated: (s) => !!s.token,
  },
  actions: {
    async login({ email, password }) {
      this.status = 'loading'
      this.error = null
      try {
        // ✅ Khuyến nghị: backend nhận POST body JSON
        const res = await api.post('/auth/login', { email, password })
        // Tùy structure backend. Ví dụ JWT thường trả 'access_token'
        const { access_token, token, user } = res.data

        this.token = access_token || token // bắt 1 trong 2 key
        this.user = user || { email }      // nếu backend chưa trả user
        this.status = 'success'
      } catch (e) {
        this.status = 'error'
        this.error = e.response?.data?.message || 'Đăng nhập thất bại'
        throw e
      }
    },

    async register({ name, email, password, password_confirmation }) {
      this.status = 'loading'
      this.error = null
      try {
        const res = await api.post('/auth/register', {
          name, email, password, password_confirmation
        })
        this.status = 'success'
        return res.data // có thể hiển thị thông báo "Đăng ký thành công"
      } catch (e) {
        this.status = 'error'
        this.error = e.response?.data?.message || 'Đăng ký thất bại'
        throw e
      }
    },

    logout() {
      this.user = null
      this.token = null
      this.status = 'idle'
      this.error = null
    },
  },
  // Lưu (persist) những trường này vào localStorage
  persist: {
    paths: ['token', 'user'],
  },
})
