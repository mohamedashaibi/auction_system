<script setup lang="ts">
import { onMounted, computed } from 'vue'
import { useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import AppHeader from '@/components/layout/AppHeader.vue'
import AppFooter from '@/components/layout/AppFooter.vue'

const authStore = useAuthStore()
const route = useRoute()

// Check if current route is a management route
const isManagementRoute = computed(() => {
  return route.path.startsWith('/management')
})

onMounted(() => {
  authStore.initializeAuth()
})
</script>

<template>
  <!-- Management Layout -->
  <div v-if="isManagementRoute" class="min-h-screen">
    <RouterView />
  </div>
  
  <!-- Public Website Layout -->
  <div v-else class="min-h-screen bg-gray-50 flex flex-col">
    <AppHeader />
    
    <main class="flex-1">
      <RouterView />
    </main>
    
    <AppFooter />
  </div>
</template>
