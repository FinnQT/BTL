<template>
  <div class="card">
    <h1>Trang chủ</h1>
    <p>Xin chào, <b>{{ displayName }}</b> 👋</p>

    <section class="box">
      <p>Đây là trang được bảo vệ. Bạn chỉ vào được khi có <code>token</code>.</p>
      <button @click="logout">Đăng xuất</button>
    </section>
  </div>
</template>

<script setup>
import { onMounted, computed } from 'vue'
import { watch } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'

const auth = useAuthStore()
const router = useRouter()

const displayName = computed(() => auth.user?.name || auth.user?.email || 'User')

onMounted(() => {
  console.log('User hiện tại:', auth.user)
})


const logout = () => {
  auth.logout()
  router.push('/login')
}
</script>

<style scoped>
.card { border: 1px solid #eee; padding: 16px; border-radius: 12px; }
.box { margin-top: 12px; display: grid; gap: 10px; }
button { width: fit-content; padding: 10px 14px; border: 1px solid #ddd; border-radius: 10px; }
</style>
