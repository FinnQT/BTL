<template>
  <header class="topbar">
    <nav>
      <RouterLink v-if="!auth.isAuthenticated" to="/login">Đăng nhập</RouterLink>
      <RouterLink v-if="!auth.isAuthenticated" to="/register">Đăng ký</RouterLink>

      <RouterLink v-if="auth.isAuthenticated" to="/">Trang chủ</RouterLink>
      <button v-if="auth.isAuthenticated" @click="logout">Đăng xuất</button>
    </nav>
  </header>

  <main class="container">
    <RouterView />
  </main>
</template>

<script setup>
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'

const auth = useAuthStore()
const router = useRouter()

const logout = () => {
  auth.logout()
  router.push('/login')
}
</script>

<style>
.topbar { padding: 12px; border-bottom: 1px solid #eee; }
nav { display: flex; gap: 12px; align-items: center; }
.container { max-width: 640px; margin: 32px auto; padding: 0 16px; }
button { cursor: pointer; }
</style>
