<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">My Bids</h1>
      <p class="mt-2 text-gray-600">Track your bidding activity and history</p>
    </div>

    <!-- Loading State -->
    <div v-if="bidStore.loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-auction-600"></div>
    </div>

    <!-- Error State -->
    <div v-else-if="bidStore.error" class="bg-red-50 border border-red-200 rounded-md p-4 mb-8">
      <div class="flex">
        <div class="flex-shrink-0">
          <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <div class="ml-3">
          <h3 class="text-sm font-medium text-red-800">Error loading bids</h3>
          <p class="mt-1 text-sm text-red-700">{{ bidStore.error }}</p>
        </div>
      </div>
    </div>

    <!-- Bids List -->
    <div v-else-if="bidStore.bids.length > 0" class="space-y-6">
      <div
        v-for="bid in bidStore.bids"
        :key="bid.id"
        class="bg-white shadow rounded-lg overflow-hidden"
      >
        <div class="px-6 py-4">
          <div class="flex items-center justify-between">
            <div class="flex-1">
              <div class="flex items-center space-x-4">
                <div>
                  <h3 class="text-lg font-semibold text-gray-900">
                    {{ bid.lot?.title || `Lot #${bid.lot_id}` }}
                  </h3>
                  <p v-if="bid.lot?.lot_number" class="text-sm text-auction-600">
                    Lot #{{ bid.lot.lot_number }}
                  </p>
                </div>
                <span
                  :class="{
                    'bg-green-100 text-green-800': bid.status === 'winning',
                    'bg-red-100 text-red-800': bid.status === 'outbid',
                    'bg-blue-100 text-blue-800': bid.status === 'active',
                    'bg-gray-100 text-gray-800': bid.status === 'cancelled'
                  }"
                  class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                >
                  {{ bid.status }}
                </span>
              </div>
              
              <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                  <dt class="text-sm font-medium text-gray-500">Bid Amount</dt>
                  <dd class="text-lg font-semibold text-gray-900">${{ bid.amount.toLocaleString() }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Bid Type</dt>
                  <dd class="text-sm text-gray-900 capitalize">{{ bid.type }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Bid Time</dt>
                  <dd class="text-sm text-gray-900">{{ formatDate(bid.bid_time) }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Lot Current Bid</dt>
                  <dd class="text-sm text-gray-900">${{ (bid.lot?.current_bid || 0).toLocaleString() }}</dd>
                </div>
              </div>

              <div v-if="bid.notes" class="mt-3">
                <dt class="text-sm font-medium text-gray-500">Notes</dt>
                <dd class="text-sm text-gray-900">{{ bid.notes }}</dd>
              </div>
            </div>

            <div class="ml-6 flex-shrink-0 flex space-x-2">
              <router-link
                :to="`/lots/${bid.lot_id}`"
                class="bg-auction-600 text-white px-4 py-2 rounded-md hover:bg-auction-700 transition-colors text-sm"
              >
                View Lot
              </router-link>
              <button
                v-if="bid.status === 'active'"
                @click="cancelBid(bid.id)"
                class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors text-sm"
              >
                Cancel Bid
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
      </svg>
      <h3 class="mt-2 text-sm font-medium text-gray-900">No bids found</h3>
      <p class="mt-1 text-sm text-gray-500">You haven't placed any bids yet.</p>
      <div class="mt-6">
        <router-link
          to="/auctions"
          class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-auction-600 hover:bg-auction-700"
        >
          Browse Auctions
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import { useBidStore } from '@/stores/bid'

const bidStore = useBidStore()

const cancelBid = async (bidId: number) => {
  if (confirm('Are you sure you want to cancel this bid?')) {
    try {
      await bidStore.cancelBid(bidId)
      // Reload bids to update the list
      await bidStore.getUserBids()
    } catch (error) {
      console.error('Error cancelling bid:', error)
    }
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
  bidStore.getUserBids()
})
</script>
