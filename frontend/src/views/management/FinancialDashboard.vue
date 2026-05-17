<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100">
    <!-- Header -->
    <div class="bg-white/80 backdrop-blur-xl shadow-xl border-b border-slate-200/50">
      <div class="max-w-7xl mx-auto px-6 lg:px-8 py-6">
        <div class="flex items-center justify-between">
          <div class="flex items-center space-x-4">
            <router-link to="/management" class="p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
              </svg>
            </router-link>
            <div>
              <h1 class="text-3xl font-bold text-slate-900">Financial Department</h1>
              <p class="text-slate-600">Handle payments, invoicing, deposits, and financial transactions</p>
            </div>
          </div>
          <div class="flex items-center space-x-4">
            <div class="text-right">
              <p class="text-sm text-slate-500">Department Manager</p>
              <p class="font-semibold text-slate-900">David Rodriguez</p>
            </div>
            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg">
              <span class="text-white font-bold text-lg">DR</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-8">
      <!-- Quick Stats -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-xl border border-slate-200/50 p-6">
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-slate-500">Total Revenue</p>
              <p class="text-2xl font-bold text-slate-900">${{ stats.totalRevenue.toLocaleString() }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-xl border border-slate-200/50 p-6">
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-slate-500">Pending Invoices</p>
              <p class="text-2xl font-bold text-slate-900">{{ stats.pendingInvoices }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-xl border border-slate-200/50 p-6">
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center shadow-lg">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-slate-500">Overdue Payments</p>
              <p class="text-2xl font-bold text-slate-900">{{ stats.overduePayments }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-xl border border-slate-200/50 p-6">
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-slate-500">Deposits Today</p>
              <p class="text-2xl font-bold text-slate-900">${{ stats.depositsToday.toLocaleString() }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Content Tabs -->
      <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl border border-slate-200/50 overflow-hidden">
        <div class="border-b border-slate-200">
          <nav class="flex space-x-8 px-8">
            <button
              v-for="tab in tabs"
              :key="tab.id"
              @click="activeTab = tab.id"
              :class="[
                'py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200',
                activeTab === tab.id
                  ? 'border-blue-500 text-blue-600'
                  : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'
              ]"
            >
              <div class="flex items-center space-x-2">
                <component :is="tab.icon" class="w-5 h-5" />
                <span>{{ tab.name }}</span>
                <span v-if="tab.count" class="bg-slate-100 text-slate-600 text-xs px-2 py-1 rounded-full">{{ tab.count }}</span>
              </div>
            </button>
          </nav>
        </div>

        <div class="p-8">
          <!-- Payment Processing Tab -->
          <div v-if="activeTab === 'payments'" class="space-y-6">
            <div class="flex items-center justify-between">
              <h3 class="text-xl font-semibold text-slate-900">Payment Processing</h3>
              <button class="px-4 py-2 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition-colors">
                Process Payments
              </button>
            </div>

            <div class="space-y-4">
              <div v-for="payment in payments" :key="payment.id" class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                <div class="flex items-center justify-between">
                  <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-slate-500 to-slate-600 rounded-xl flex items-center justify-center">
                      <span class="text-white font-bold">{{ payment.bidderName.charAt(0) }}</span>
                    </div>
                    <div>
                      <h4 class="text-lg font-semibold text-slate-900">{{ payment.bidderName }}</h4>
                      <p class="text-slate-600">{{ payment.lotTitle }}</p>
                      <p class="text-sm text-slate-500">Payment ID: {{ payment.id }}</p>
                    </div>
                  </div>
                  <div class="text-right">
                    <p class="text-2xl font-bold text-slate-900">${{ payment.amount.toLocaleString() }}</p>
                    <span :class="[
                      'px-3 py-1 text-xs font-medium rounded-full',
                      payment.status === 'completed' ? 'bg-green-100 text-green-800' :
                      payment.status === 'pending' ? 'bg-amber-100 text-amber-800' :
                      payment.status === 'failed' ? 'bg-red-100 text-red-800' :
                      'bg-slate-100 text-slate-800'
                    ]">
                      {{ payment.status }}
                    </span>
                  </div>
                  <div class="flex space-x-2 ml-4">
                    <button v-if="payment.status === 'pending'" @click="processPayment(payment.id)" :disabled="loading" class="px-4 py-2 bg-green-500 text-white rounded-xl hover:bg-green-600 transition-colors disabled:opacity-50">
                      Approve
                    </button>
                    <button v-if="payment.status === 'pending'" @click="rejectPayment(payment.id)" :disabled="loading" class="px-4 py-2 bg-red-500 text-white rounded-xl hover:bg-red-600 transition-colors disabled:opacity-50">
                      Reject
                    </button>
                    <button @click="viewPaymentDetails(payment)" class="px-4 py-2 bg-slate-500 text-white rounded-xl hover:bg-slate-600 transition-colors">
                      View Details
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Invoice Management Tab -->
          <div v-if="activeTab === 'invoices'" class="space-y-6">
            <div class="flex items-center justify-between">
              <h3 class="text-xl font-semibold text-slate-900">Invoice Management</h3>
              <button class="px-4 py-2 bg-green-500 text-white rounded-xl hover:bg-green-600 transition-colors">
                Generate Invoices
              </button>
            </div>

            <div class="space-y-4">
              <div v-for="invoice in invoices" :key="invoice.id" class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                <div class="flex items-center justify-between">
                  <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-3">
                      <h4 class="text-lg font-semibold text-slate-900">Invoice #{{ invoice.number }}</h4>
                      <span :class="[
                        'px-3 py-1 text-xs font-medium rounded-full',
                        invoice.status === 'paid' ? 'bg-green-100 text-green-800' :
                        invoice.status === 'pending' ? 'bg-amber-100 text-amber-800' :
                        invoice.status === 'overdue' ? 'bg-red-100 text-red-800' :
                        'bg-slate-100 text-slate-800'
                      ]">
                        {{ invoice.status }}
                      </span>
                    </div>
                    <p class="text-slate-600 mb-4">{{ invoice.clientName }}</p>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                      <div>
                        <p class="text-slate-500">Amount</p>
                        <p class="font-semibold text-slate-900">${{ invoice.amount.toLocaleString() }}</p>
                      </div>
                      <div>
                        <p class="text-slate-500">Due Date</p>
                        <p class="font-semibold text-slate-900">{{ invoice.dueDate }}</p>
                      </div>
                      <div>
                        <p class="text-slate-500">Created</p>
                        <p class="font-semibold text-slate-900">{{ invoice.createdDate }}</p>
                      </div>
                      <div>
                        <p class="text-slate-500">Type</p>
                        <p class="font-semibold text-slate-900">{{ invoice.type }}</p>
                      </div>
                    </div>
                  </div>
                  <div class="flex space-x-2 ml-4">
                    <button @click="sendInvoice(invoice.id)" :disabled="loading" class="px-4 py-2 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition-colors disabled:opacity-50">
                      Send Invoice
                    </button>
                    <button v-if="invoice.status === 'pending' || invoice.status === 'sent'" @click="markInvoicePaid(invoice.id)" :disabled="loading" class="px-4 py-2 bg-green-500 text-white rounded-xl hover:bg-green-600 transition-colors disabled:opacity-50">
                      Mark Paid
                    </button>
                    <button @click="viewInvoiceDetails(invoice)" class="px-4 py-2 bg-slate-500 text-white rounded-xl hover:bg-slate-600 transition-colors">
                      View Details
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Financial Reports Tab -->
          <div v-if="activeTab === 'reports'" class="space-y-6">
            <div class="flex items-center justify-between">
              <h3 class="text-xl font-semibold text-slate-900">Financial Reports</h3>
              <button class="px-4 py-2 bg-purple-500 text-white rounded-xl hover:bg-purple-600 transition-colors">
                Generate Report
              </button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
              <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                <h4 class="text-lg font-semibold text-slate-900 mb-4">Revenue Summary</h4>
                <div class="space-y-4">
                  <div class="flex justify-between">
                    <span class="text-slate-600">Total Revenue</span>
                    <span class="font-semibold text-slate-900">${{ reports.totalRevenue.toLocaleString() }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-slate-600">Commission Earned</span>
                    <span class="font-semibold text-slate-900">${{ reports.commissionEarned.toLocaleString() }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-slate-600">Fees Collected</span>
                    <span class="font-semibold text-slate-900">${{ reports.feesCollected.toLocaleString() }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-slate-600">Refunds Processed</span>
                    <span class="font-semibold text-slate-900">${{ reports.refundsProcessed.toLocaleString() }}</span>
                  </div>
                </div>
              </div>

              <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                <h4 class="text-lg font-semibold text-slate-900 mb-4">Payment Status</h4>
                <div class="space-y-4">
                  <div class="flex justify-between">
                    <span class="text-slate-600">Completed Payments</span>
                    <span class="font-semibold text-green-600">{{ reports.completedPayments }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-slate-600">Pending Payments</span>
                    <span class="font-semibold text-amber-600">{{ reports.pendingPayments }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-slate-600">Failed Payments</span>
                    <span class="font-semibold text-red-600">{{ reports.failedPayments }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-slate-600">Overdue Payments</span>
                    <span class="font-semibold text-red-600">{{ reports.overduePayments }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Payment Details Modal -->
    <div v-if="selectedPayment" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-2xl p-6 w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">Payment Details</h3>
        <div class="space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-slate-700">Payment ID</label>
              <p class="text-slate-900">{{ selectedPayment.id }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Status</label>
              <span :class="[
                'px-3 py-1 text-xs font-medium rounded-full',
                selectedPayment.status === 'completed' ? 'bg-green-100 text-green-800' :
                selectedPayment.status === 'pending' ? 'bg-amber-100 text-amber-800' :
                selectedPayment.status === 'failed' ? 'bg-red-100 text-red-800' :
                'bg-slate-100 text-slate-800'
              ]">
                {{ selectedPayment.status }}
              </span>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Bidder</label>
              <p class="text-slate-900">{{ selectedPayment.bidderName }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Email</label>
              <p class="text-slate-900">{{ selectedPayment.bidderEmail }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Lot Title</label>
              <p class="text-slate-900">{{ selectedPayment.lotTitle }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Lot ID</label>
              <p class="text-slate-900">{{ selectedPayment.lotId }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Amount</label>
              <p class="text-slate-900 font-semibold text-lg">${{ selectedPayment.amount.toLocaleString() }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Payment Method</label>
              <p class="text-slate-900">{{ selectedPayment.paymentMethod }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Commission</label>
              <p class="text-slate-900">${{ selectedPayment.commission.toLocaleString() }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Fees</label>
              <p class="text-slate-900">${{ selectedPayment.fees.toLocaleString() }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Created</label>
              <p class="text-slate-900">{{ formatDate(selectedPayment.createdAt) }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Due Date</label>
              <p class="text-slate-900">{{ formatDate(selectedPayment.dueDate) }}</p>
            </div>
          </div>
          <div v-if="selectedPayment.failureReason">
            <label class="block text-sm font-medium text-slate-700">Failure Reason</label>
            <p class="text-red-600">{{ selectedPayment.failureReason }}</p>
          </div>
        </div>
        <div class="flex justify-end mt-6 space-x-3">
          <button @click="selectedPayment = null" class="px-4 py-2 text-slate-600 hover:text-slate-800">Close</button>
          <button v-if="selectedPayment.status === 'pending'" @click="processPayment(selectedPayment.id)" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">Approve Payment</button>
        </div>
      </div>
    </div>

    <!-- Invoice Details Modal -->
    <div v-if="selectedInvoice" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-2xl p-6 w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">Invoice Details</h3>
        <div class="space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-slate-700">Invoice Number</label>
              <p class="text-slate-900">{{ selectedInvoice.number }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Status</label>
              <span :class="[
                'px-3 py-1 text-xs font-medium rounded-full',
                selectedInvoice.status === 'paid' ? 'bg-green-100 text-green-800' :
                selectedInvoice.status === 'pending' ? 'bg-amber-100 text-amber-800' :
                selectedInvoice.status === 'overdue' ? 'bg-red-100 text-red-800' :
                'bg-slate-100 text-slate-800'
              ]">
                {{ selectedInvoice.status }}
              </span>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Client</label>
              <p class="text-slate-900">{{ selectedInvoice.clientName }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Email</label>
              <p class="text-slate-900">{{ selectedInvoice.clientEmail }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Base Amount</label>
              <p class="text-slate-900">${{ selectedInvoice.amount.toLocaleString() }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Commission</label>
              <p class="text-slate-900">${{ selectedInvoice.commission.toLocaleString() }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Fees</label>
              <p class="text-slate-900">${{ selectedInvoice.fees.toLocaleString() }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Total Amount</label>
              <p class="text-slate-900 font-semibold text-lg">${{ selectedInvoice.totalAmount.toLocaleString() }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Due Date</label>
              <p class="text-slate-900">{{ selectedInvoice.dueDate }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Created Date</label>
              <p class="text-slate-900">{{ selectedInvoice.createdDate }}</p>
            </div>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Description</label>
            <p class="text-slate-900">{{ selectedInvoice.description }}</p>
          </div>
          <div v-if="selectedInvoice.paidDate">
            <label class="block text-sm font-medium text-slate-700">Paid Date</label>
            <p class="text-slate-900">{{ selectedInvoice.paidDate }}</p>
          </div>
        </div>
        <div class="flex justify-end mt-6 space-x-3">
          <button @click="selectedInvoice = null" class="px-4 py-2 text-slate-600 hover:text-slate-800">Close</button>
          <button v-if="selectedInvoice.status === 'pending'" @click="sendInvoice(selectedInvoice.id)" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">Send Invoice</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useAuthStore } from '@/stores/auth'

const authStore = useAuthStore()

const activeTab = ref('payments')
const loading = ref(false)
const showPaymentModal = ref(false)
const showInvoiceModal = ref(false)
const showRefundModal = ref(false)
const selectedPayment = ref(null)
const selectedInvoice = ref(null)

const tabs = [
  { id: 'payments', name: 'Payment Processing', icon: 'svg', count: computed(() => payments.value.length) },
  { id: 'invoices', name: 'Invoice Management', icon: 'svg', count: computed(() => invoices.value.length) },
  { id: 'reports', name: 'Financial Reports', icon: 'svg', count: 0 }
]

const stats = ref({
  totalRevenue: 125000,
  pendingInvoices: 8,
  overduePayments: 3,
  depositsToday: 15000
})

const payments = ref([
  {
    id: 'PAY-001',
    bidderName: 'Alice Johnson',
    bidderEmail: 'alice@example.com',
    lotTitle: 'Antique Victorian Mirror',
    lotId: 'LOT-001',
    amount: 2500,
    status: 'pending',
    paymentMethod: 'Credit Card',
    createdAt: '2024-01-15T10:30:00Z',
    dueDate: '2024-01-20T23:59:59Z',
    auctionId: 'AUCT-001',
    commission: 375,
    fees: 75
  },
  {
    id: 'PAY-002',
    bidderName: 'Bob Wilson',
    bidderEmail: 'bob@example.com',
    lotTitle: 'Vintage Rolex Submariner',
    lotId: 'LOT-002',
    amount: 15000,
    status: 'completed',
    paymentMethod: 'Bank Transfer',
    createdAt: '2024-01-14T14:20:00Z',
    completedAt: '2024-01-14T16:45:00Z',
    auctionId: 'AUCT-001',
    commission: 2250,
    fees: 300
  },
  {
    id: 'PAY-003',
    bidderName: 'Carol Davis',
    bidderEmail: 'carol@example.com',
    lotTitle: 'Picasso Lithograph',
    lotId: 'LOT-003',
    amount: 8500,
    status: 'failed',
    paymentMethod: 'Credit Card',
    createdAt: '2024-01-13T09:15:00Z',
    failedAt: '2024-01-13T09:18:00Z',
    failureReason: 'Insufficient funds',
    auctionId: 'AUCT-002',
    commission: 1275,
    fees: 170
  },
  {
    id: 'PAY-004',
    bidderName: 'David Brown',
    bidderEmail: 'david@example.com',
    lotTitle: 'Vintage Car Collection',
    lotId: 'LOT-004',
    amount: 45000,
    status: 'overdue',
    paymentMethod: 'Bank Transfer',
    createdAt: '2024-01-10T11:00:00Z',
    dueDate: '2024-01-12T23:59:59Z',
    auctionId: 'AUCT-003',
    commission: 6750,
    fees: 900
  }
])

const invoices = ref([
  {
    id: 1,
    number: 'INV-2024-001',
    clientName: 'Alice Johnson',
    clientEmail: 'alice@example.com',
    amount: 2500,
    dueDate: '2024-01-20',
    createdDate: '2024-01-15',
    type: 'Winning Bid',
    status: 'pending',
    description: 'Payment for Antique Victorian Mirror',
    lotId: 'LOT-001',
    auctionId: 'AUCT-001',
    commission: 375,
    fees: 75,
    totalAmount: 2950
  },
  {
    id: 2,
    number: 'INV-2024-002',
    clientName: 'Bob Wilson',
    clientEmail: 'bob@example.com',
    amount: 15000,
    dueDate: '2024-01-18',
    createdDate: '2024-01-14',
    type: 'Winning Bid',
    status: 'paid',
    description: 'Payment for Vintage Rolex Submariner',
    lotId: 'LOT-002',
    auctionId: 'AUCT-001',
    commission: 2250,
    fees: 300,
    totalAmount: 17550,
    paidDate: '2024-01-14'
  },
  {
    id: 3,
    number: 'INV-2024-003',
    clientName: 'Carol Davis',
    clientEmail: 'carol@example.com',
    amount: 8500,
    dueDate: '2024-01-16',
    createdDate: '2024-01-13',
    type: 'Winning Bid',
    status: 'overdue',
    description: 'Payment for Picasso Lithograph',
    lotId: 'LOT-003',
    auctionId: 'AUCT-002',
    commission: 1275,
    fees: 170,
    totalAmount: 9945
  }
])

const refunds = ref([
  {
    id: 'REF-001',
    paymentId: 'PAY-005',
    clientName: 'Eve Smith',
    amount: 1200,
    reason: 'Item damaged during shipping',
    status: 'approved',
    requestedDate: '2024-01-12',
    processedDate: '2024-01-14',
    processedBy: 'Financial Manager'
  },
  {
    id: 'REF-002',
    paymentId: 'PAY-006',
    clientName: 'Frank Miller',
    amount: 3500,
    reason: 'Item not as described',
    status: 'pending',
    requestedDate: '2024-01-15',
    processedDate: null,
    processedBy: null
  }
])

const reports = ref({
  totalRevenue: 125000,
  commissionEarned: 12500,
  feesCollected: 2500,
  refundsProcessed: 500,
  completedPayments: 45,
  pendingPayments: 8,
  failedPayments: 2,
  overduePayments: 3
})

const recentActivity = ref([
  {
    id: 1,
    type: 'payment_completed',
    message: 'Payment completed: $15,000 from Bob Wilson',
    timestamp: new Date(Date.now() - 30 * 60 * 1000),
    amount: 15000
  },
  {
    id: 2,
    type: 'invoice_sent',
    message: 'Invoice sent to Alice Johnson for $2,950',
    timestamp: new Date(Date.now() - 2 * 60 * 60 * 1000),
    amount: 2950
  },
  {
    id: 3,
    type: 'refund_processed',
    message: 'Refund processed: $1,200 to Eve Smith',
    timestamp: new Date(Date.now() - 4 * 60 * 60 * 1000),
    amount: 1200
  },
  {
    id: 4,
    type: 'payment_failed',
    message: 'Payment failed: $8,500 from Carol Davis',
    timestamp: new Date(Date.now() - 6 * 60 * 60 * 1000),
    amount: 8500
  }
])

// Methods
const processPayment = async (paymentId: string) => {
  loading.value = true
  try {
    const payment = payments.value.find(p => p.id === paymentId)
    if (payment) {
      payment.status = 'completed'
      payment.completedAt = new Date().toISOString()
      recentActivity.value.unshift({
        id: Date.now(),
        type: 'payment_completed',
        message: `Payment completed: $${payment.amount.toLocaleString()} from ${payment.bidderName}`,
        timestamp: new Date(),
        amount: payment.amount
      })
    }
  } catch (error) {
    console.error('Error processing payment:', error)
  } finally {
    loading.value = false
  }
}

const rejectPayment = async (paymentId: string) => {
  loading.value = true
  try {
    const payment = payments.value.find(p => p.id === paymentId)
    if (payment) {
      payment.status = 'failed'
      payment.failedAt = new Date().toISOString()
      payment.failureReason = 'Rejected by financial department'
    }
  } catch (error) {
    console.error('Error rejecting payment:', error)
  } finally {
    loading.value = false
  }
}

const sendInvoice = async (invoiceId: number) => {
  loading.value = true
  try {
    const invoice = invoices.value.find(i => i.id === invoiceId)
    if (invoice) {
      invoice.status = 'sent'
      recentActivity.value.unshift({
        id: Date.now(),
        type: 'invoice_sent',
        message: `Invoice sent to ${invoice.clientName} for $${invoice.totalAmount.toLocaleString()}`,
        timestamp: new Date(),
        amount: invoice.totalAmount
      })
    }
  } catch (error) {
    console.error('Error sending invoice:', error)
  } finally {
    loading.value = false
  }
}

const markInvoicePaid = async (invoiceId: number) => {
  loading.value = true
  try {
    const invoice = invoices.value.find(i => i.id === invoiceId)
    if (invoice) {
      invoice.status = 'paid'
      invoice.paidDate = new Date().toISOString().split('T')[0]
    }
  } catch (error) {
    console.error('Error marking invoice as paid:', error)
  } finally {
    loading.value = false
  }
}

const processRefund = async (refundId: string) => {
  loading.value = true
  try {
    const refund = refunds.value.find(r => r.id === refundId)
    if (refund) {
      refund.status = 'approved'
      refund.processedDate = new Date().toISOString().split('T')[0]
      refund.processedBy = 'Financial Manager'
      recentActivity.value.unshift({
        id: Date.now(),
        type: 'refund_processed',
        message: `Refund processed: $${refund.amount.toLocaleString()} to ${refund.clientName}`,
        timestamp: new Date(),
        amount: refund.amount
      })
    }
  } catch (error) {
    console.error('Error processing refund:', error)
  } finally {
    loading.value = false
  }
}

const viewPaymentDetails = (payment: any) => {
  selectedPayment.value = payment
}

const viewInvoiceDetails = (invoice: any) => {
  selectedInvoice.value = invoice
}

const exportFinancialReport = () => {
  // Export functionality
  console.log('Exporting financial report...')
}

const formatDate = (date: string | Date) => {
  return new Date(date).toLocaleDateString()
}

const formatTime = (date: string | Date) => {
  const now = new Date()
  const diff = now.getTime() - new Date(date).getTime()
  const minutes = Math.floor(diff / 60000)
  const hours = Math.floor(diff / 3600000)
  const days = Math.floor(diff / 86400000)
  
  if (minutes < 60) return `${minutes} minutes ago`
  if (hours < 24) return `${hours} hours ago`
  return `${days} days ago`
}

const refreshData = async () => {
  loading.value = true
  try {
    // Refresh data from API
    console.log('Refreshing financial data...')
    await new Promise(resolve => setTimeout(resolve, 1000))
  } catch (error) {
    console.error('Error refreshing data:', error)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  refreshData()
})
</script>
