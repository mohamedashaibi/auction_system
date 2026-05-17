<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Loading State -->
    <div v-if="lotStore.loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-auction-600"></div>
    </div>

    <!-- Error State -->
    <div v-else-if="lotStore.error" class="bg-red-50 border border-red-200 rounded-md p-4">
      <div class="flex">
        <div class="flex-shrink-0">
          <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <div class="ml-3">
          <h3 class="text-sm font-medium text-red-800">Error loading lot</h3>
          <p class="mt-1 text-sm text-red-700">{{ lotStore.error }}</p>
        </div>
      </div>
    </div>

    <!-- Lot Details -->
    <div v-else-if="lotStore.currentLot" class="bg-white shadow-lg rounded-lg overflow-hidden">
      <!-- Lot Header -->
      <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex items-center justify-between">
          <div>
            <div class="flex items-center space-x-4 mb-2">
              <span class="text-lg font-medium text-auction-600">Lot #{{ lotStore.currentLot.lot_number }}</span>
              <span
                :class="{
                  'bg-green-100 text-green-800': lotStore.currentLot.status === 'active',
                  'bg-red-100 text-red-800': lotStore.currentLot.status === 'sold',
                  'bg-gray-100 text-gray-800': lotStore.currentLot.status === 'draft',
                  'bg-yellow-100 text-yellow-800': lotStore.currentLot.status === 'withdrawn'
                }"
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
              >
                {{ lotStore.currentLot.status }}
              </span>
            </div>
            <h1 class="text-3xl font-bold text-gray-900">{{ lotStore.currentLot.title }}</h1>
            <p v-if="lotStore.currentLot.artist" class="mt-1 text-lg text-gray-600">by {{ lotStore.currentLot.artist }}</p>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 p-6">
        <!-- Main Content -->
        <div class="lg:col-span-2">
          <!-- Images -->
          <div v-if="lotStore.currentLot.images && lotStore.currentLot.images.length > 0" class="mb-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <img
                v-for="(image, index) in lotStore.currentLot.images"
                :key="index"
                :src="image"
                :alt="lotStore.currentLot.title"
                class="w-full h-64 object-cover rounded-lg"
              />
            </div>
          </div>

          <!-- Lot Information -->
          <div class="space-y-6">
            <div>
              <h3 class="text-lg font-semibold text-gray-900 mb-4">Lot Details</h3>
              <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div v-if="lotStore.currentLot.artist">
                  <dt class="text-sm font-medium text-gray-500">Artist</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ lotStore.currentLot.artist }}</dd>
                </div>
                <div v-if="lotStore.currentLot.year_created">
                  <dt class="text-sm font-medium text-gray-500">Year Created</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ lotStore.currentLot.year_created }}</dd>
                </div>
                <div v-if="lotStore.currentLot.medium">
                  <dt class="text-sm font-medium text-gray-500">Medium</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ lotStore.currentLot.medium }}</dd>
                </div>
                <div v-if="lotStore.currentLot.dimensions">
                  <dt class="text-sm font-medium text-gray-500">Dimensions</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ lotStore.currentLot.dimensions }}</dd>
                </div>
                <div v-if="lotStore.currentLot.estimated_range">
                  <dt class="text-sm font-medium text-gray-500">Estimate</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ lotStore.currentLot.estimated_range }}</dd>
                </div>
              </dl>
            </div>

            <!-- Description -->
            <div>
              <h3 class="text-lg font-semibold text-gray-900 mb-4">Description</h3>
              <div class="prose max-w-none text-sm text-gray-600">
                <p>{{ lotStore.currentLot.description }}</p>
              </div>
            </div>

            <!-- Condition Report -->
            <div v-if="lotStore.currentLot.condition_report">
              <h3 class="text-lg font-semibold text-gray-900 mb-4">Condition Report</h3>
              <div class="prose max-w-none text-sm text-gray-600">
                <p>{{ lotStore.currentLot.condition_report }}</p>
              </div>
            </div>

            <!-- Provenance -->
            <div v-if="lotStore.currentLot.provenance && lotStore.currentLot.provenance.length > 0">
              <h3 class="text-lg font-semibold text-gray-900 mb-4">Provenance</h3>
              <ul class="list-disc list-inside text-sm text-gray-600 space-y-1">
                <li v-for="(item, index) in lotStore.currentLot.provenance" :key="index">
                  {{ item }}
                </li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Bidding Panel -->
        <div class="lg:col-span-1">
          <div class="bg-gray-50 rounded-lg p-6 sticky top-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Bidding Information</h3>
            
            <div class="space-y-4 mb-6">
              <div>
                <dt class="text-sm font-medium text-gray-500">Starting Price</dt>
                <dd class="text-2xl font-bold text-gray-900">${{ lotStore.currentLot.starting_price.toLocaleString() }}</dd>
              </div>
              
              <div v-if="lotStore.currentLot.reserve_price">
                <dt class="text-sm font-medium text-gray-500">Reserve Price</dt>
                <dd class="text-lg font-semibold text-gray-900">${{ lotStore.currentLot.reserve_price.toLocaleString() }}</dd>
              </div>
              
              <div>
                <dt class="text-sm font-medium text-gray-500">Current Bid</dt>
                <dd class="text-2xl font-bold text-auction-600">
                  ${{ (lotStore.currentLot.current_bid || lotStore.currentLot.starting_price).toLocaleString() }}
                </dd>
              </div>
              
              <div v-if="lotStore.currentLot.bids_count">
                <dt class="text-sm font-medium text-gray-500">Total Bids</dt>
                <dd class="text-lg font-semibold text-gray-900">{{ lotStore.currentLot.bids_count }}</dd>
              </div>

              <div v-if="lotStore.currentLot.auction">
                <dt class="text-sm font-medium text-gray-500">Auction</dt>
                <dd class="text-sm text-gray-900">
                  <router-link
                    :to="`/auctions/${lotStore.currentLot.auction.id}`"
                    class="text-auction-600 hover:text-auction-700"
                  >
                    {{ lotStore.currentLot.auction.title }}
                  </router-link>
                </dd>
                <dd class="text-xs text-gray-500">
                  {{ formatDate(lotStore.currentLot.auction.start_time) }} - {{ formatDate(lotStore.currentLot.auction.end_time) }}
                </dd>
              </div>
            </div>

            <!-- Bidding Form -->
            <div v-if="lotStore.currentLot.status === 'active' && authStore.isAuthenticated">
              <form @submit.prevent="placeBid" class="space-y-4">
                <div>
                  <label for="bid-amount" class="block text-sm font-medium text-gray-700">Bid Amount</label>
                  <div class="mt-1 relative rounded-md shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                      <span class="text-gray-500 sm:text-sm">$</span>
                    </div>
                    <input
                      id="bid-amount"
                      v-model.number="bidAmount"
                      type="number"
                      :min="minBidAmount"
                      :step="lotStore.currentLot.bid_increment"
                      required
                      class="focus:ring-auction-500 focus:border-auction-500 block w-full pl-7 pr-12 sm:text-sm border-gray-300 rounded-md"
                      :class="{ 'border-red-300 focus:ring-red-500 focus:border-red-500': bidError }"
                    />
                  </div>
                  <p v-if="bidError" class="mt-1 text-sm text-red-600">{{ bidError }}</p>
                  <p class="mt-1 text-sm text-gray-500">
                    Minimum bid: ${{ minBidAmount.toLocaleString() }}
                  </p>
                </div>

                <div>
                  <label for="bid-type" class="block text-sm font-medium text-gray-700">Bid Type</label>
                  <select
                    id="bid-type"
                    v-model="bidType"
                    class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-auction-500 focus:border-auction-500 sm:text-sm rounded-md"
                  >
                    <option value="online">Online</option>
                    <option value="proxy">Proxy</option>
                    <option value="phone">Phone</option>
                  </select>
                </div>

                <div>
                  <label for="bid-notes" class="block text-sm font-medium text-gray-700">Notes (Optional)</label>
                  <textarea
                    id="bid-notes"
                    v-model="bidNotes"
                    rows="3"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-auction-500 focus:border-auction-500 sm:text-sm"
                  />
                </div>

                <button
                  type="submit"
                  :disabled="bidStore.loading"
                  class="w-full bg-auction-600 text-white py-2 px-4 rounded-md hover:bg-auction-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-auction-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                >
                  {{ bidStore.loading ? 'Placing Bid...' : 'Place Bid' }}
                </button>
              </form>
            </div>

            <!-- Not Authenticated -->
            <div v-else-if="!authStore.isAuthenticated" class="text-center">
              <p class="text-sm text-gray-600 mb-4">Please sign in to place bids</p>
              <router-link
                to="/login"
                class="w-full bg-auction-600 text-white py-2 px-4 rounded-md hover:bg-auction-700 transition-colors inline-block"
              >
                Sign In
              </router-link>
            </div>

            <!-- Lot Not Active -->
            <div v-else-if="lotStore.currentLot.status !== 'active'" class="text-center">
              <p class="text-sm text-gray-600">Bidding is not available for this lot</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useLotStore } from '@/stores/lot'
