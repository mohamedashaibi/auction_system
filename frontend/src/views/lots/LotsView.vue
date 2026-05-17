<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Lots</h1>
      <p class="mt-2 text-gray-600">Browse available auction lots and discover unique items</p>
    </div>

    <!-- Filters -->
    <div class="bg-white shadow rounded-lg p-6 mb-8">
      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <div>
          <label for="status-filter" class="block text-sm font-medium text-gray-700">Status</label>
          <select
            id="status-filter"
            v-model="filters.status"
            @change="loadLots"
            class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-auction-500 focus:border-auction-500 sm:text-sm rounded-md"
          >
            <option value="">All Statuses</option>
            <option value="active">Active</option>
            <option value="sold">Sold</option>
            <option value="draft">Draft</option>
            <option value="withdrawn">Withdrawn</option>
          </select>
        </div>

        <div>
          <label for="artist-filter" class="block text-sm font-medium text-gray-700">Artist</label>
          <input
            id="artist-filter"
            v-model="filters.artist"
            @input="debouncedSearch"
            type="text"
            placeholder="Search by artist..."
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-auction-500 focus:border-auction-500 sm:text-sm"
          />
        </div>

        <div>
          <label for="medium-filter" class="block text-sm font-medium text-gray-700">Medium</label>
          <input
            id="medium-filter"
            v-model="filters.medium"
            @input="debouncedSearch"
            type="text"
            placeholder="Oil, Watercolor, etc."
            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-auction-500 focus:border-auction-500 sm:text-sm"
          />
        </div>

        <div>
          <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
          <input
            id="search"
            v-model="filters.search"
            @input="debouncedSearch"
            type="text"
            placeholder="Search lots..."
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
    <div v-if="lotStore.loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-auction-600"></div>
    </div>

    <!-- Error State -->
    <div v-else-if="lotStore.error" class="bg-red-50 border border-red-200 rounded-md p-4 mb-8">
      <div class="flex">
        <div class="flex-shrink-0">
          <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <div class="ml-3">
          <h3 class="text-sm font-medium text-red-800">Error loading lots</h3>
          <p class="mt-1 text-sm text-red-700">{{ lotStore.error }}</p>
        </div>
      </div>
    </div>

    <!-- Lots Grid -->
    <div v-else-if="lotStore.lots.length > 0" class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
      <div
        v-for="lot in lotStore.lots"
        :key="lot.id"
        class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow"
      >
        <!-- Lot Image -->
        <div class="aspect-w-16 aspect-h-9">
          <img
            v-if="lot.images && lot.images.length > 0"
            :src="lot.images[0]"
            :alt="lot.title"
            class="w-full h-48 object-cover"
          />
          <div
            v-else
            class="w-full h-48 bg-gray-200 flex items-center justify-center"
          >
            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
          </div>
        </div>

        <!-- Lot Content -->
        <div class="p-4">
          <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-medium text-auction-600">Lot #{{ lot.lot_number }}</span>
            <span
              :class="{
                'bg-green-100 text-green-800': lot.status === 'active',
                'bg-red-100 text-red-800': lot.status === 'sold',
                'bg-gray-100 text-gray-800': lot.status === 'draft',
                'bg-yellow-100 text-yellow-800': lot.status === 'withdrawn'
              }"
              class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium"
            >
              {{ lot.status }}
            </span>
          </div>

          <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">{{ lot.title }}</h3>
          
          <div v-if="lot.artist" class="text-sm text-gray-600 mb-2">
            <span class="font-medium">Artist:</span> {{ lot.artist }}
          </div>
          
          <div v-if="lot.year_created" class="text-sm text-gray-600 mb-2">
            <span class="font-medium">Year:</span> {{ lot.year_created }}
          </div>
          
          <div v-if="lot.medium" class="text-sm text-gray-600 mb-2">
            <span class="font-medium">Medium:</span> {{ lot.medium }}
          </div>

          <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ lot.description }}</p>

          <div class="flex items-center justify-between mb-4">
            <div>
              <p class="text-sm text-gray-500">Current Bid</p>
              <p class="text-lg font-semibold text-gray-900">
                ${{ (lot.current_bid || lot.starting_price).toLocaleString() }}
              </p>
            </div>
            <div v-if="lot.bids_count" class="text-right">
              <p class="text-sm text-gray-500">{{ lot.bids_count }} bids</p>
            </div>
          </div>

          <div v-if="lot.estimated_range" class="text-sm text-gray-500 mb-4">
            <span class="font-medium">Estimate:</span> {{ lot.estimated_range }}
          </div>

          <div class="flex space-x-2">
            <router-link
              :to="`/lots/${lot.id}`"
              class="flex-1 bg-auction-600 text-white text-center px-4 py-2 rounded-md hover:bg-auction-700 transition-colors text-sm"
            >
              View Details
            </router-link>
            <button
              v-if="lot.status === 'active'"
              class="px-4 py-2 border border-auction-600 text-auction-600 rounded-md hover:bg-auction-50 transition-colors text-sm"
            >
              Bid
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
      </svg>
      <h3 class="mt-2 text-sm font-medium text-gray-900">No lots found</h3>
      <p class="mt-1 text-sm text-gray-500">Try adjusting your filters or check back later.</p>
    </div>

    <!-- Pagination -->
    <div v-if="lotStore.pagination.last_page > 1" class="mt-8 flex items-center justify-between">
      <div class="flex-1 flex justify-between sm:hidden">
        <button
          @click="previousPage"
          :disabled="lotStore.pagination.current_page === 1"
          class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          Previous
        </button>
        <button
          @click="nextPage"
          :disabled="lotStore.pagination.current_page === lotStore.pagination.last_page"
          class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          Next
        </button>
      </div>
      <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
        <div>
          <p class="text-sm text-gray-700">
            Showing
            <span class="font-medium">{{ (lotStore.pagination.current_page - 1) * lotStore.pagination.per_page + 1 }}</span>
            to
            <span class="font-medium">{{ Math.min(lotStore.pagination.current_page * lotStore.pagination.per_page, lotStore.pagination.total) }}</span>
            of
            <span class="font-medium">{{ lotStore.pagination.total }}</span>
            results
          </p>
        </div>
        <div>
          <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
            <button
              @click="previousPage"
              :disabled="lotStore.pagination.current_page === 1"
              class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              Previous
            </button>
            <button
              @click="nextPage"
              :disabled="lotStore.pagination.current_page === lotStore.pagination.last_page"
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
import { ref, onMounted } from 'vue'
import { useLotStore } from '@/stores/lot'
import { debounce } from 'lodash-es'

const lotStore = useLotStore()

const filters = ref({
  status: '',
  artist: '',
  medium: '',
  search: ''
})

const loadLots = async () => {
  try {
    await lotStore.getLots({
      status: filters.value.status || undefined,
      artist: filters.value.artist || undefined,
      medium: filters.value.medium || undefined,
      search: filters.value.search || undefined,
      page: lotStore.pagination.current_page,
      per_page: 12
    })
  } catch (error) {
    console.error('Error loading lots:', error)
  }
}

const debouncedSearch = debounce(() => {
  loadLots()
}, 500)

const clearFilters = () => {
  filters.value = {
    status: '',
    artist: '',
    medium: '',
    search: ''
  }
  loadLots()
}

const previousPage = () => {
  if (lotStore.pagination.current_page > 1) {
    lotStore.pagination.current_page--
    loadLots()
  }
}

const nextPage = () => {
  if (lotStore.pagination.current_page < lotStore.pagination.last_page) {
    lotStore.pagination.current_page++
    loadLots()
  }
}

onMounted(() => {
  loadLots()
})
</script>
