<template>
  <div class="card">
    <h1>Đăng nhập</h1>

    <form @submit.prevent="onSubmit" class="form">
      <label>Email</label>
      <input v-model.trim="email" type="email" required />

      <label>Mật khẩu</label>
      <input v-model="password" type="password" required minlength="6" />

      <p v-if="auth.error" class="error">{{ auth.error }}</p>

      <button :disabled="auth.status === 'loading'">
        {{ auth.status === 'loading' ? 'Đang đăng nhập...' : 'Đăng nhập' }}
      </button>
    </form>

    <p class="hint">
      Chưa có tài khoản?
      <RouterLink to="/register">Đăng ký</RouterLink>
    </p>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useRouter, useRoute } from 'vue-router'

const email = ref('')
const password = ref('')
const auth = useAuthStore()
const router = useRouter()
const route = useRoute()

const onSubmit = async () => {
  try {
    await auth.login({ email: email.value, password: password.value })
    router.push(route.query.redirect || '/')
  } catch (e) {
    // lỗi đã set trong store.auth.error
  }
}
</script>

<style scoped>
.card { border: 1px solid #eee; padding: 16px; border-radius: 12px; }
.form { display: grid; gap: 8px; margin-top: 12px; }
input { padding: 8px; border: 1px solid #ddd; border-radius: 8px; }
button { padding: 10px 14px; border-radius: 10px; border: 1px solid #ddd; }
.error { color: #c0392b; margin: 6px 0; }
.hint { margin-top: 10px; }
</style>
