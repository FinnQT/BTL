import { createApp } from 'vue'
import { createPinia } from 'pinia'

import App from './App.vue'
import router from './router'
import piniaPersist from 'pinia-plugin-persistedstate'

const pinia = createPinia()
pinia.use(piniaPersist) // giúp lưu state (token, user) vào localStorage

createApp(App).use(pinia).use(router).mount('#app')