<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Loading State -->
    <div v-if="auctionStore.loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-auction-600"></div>
    </div>

    <!-- Error State -->
    <div v-else-if="auctionStore.error" class="bg-red-50 border border-red-200 rounded-md p-4">
      <div class="flex">
        <div class="flex-shrink-0">
          <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <div class="ml-3">
          <h3 class="text-sm font-medium text-red-800">Error loading auction</h3>
          <p class="mt-1 text-sm text-red-700">{{ auctionStore.error }}</p>
        </div>
      </div>
    </div>

    <!-- Auction Details -->
    <div v-else-if="auctionStore.currentAuction" class="bg-white shadow-lg rounded-lg overflow-hidden">
      <!-- Auction Header -->
      <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ auctionStore.currentAuction.title }}</h1>
            <p class="mt-2 text-gray-600">{{ auctionStore.currentAuction.description }}</p>
          </div>
          <div class="text-right">
            <span
              :class="{
                'bg-green-100 text-green-800': auctionStore.currentAuction.status === 'active',
                'bg-blue-100 text-blue-800': auctionStore.currentAuction.status === 'scheduled',
                'bg-gray-100 text-gray-800': auctionStore.currentAuction.status === 'completed',
                'bg-yellow-100 text-yellow-800': auctionStore.currentAuction.status === 'paused'
              }"
              class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium"
            >
              {{ auctionStore.currentAuction.status }}
            </span>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 p-6">
        <!-- Main Content -->
        <div class="lg:col-span-2">
          <!-- Images -->
          <div v-if="auctionStore.currentAuction.images && auctionStore.currentAuction.images.length > 0" class="mb-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <img
                v-for="(image, index) in auctionStore.currentAuction.images"
                :key="index"
                :src="image"
                :alt="auctionStore.currentAuction.title"
                class="w-full h-64 object-cover rounded-lg"
              />
            </div>
          </div>

          <!-- Auction Information -->
          <div class="space-y-6">
            <div>
              <h3 class="text-lg font-semibold text-gray-900 mb-4">Auction Details</h3>
              <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <dt class="text-sm font-medium text-gray-500">Type</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ auctionStore.currentAuction.type }}</dd>
                </div>
                <div v-if="auctionStore.currentAuction.location">
                  <dt class="text-sm font-medium text-gray-500">Location</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ auctionStore.currentAuction.location }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Start Time</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ formatDate(auctionStore.currentAuction.start_time) }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">End Time</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ formatDate(auctionStore.currentAuction.end_time) }}</dd>
                </div>
                <div v-if="auctionStore.currentAuction.category">
                  <dt class="text-sm font-medium text-gray-500">Category</dt>
                  <dd class="mt-1 text-sm text-gray-900">{{ auctionStore.currentAuction.category }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Bid Increment</dt>
                  <dd class="mt-1 text-sm text-gray-900">${{ auctionStore.currentAuction.bid_increment.toLocaleString() }}</dd>
                </div>
              </dl>
            </div>

            <!-- Terms and Conditions -->
            <div v-if="auctionStore.currentAuction.terms_conditions">
              <h3 class="text-lg font-semibold text-gray-900 mb-4">Terms & Conditions</h3>
              <div class="prose max-w-none text-sm text-gray-600">
                <p>{{ auctionStore.currentAuction.terms_conditions }}</p>
              </div>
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
                <dd class="text-2xl font-bold text-gray-900">${{ auctionStore.currentAuction.starting_price.toLocaleString() }}</dd>
              </div>
              
              <div v-if="auctionStore.currentAuction.reserve_price">
                <dt class="text-sm font-medium text-gray-500">Reserve Price</dt>
                <dd class="text-lg font-semibold text-gray-900">${{ auctionStore.currentAuction.reserve_price.toLocaleString() }}</dd>
              </div>
              
              <div>
                <dt class="text-sm font-medium text-gray-500">Current Bid</dt>
                <dd class="text-2xl font-bold text-auction-600">
                  ${{ (auctionStore.currentAuction.current_bid || auctionStore.currentAuction.starting_price).toLocaleString() }}
                </dd>
              </div>
              
              <div v-if="auctionStore.currentAuction.bids_count">
                <dt class="text-sm font-medium text-gray-500">Total Bids</dt>
                <dd class="text-lg font-semibold text-gray-900">{{ auctionStore.currentAuction.bids_count }}</dd>
              </div>
            </div>

            <!-- Bidding Form -->
            <div v-if="auctionStore.currentAuction.status === 'active' && authStore.isAuthenticated">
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
                      :step="auctionStore.currentAuction.bid_increment"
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

            <!-- Auction Not Active -->
            <div v-else-if="auctionStore.currentAuction.status !== 'active'" class="text-center">
              <p class="text-sm text-gray-600">Bidding is not available for this auction</p>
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
import { useAuctionStore } from '@/stores/auction'
import { useBidStore } from '@/stores/bid'
import { useAuthStore } from '@/stores/auth'

const route = useRoute()
const auctionStore = useAuctionStore()
const bidStore = useBidStore()
const authStore = useAuthStore()

const bidAmount = ref(0)
const bidType = ref('online')
const bidNotes = ref('')
const bidError = ref('')

const minBidAmount = computed(() => {
  if (!auctionStore.currentAuction) return 0
  const currentBid = auctionStore.currentAuction.current_bid || auctionStore.currentAuction.starting_price
  return currentBid + auctionStore.currentAuction.bid_increment
})

const placeBid = async () => {
  if (!auctionStore.currentAuction) return
  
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
      lot_id: auctionStore.currentAuction.lot_id!
    })
    
    // Reset form
    bidAmount.value = minBidAmount.value
    bidNotes.value = ''
    
    // Reload auction to get updated bid count
    await auctionStore.getAuction(Number(route.params.id))
  } catch (error: any) {
    bidError.value = error.response?.data?.message || 'Failed to place bid'
  }
}

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

onMounted(async () => {
  const auctionId = Number(route.params.id)
  if (auctionId) {
    await auctionStore.getAuction(auctionId)
    if (auctionStore.currentAuction) {
      bidAmount.value = minBidAmount.value
    }
  }
})
</script>
