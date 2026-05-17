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
              <h1 class="text-3xl font-bold text-slate-900">Registration Department</h1>
              <p class="text-slate-600">Manage lot validation, user registration, and bidding numbers</p>
            </div>
          </div>
          <div class="flex items-center space-x-4">
            <div class="text-right">
              <p class="text-sm text-slate-500">Department Manager</p>
              <p class="font-semibold text-slate-900">Sarah Johnson</p>
            </div>
            <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg">
              <span class="text-white font-bold text-lg">SJ</span>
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
            <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-slate-500">Pending Validations</p>
              <p class="text-2xl font-bold text-slate-900">{{ stats.pendingValidations }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-xl border border-slate-200/50 p-6">
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-slate-500">New Registrations</p>
              <p class="text-2xl font-bold text-slate-900">{{ stats.newRegistrations }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-xl border border-slate-200/50 p-6">
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center shadow-lg">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-slate-500">Active Lots</p>
              <p class="text-2xl font-bold text-slate-900">{{ stats.activeLots }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-xl border border-slate-200/50 p-6">
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-slate-500">Bidding Numbers</p>
              <p class="text-2xl font-bold text-slate-900">{{ stats.biddingNumbers }}</p>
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
                  ? 'border-emerald-500 text-emerald-600'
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
          <!-- Lot Validation Tab -->
          <div v-if="activeTab === 'validation'" class="space-y-6">
            <div class="flex items-center justify-between">
              <h3 class="text-xl font-semibold text-slate-900">Lot Validation Queue</h3>
              <button class="px-4 py-2 bg-emerald-500 text-white rounded-xl hover:bg-emerald-600 transition-colors">
                Validate All
              </button>
            </div>

            <div class="space-y-4">
              <div v-for="lot in pendingLots" :key="lot.id" class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                <div class="flex items-start justify-between">
                  <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-3">
                      <h4 class="text-lg font-semibold text-slate-900">{{ lot.title }}</h4>
                      <span class="px-3 py-1 bg-amber-100 text-amber-800 text-xs font-medium rounded-full">
                        {{ lot.category }}
                      </span>
                    </div>
                    <p class="text-slate-600 mb-4">{{ lot.description }}</p>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                      <div>
                        <p class="text-slate-500">Estimated Value</p>
                        <p class="font-semibold text-slate-900">${{ lot.estimatedValue.toLocaleString() }}</p>
                      </div>
                      <div>
                        <p class="text-slate-500">Consignor</p>
                        <p class="font-semibold text-slate-900">{{ lot.consignor }}</p>
                      </div>
                      <div>
                        <p class="text-slate-500">Submitted</p>
                        <p class="font-semibold text-slate-900">{{ lot.submittedAt }}</p>
                      </div>
                      <div>
                        <p class="text-slate-500">Status</p>
                        <p class="font-semibold text-slate-900">{{ lot.status }}</p>
                      </div>
                    </div>
                  </div>
                  <div class="flex space-x-2 ml-4">
                    <button @click="approveLot(lot.id)" :disabled="loading" class="px-4 py-2 bg-emerald-500 text-white rounded-xl hover:bg-emerald-600 transition-colors disabled:opacity-50">
                      Approve
                    </button>
                    <button @click="rejectLot(lot.id)" :disabled="loading" class="px-4 py-2 bg-red-500 text-white rounded-xl hover:bg-red-600 transition-colors disabled:opacity-50">
                      Reject
                    </button>
                    <button @click="viewLotDetails(lot)" class="px-4 py-2 bg-slate-500 text-white rounded-xl hover:bg-slate-600 transition-colors">
                      View Details
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- User Registration Tab -->
          <div v-if="activeTab === 'registration'" class="space-y-6">
            <div class="flex items-center justify-between">
              <h3 class="text-xl font-semibold text-slate-900">User Registration Queue</h3>
              <button class="px-4 py-2 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition-colors">
                Export List
              </button>
            </div>

            <div class="space-y-4">
              <div v-for="user in pendingUsers" :key="user.id" class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                <div class="flex items-center justify-between">
                  <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-slate-500 to-slate-600 rounded-xl flex items-center justify-center">
                      <span class="text-white font-bold">{{ user.name.charAt(0) }}</span>
                    </div>
                    <div>
                      <h4 class="text-lg font-semibold text-slate-900">{{ user.name }}</h4>
                      <p class="text-slate-600">{{ user.email }}</p>
                      <p class="text-sm text-slate-500">Registered: {{ user.registeredAt }}</p>
                    </div>
                  </div>
                  <div class="flex space-x-2">
                    <button @click="approveUser(user.id)" :disabled="loading" class="px-4 py-2 bg-emerald-500 text-white rounded-xl hover:bg-emerald-600 transition-colors disabled:opacity-50">
                      Approve
                    </button>
                    <button @click="rejectUser(user.id)" :disabled="loading" class="px-4 py-2 bg-red-500 text-white rounded-xl hover:bg-red-600 transition-colors disabled:opacity-50">
                      Reject
                    </button>
                    <button @click="viewUserDetails(user)" class="px-4 py-2 bg-slate-500 text-white rounded-xl hover:bg-slate-600 transition-colors">
                      View Profile
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Bidding Numbers Tab -->
          <div v-if="activeTab === 'bidding'" class="space-y-6">
            <div class="flex items-center justify-between">
              <h3 class="text-xl font-semibold text-slate-900">Bidding Number Management</h3>
              <button class="px-4 py-2 bg-purple-500 text-white rounded-xl hover:bg-purple-600 transition-colors">
                Assign New Numbers
              </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              <div v-for="number in biddingNumbers" :key="number.id" class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                <div class="text-center">
                  <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-white font-bold text-xl">{{ number.number }}</span>
                  </div>
                  <h4 class="text-lg font-semibold text-slate-900">{{ number.userName }}</h4>
                  <p class="text-slate-600">{{ number.userEmail }}</p>
                  <p class="text-sm text-slate-500 mt-2">Assigned: {{ number.assignedAt }}</p>
                  <div class="mt-4">
                    <span :class="[
                      'px-3 py-1 text-xs font-medium rounded-full',
                      number.status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-800'
                    ]">
                      {{ number.status }}
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- User Details Modal -->
    <div v-if="selectedUser" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-2xl p-6 w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">User Details</h3>
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-slate-700">Name</label>
            <p class="text-slate-900">{{ selectedUser.name }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Email</label>
            <p class="text-slate-900">{{ selectedUser.email }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Phone</label>
            <p class="text-slate-900">{{ selectedUser.phone || 'Not provided' }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Address</label>
            <p class="text-slate-900">{{ selectedUser.address || 'Not provided' }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Role</label>
            <p class="text-slate-900 capitalize">{{ selectedUser.role }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Documents</label>
            <div class="flex flex-wrap gap-2 mt-1">
              <span v-for="doc in selectedUser.documents" :key="doc" class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                {{ doc }}
              </span>
            </div>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Registration Date</label>
            <p class="text-slate-900">{{ formatDate(selectedUser.registeredAt) }}</p>
          </div>
        </div>
        <div class="flex justify-end mt-6 space-x-3">
          <button @click="selectedUser = null" class="px-4 py-2 text-slate-600 hover:text-slate-800">Close</button>
          <button @click="approveUser(selectedUser.id)" class="px-4 py-2 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600">Approve</button>
        </div>
      </div>
    </div>

    <!-- Lot Details Modal -->
    <div v-if="selectedLot" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-2xl p-6 w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">Lot Details</h3>
        <div class="space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-slate-700">Title</label>
              <p class="text-slate-900">{{ selectedLot.title }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Category</label>
              <p class="text-slate-900">{{ selectedLot.category }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Estimated Value</label>
              <p class="text-slate-900 font-semibold">${{ selectedLot.estimatedValue.toLocaleString() }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Condition</label>
              <p class="text-slate-900">{{ selectedLot.condition }}</p>
            </div>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Description</label>
            <p class="text-slate-900">{{ selectedLot.description }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Consignor</label>
            <p class="text-slate-900">{{ selectedLot.consignor }} ({{ selectedLot.consignorEmail }})</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Provenance</label>
            <p class="text-slate-900">{{ selectedLot.provenance }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Submitted</label>
            <p class="text-slate-900">{{ formatDate(selectedLot.submittedAt) }}</p>
          </div>
        </div>
        <div class="flex justify-end mt-6 space-x-3">
          <button @click="selectedLot = null" class="px-4 py-2 text-slate-600 hover:text-slate-800">Close</button>
          <button @click="approveLot(selectedLot.id)" class="px-4 py-2 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600">Approve</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useAuthStore } from '@/stores/auth'

const authStore = useAuthStore()

const activeTab = ref('validation')
const loading = ref(false)
const showRegisterModal = ref(false)
const showLotModal = ref(false)
const selectedUser = ref(null)
const selectedLot = ref(null)

const tabs = [
  { id: 'validation', name: 'Lot Validation', icon: 'svg', count: computed(() => pendingLots.value.length) },
  { id: 'registration', name: 'User Registration', icon: 'svg', count: computed(() => pendingUsers.value.length) },
  { id: 'bidding', name: 'Bidding Numbers', icon: 'svg', count: computed(() => biddingNumbers.value.length) }
]

const stats = ref({
  pendingValidations: 8,
  newRegistrations: 12,
  activeLots: 156,
  biddingNumbers: 45
})

const pendingLots = ref([
  {
    id: 1,
    title: 'Antique Victorian Mirror',
    description: 'Beautiful 19th century Victorian mirror with ornate gold frame',
    category: 'Antiques',
    estimatedValue: 2500,
    consignor: 'Jane Smith',
    consignorEmail: 'jane@example.com',
    submittedAt: '2024-01-15',
    status: 'Pending Review',
    images: ['/api/placeholder/300/200'],
    condition: 'Excellent',
    provenance: 'Private collection, acquired 1995'
  },
  {
    id: 2,
    title: 'Vintage Rolex Submariner',
    description: '1960s Rolex Submariner in excellent condition',
    category: 'Watches',
    estimatedValue: 15000,
    consignor: 'John Doe',
    consignorEmail: 'john@example.com',
    submittedAt: '2024-01-14',
    status: 'Pending Review',
    images: ['/api/placeholder/300/200'],
    condition: 'Very Good',
    provenance: 'Original owner, purchased 1965'
  },
  {
    id: 3,
    title: 'Picasso Lithograph',
    description: 'Original lithograph by Pablo Picasso, signed and numbered',
    category: 'Art',
    estimatedValue: 8500,
    consignor: 'Maria Garcia',
    consignorEmail: 'maria@example.com',
    submittedAt: '2024-01-13',
    status: 'Pending Review',
    images: ['/api/placeholder/300/200'],
    condition: 'Good',
    provenance: 'Gallery purchase, 1980s'
  }
])

const pendingUsers = ref([
  {
    id: 1,
    name: 'Alice Johnson',
    email: 'alice@example.com',
    phone: '+1-555-0101',
    address: '123 Main St, New York, NY 10001',
    registeredAt: '2024-01-15',
    status: 'pending',
    role: 'bidder',
    documents: ['ID', 'Proof of Address']
  },
  {
    id: 2,
    name: 'Bob Wilson',
    email: 'bob@example.com',
    phone: '+1-555-0102',
    address: '456 Oak Ave, Los Angeles, CA 90210',
    registeredAt: '2024-01-14',
    status: 'pending',
    role: 'consignor',
    documents: ['ID', 'Proof of Address', 'Business License']
  },
  {
    id: 3,
    name: 'Carol Davis',
    email: 'carol@example.com',
    phone: '+1-555-0103',
    address: '789 Pine St, Chicago, IL 60601',
    registeredAt: '2024-01-13',
    status: 'pending',
    role: 'bidder',
    documents: ['ID', 'Proof of Address']
  }
])

const biddingNumbers = ref([
  {
    id: 1,
    number: 'BN2024001',
    userName: 'Alice Johnson',
    userEmail: 'alice@example.com',
    assignedAt: '2024-01-10',
    status: 'active',
    totalBids: 12,
    lastBid: '2024-01-15'
  },
  {
    id: 2,
    number: 'BN2024002',
    userName: 'Bob Wilson',
    userEmail: 'bob@example.com',
    assignedAt: '2024-01-11',
    status: 'active',
    totalBids: 8,
    lastBid: '2024-01-14'
  },
  {
    id: 3,
    number: 'BN2024003',
    userName: 'Carol Davis',
    userEmail: 'carol@example.com',
    assignedAt: '2024-01-12',
    status: 'inactive',
    totalBids: 0,
    lastBid: null
  }
])

const recentActivity = ref([
  {
    id: 1,
    type: 'approved',
    message: 'User approved: Jane Smith',
    created_at: new Date(Date.now() - 2 * 60 * 1000)
  },
  {
    id: 2,
    type: 'registered',
    message: 'New registration: Bob Wilson',
    created_at: new Date(Date.now() - 15 * 60 * 1000)
  },
  {
    id: 3,
    type: 'rejected',
    message: 'User rejected: Alice Brown',
    created_at: new Date(Date.now() - 60 * 60 * 1000)
  },
  {
    id: 4,
    type: 'approved',
    message: 'Lot approved: Antique Mirror',
    created_at: new Date(Date.now() - 2 * 60 * 60 * 1000)
  }
])

// Methods
const approveUser = async (userId: number) => {
  loading.value = true
  try {
    // API call to approve user
    console.log('Approving user:', userId)
    // Remove from pending list
    pendingUsers.value = pendingUsers.value.filter(user => user.id !== userId)
    // Add to activity
    recentActivity.value.unshift({
      id: Date.now(),
      type: 'approved',
      message: `User approved: ${pendingUsers.value.find(u => u.id === userId)?.name}`,
      created_at: new Date()
    })
    // Update stats
    stats.value.newRegistrations--
  } catch (error) {
    console.error('Error approving user:', error)
  } finally {
    loading.value = false
  }
}

const rejectUser = async (userId: number) => {
  loading.value = true
  try {
    // API call to reject user
    console.log('Rejecting user:', userId)
    // Remove from pending list
    const user = pendingUsers.value.find(u => u.id === userId)
    pendingUsers.value = pendingUsers.value.filter(u => u.id !== userId)
    // Add to activity
    recentActivity.value.unshift({
      id: Date.now(),
      type: 'rejected',
      message: `User rejected: ${user?.name}`,
      created_at: new Date()
    })
    // Update stats
    stats.value.newRegistrations--
  } catch (error) {
    console.error('Error rejecting user:', error)
  } finally {
    loading.value = false
  }
}

const approveLot = async (lotId: number) => {
  loading.value = true
  try {
    // API call to approve lot
    console.log('Approving lot:', lotId)
    // Remove from pending list
    const lot = pendingLots.value.find(l => l.id === lotId)
    pendingLots.value = pendingLots.value.filter(l => l.id !== lotId)
    // Add to activity
    recentActivity.value.unshift({
      id: Date.now(),
      type: 'approved',
      message: `Lot approved: ${lot?.title}`,
      created_at: new Date()
    })
    // Update stats
    stats.value.pendingValidations--
    stats.value.activeLots++
  } catch (error) {
    console.error('Error approving lot:', error)
  } finally {
    loading.value = false
  }
}

const rejectLot = async (lotId: number) => {
  loading.value = true
  try {
    // API call to reject lot
    console.log('Rejecting lot:', lotId)
    // Remove from pending list
    const lot = pendingLots.value.find(l => l.id === lotId)
    pendingLots.value = pendingLots.value.filter(l => l.id !== lotId)
    // Add to activity
    recentActivity.value.unshift({
      id: Date.now(),
      type: 'rejected',
      message: `Lot rejected: ${lot?.title}`,
      created_at: new Date()
    })
    // Update stats
    stats.value.pendingValidations--
  } catch (error) {
    console.error('Error rejecting lot:', error)
  } finally {
    loading.value = false
  }
}

const viewUserDetails = (user: any) => {
  selectedUser.value = user
}

const viewLotDetails = (lot: any) => {
  selectedLot.value = lot
}

const exportData = () => {
  // Export functionality
  console.log('Exporting data...')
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
    console.log('Refreshing data...')
    // Simulate API call
    await new Promise(resolve => setTimeout(resolve, 1000))
  } catch (error) {
    console.error('Error refreshing data:', error)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  // Load department data
  refreshData()
})
</script>
