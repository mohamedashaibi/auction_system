<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">My Payments</h1>
      <p class="mt-2 text-gray-600">Track your payment history and transactions</p>
    </div>

    <!-- Loading State -->
    <div v-if="paymentStore.loading" class="flex justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-auction-600"></div>
    </div>

    <!-- Error State -->
    <div v-else-if="paymentStore.error" class="bg-red-50 border border-red-200 rounded-md p-4 mb-8">
      <div class="flex">
        <div class="flex-shrink-0">
          <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <div class="ml-3">
          <h3 class="text-sm font-medium text-red-800">Error loading payments</h3>
          <p class="mt-1 text-sm text-red-700">{{ paymentStore.error }}</p>
        </div>
      </div>
    </div>

    <!-- Payments List -->
    <div v-else-if="paymentStore.payments.length > 0" class="space-y-6">
      <div
        v-for="payment in paymentStore.payments"
        :key="payment.id"
        class="bg-white shadow rounded-lg overflow-hidden"
      >
        <div class="px-6 py-4">
          <div class="flex items-center justify-between">
            <div class="flex-1">
              <div class="flex items-center space-x-4">
                <div>
                  <h3 class="text-lg font-semibold text-gray-900">
                    {{ payment.lot?.title || `Lot #${payment.lot_id}` }}
                  </h3>
                  <p v-if="payment.lot?.lot_number" class="text-sm text-auction-600">
                    Lot #{{ payment.lot.lot_number }}
                  </p>
                </div>
                <span
                  :class="{
                    'bg-green-100 text-green-800': payment.status === 'completed',
                    'bg-yellow-100 text-yellow-800': payment.status === 'pending',
                    'bg-blue-100 text-blue-800': payment.status === 'processing',
                    'bg-red-100 text-red-800': payment.status === 'failed',
                    'bg-gray-100 text-gray-800': payment.status === 'refunded'
                  }"
                  class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                >
                  {{ payment.status }}
                </span>
              </div>
              
              <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                  <dt class="text-sm font-medium text-gray-500">Amount</dt>
                  <dd class="text-lg font-semibold text-gray-900">
                    {{ payment.currency }} {{ payment.amount.toLocaleString() }}
                  </dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Payment Method</dt>
                  <dd class="text-sm text-gray-900 capitalize">{{ payment.payment_method.replace('_', ' ') }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Transaction ID</dt>
                  <dd class="text-sm text-gray-900 font-mono">{{ payment.transaction_id || 'N/A' }}</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Date</dt>
                  <dd class="text-sm text-gray-900">{{ formatDate(payment.created_at) }}</dd>
                </div>
              </div>

              <div v-if="payment.notes" class="mt-3">
                <dt class="text-sm font-medium text-gray-500">Notes</dt>
                <dd class="text-sm text-gray-900">{{ payment.notes }}</dd>
              </div>
            </div>

            <div class="ml-6 flex-shrink-0 flex space-x-2">
              <router-link
                :to="`/lots/${payment.lot_id}`"
                class="bg-auction-600 text-white px-4 py-2 rounded-md hover:bg-auction-700 transition-colors text-sm"
              >
                View Lot
              </router-link>
              <button
                v-if="payment.status === 'pending'"
                @click="processPayment(payment.id)"
                class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors text-sm"
              >
                Process
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
      </svg>
      <h3 class="mt-2 text-sm font-medium text-gray-900">No payments found</h3>
      <p class="mt-1 text-sm text-gray-500">You haven't made any payments yet.</p>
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
import { usePaymentStore } from '@/stores/payment'

const paymentStore = usePaymentStore()

const processPayment = async (paymentId: number) => {
  try {
    await paymentStore.processPayment(paymentId)
    // Reload payments to update the list
    await paymentStore.getUserPayments()
  } catch (error) {
    console.error('Error processing payment:', error)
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
  paymentStore.getUserPayments()
})
</script>