import { useBidStore } from '@/stores/bid'
import { useAuthStore } from '@/stores/auth'

const route = useRoute()
const lotStore = useLotStore()
const bidStore = useBidStore()
const authStore = useAuthStore()

const bidAmount = ref(0)
const bidType = ref('online')
const bidNotes = ref('')
const bidError = ref('')

const minBidAmount = computed(() => {
  if (!lotStore.currentLot) return 0
  const currentBid = lotStore.currentLot.current_bid || lotStore.currentLot.starting_price
  return currentBid + lotStore.currentLot.bid_increment
})

const placeBid = async () => {
  if (!lotStore.currentLot) return
  
  bidError.value = ''
  
  if (bidAmount.value < minBidAmount.value) {
    bidError.value = `Bid must be at least $${minBidAmount.value.toLocaleString()}`
    return
  }

  try {
    await bidStore.createBid({
      amount: bidAmount.value,
      type: bidType.value as 'online' | 'proxy' | 'phone',
      notes: bidNotes.value || undefined,
      lot_id: lotStore.currentLot.id
    })
    
    // Reset form
    bidAmount.value = minBidAmount.value
    bidNotes.value = ''
    
    // Reload lot to get updated bid count
    await lotStore.getLot(Number(route.params.id))
  } catch (error: any) {
    bidError.value = error.response?.data?.message || 'Failed to place bid'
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

onMounted(async () => {
  const lotId = Number(route.params.id)
  if (lotId) {
    await lotStore.getLot(lotId)
    if (lotStore.currentLot) {
      bidAmount.value = minBidAmount.value
    }
  }
})
</script>
