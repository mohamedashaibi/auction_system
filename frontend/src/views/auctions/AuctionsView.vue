<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Auctions</h1>
      <p class="mt-2 text-gray-600">Discover and participate in exciting auctions</p>
    </div>

    <!-- Filters -->
    <div class="bg-white shadow rounded-lg p-6 mb-8">
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div>
          <label for="status-filter" class="block text-sm font-medium text-gray-700">Status</label>
          <select
            id="status-filter"
            v-model="filters.status"
            @change="loadAuctions"
            class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-auction-500 focus:border-auction-500 sm:text-sm rounded-md"
          >
            <option value="">All Statuses</option>
            <option value="active">Active</option>
            <option value="scheduled">Scheduled</option>
            <option value="completed">Completed</option>
            <option value="paused">Paused</option>
          </select>
        </div>

        <div>
          <label for="type-filter" class="block text-sm font-medium text-gray-700">Type</label>
          <select
            id="type-filter"
            v-model="filters.type"
            @change="loadAuctions"
            class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-auction-500 focus:border-auction-500 sm:text-sm rounded-md"
          >
            <option value="">All Types</option>
            <option value="live">Live</option>
            <option value="online">Online</option>
            <option value="timed">Timed</option>
          </select>
        </div>

        <div>
          <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
          <input
            id="search"
            v-model="filters.search"
            @input="debouncedSearch"
            type="text"
            placeholder="Search auctions..."
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-auction-500 focus:border-auction-500 sm:text-sm"
          />
        </div>

        <div class="flex items-end">
          <button
            @click="clearFilters"
            class="w-full bg-gray-100 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-200 transition-colors"
          >
            Clear Filters
          </button>
        </div>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="auctionStore.loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-auction-600"></div>
    </div>

    <!-- Error State -->
    <div v-else-if="auctionStore.error" class="bg-red-50 border border-red-200 rounded-md p-4 mb-8">
      <div class="flex">
        <div class="flex-shrink-0">
          <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <div class="ml-3">
          <h3 class="text-sm font-medium text-red-800">Error loading auctions</h3>
          <p class="mt-1 text-sm text-red-700">{{ auctionStore.error }}</p>
        </div>
      </div>
    </div>

    <!-- Auctions Grid -->
    <div v-else-if="auctionStore.auctions.length > 0" class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <div
        v-for="auction in auctionStore.auctions"
        :key="auction.id"
        class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow"
      >
        <!-- Auction Image -->
        <div class="aspect-w-16 aspect-h-9">
          <img
            v-if="auction.images && auction.images.length > 0"
            :src="auction.images[0]"
            :alt="auction.title"
            class="w-full h-48 object-cover"
          />
          <div
            v-else
            class="w-full h-48 bg-gray-200 flex items-center justify-center"
          >
            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
          </div>
        </div>

        <!-- Auction Content -->
        <div class="p-6">
          <div class="flex items-center justify-between mb-2">
            <h3 class="text-lg font-semibold text-gray-900 truncate">{{ auction.title }}</h3>
            <span
              :class="{
                'bg-green-100 text-green-800': auction.status === 'active',
                'bg-blue-100 text-blue-800': auction.status === 'scheduled',
                'bg-gray-100 text-gray-800': auction.status === 'completed',
                'bg-yellow-100 text-yellow-800': auction.status === 'paused'
              }"
              class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
            >
              {{ auction.status }}
            </span>
          </div>

          <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ auction.description }}</p>

          <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
            <span>{{ auction.type }}</span>
            <span v-if="auction.location">{{ auction.location }}</span>
          </div>

          <div class="flex items-center justify-between mb-4">
            <div>
              <p class="text-sm text-gray-500">Current Bid</p>
              <p class="text-lg font-semibold text-gray-900">
                ${{ (auction.current_bid || auction.starting_price).toLocaleString() }}
              </p>
            </div>
            <div v-if="auction.bids_count" class="text-right">
              <p class="text-sm text-gray-500">{{ auction.bids_count }} bids</p>
            </div>
          </div>

          <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
            <div>
              <p>Start: {{ formatDate(auction.start_time) }}</p>
              <p>End: {{ formatDate(auction.end_time) }}</p>
            </div>
          </div>

          <div class="flex space-x-2">
            <router-link
              :to="`/auctions/${auction.id}`"
              class="flex-1 bg-auction-600 text-white text-center px-4 py-2 rounded-md hover:bg-auction-700 transition-colors"
            >
              View Details
            </router-link>
            <button
              v-if="auction.status === 'active'"
              class="px-4 py-2 border border-auction-600 text-auction-600 rounded-md hover:bg-auction-50 transition-colors"
            >
              Bid Now
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
      </svg>
      <h3 class="mt-2 text-sm font-medium text-gray-900">No auctions found</h3>
      <p class="mt-1 text-sm text-gray-500">Try adjusting your filters or check back later.</p>
    </div>

    <!-- Pagination -->
    <div v-if="auctionStore.pagination.last_page > 1" class="mt-8 flex items-center justify-between">
      <div class="flex-1 flex justify-between sm:hidden">
        <button
          @click="previousPage"
          :disabled="auctionStore.pagination.current_page === 1"
          class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          Previous
        </button>
        <button
          @click="nextPage"
          :disabled="auctionStore.pagination.current_page === auctionStore.pagination.last_page"
          class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          Next
        </button>
      </div>
      <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
        <div>
          <p class="text-sm text-gray-700">
            Showing
            <span class="font-medium">{{ (auctionStore.pagination.current_page - 1) * auctionStore.pagination.per_page + 1 }}</span>
            to
            <span class="font-medium">{{ Math.min(auctionStore.pagination.current_page * auctionStore.pagination.per_page, auctionStore.pagination.total) }}</span>
            of
            <span class="font-medium">{{ auctionStore.pagination.total }}</span>
            results
          </p>
        </div>
        <div>
          <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
            <button
              @click="previousPage"
              :disabled="auctionStore.pagination.current_page === 1"
              class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              Previous
            </button>
            <button
              @click="nextPage"
              :disabled="auctionStore.pagination.current_page === auctionStore.pagination.last_page"
              class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              Next
            </button>
          </nav>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, watch } from 'vue'
import { useAuctionStore } from '@/stores/auction'
import { debounce } from 'lodash-es'

const auctionStore = useAuctionStore()

const filters = ref({
  status: '',
  type: '',
  search: ''
})

const loadAuctions = async () => {
  try {
    await auctionStore.getAuctions({
      status: filters.value.status || undefined,
      type: filters.value.type || undefined,
      search: filters.value.search || undefined,
      page: auctionStore.pagination.current_page,
      per_page: 12
    })
  } catch (error) {
    console.error('Error loading auctions:', error)
  }
}

const debouncedSearch = debounce(() => {
  loadAuctions()
}, 500)

const clearFilters = () => {
  filters.value = {
    status: '',
    type: '',
    search: ''
  }
  loadAuctions()
}

const previousPage = () => {
  if (auctionStore.pagination.current_page > 1) {
    auctionStore.pagination.current_page--
    loadAuctions()
  }
}

const nextPage = () => {
  if (auctionStore.pagination.current_page < auctionStore.pagination.last_page) {
    auctionStore.pagination.current_page++
    loadAuctions()
  }
}

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

onMounted(() => {
  loadAuctions()
})
</script>
