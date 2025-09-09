<template>
  <div class="card">
    <h1>Đăng ký</h1>

    <form @submit.prevent="onSubmit" class="form">
      <label>Họ tên</label>
      <input v-model.trim="name" required />

      <label>Email</label>
      <input v-model.trim="email" type="email" required />

      <label>Mật khẩu</label>
      <input v-model="password" type="password" required minlength="6" />

      <label>Nhập lại mật khẩu</label>
      <input v-model="password_confirmation" type="password" required minlength="6" />

      <p v-if="auth.error" class="error">{{ auth.error }}</p>
      <p v-if="success" class="success">Đăng ký thành công! Vui lòng đăng nhập.</p>

      <button :disabled="auth.status === 'loading'">
        {{ auth.status === 'loading' ? 'Đang xử lý...' : 'Tạo tài khoản' }}
      </button>
    </form>

    <p class="hint">
      Đã có tài khoản?
      <RouterLink to="/login">Đăng nhập</RouterLink>
    </p>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'

const name = ref('')
const email = ref('')
const password = ref('')
const password_confirmation = ref('')
const success = ref(false)

const auth = useAuthStore()
const router = useRouter()

const onSubmit = async () => {
  try {
    await auth.register({ name: name.value, email: email.value, password: password.value, password_confirmation: password_confirmation.value })
    success.value = true
    setTimeout(() => router.push('/login'), 800)
  } catch (e) {
    success.value = false
  }
}
</script>

<style scoped>
.card { border: 1px solid #eee; padding: 16px; border-radius: 12px; }
.form { display: grid; gap: 8px; margin-top: 12px; }
input { padding: 8px; border: 1px solid #ddd; border-radius: 8px; }
button { padding: 10px 14px; border-radius: 10px; border: 1px solid #ddd; }
.error { color: #c0392b; margin: 6px 0; }
.success { color: #16a34a; margin: 6px 0; }
.hint { margin-top: 10px; }
</style>
