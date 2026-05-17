<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Categories</h1>
      <p class="mt-2 text-gray-600">Browse auction categories and discover items by type</p>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-auction-600"></div>
    </div>

    <!-- Categories Grid -->
    <div v-else class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
      <div
        v-for="category in categories"
        :key="category.id"
        class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow"
      >
        <div class="p-6">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">{{ category.name }}</h3>
            <span
              :class="{
                'bg-green-100 text-green-800': category.is_active,
                'bg-gray-100 text-gray-800': !category.is_active
              }"
              class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
            >
              {{ category.is_active ? 'Active' : 'Inactive' }}
            </span>
          </div>
          
          <p v-if="category.description" class="text-gray-600 text-sm mb-4 line-clamp-2">
            {{ category.description }}
          </p>
          
          <div class="flex items-center justify-between">
            <span class="text-sm text-gray-500">
              {{ category.children?.length || 0 }} subcategories
            </span>
            <router-link
              :to="`/auctions?category=${category.name}`"
              class="text-auction-600 hover:text-auction-700 text-sm font-medium"
            >
              View Auctions →
            </router-link>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-if="!loading && categories.length === 0" class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
      </svg>
      <h3 class="mt-2 text-sm font-medium text-gray-900">No categories found</h3>
      <p class="mt-1 text-sm text-gray-500">Categories will appear here once they are added.</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { categoryService, type Category } from '@/services/category'

const loading = ref(false)
const categories = ref<Category[]>([])

const loadCategories = async () => {
  loading.value = true
  try {
    const response = await categoryService.getCategoryTree()
    categories.value = response.data
  } catch (error) {
    console.error('Error loading categories:', error)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  loadCategories()
})
</script>
