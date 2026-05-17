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
              <h1 class="text-3xl font-bold text-slate-900">Auction Department</h1>
              <p class="text-slate-600">Manage auctions, bidding processes, and auctioneers</p>
            </div>
          </div>
          <div class="flex items-center space-x-4">
            <div class="text-right">
              <p class="text-sm text-slate-500">Department Manager</p>
              <p class="font-semibold text-slate-900">Michael Chen</p>
            </div>
            <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl flex items-center justify-center shadow-lg">
              <span class="text-white font-bold text-lg">MC</span>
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
            <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center shadow-lg">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-slate-500">Active Auctions</p>
              <p class="text-2xl font-bold text-slate-900">{{ stats.activeAuctions }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-xl border border-slate-200/50 p-6">
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-slate-500">Live Bids Today</p>
              <p class="text-2xl font-bold text-slate-900">{{ stats.liveBidsToday }}</p>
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
              <p class="text-sm font-medium text-slate-500">Active Bidders</p>
              <p class="text-2xl font-bold text-slate-900">{{ stats.activeBidders }}</p>
            </div>
          </div>
        </div>

        <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-xl border border-slate-200/50 p-6">
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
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
                  ? 'border-amber-500 text-amber-600'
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
          <!-- Auction Management Tab -->
          <div v-if="activeTab === 'auctions'" class="space-y-6">
            <div class="flex items-center justify-between">
              <h3 class="text-xl font-semibold text-slate-900">Auction Management</h3>
              <button class="px-4 py-2 bg-amber-500 text-white rounded-xl hover:bg-amber-600 transition-colors">
                Create New Auction
              </button>
            </div>

            <div class="space-y-4">
              <div v-for="auction in auctions" :key="auction.id" class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                <div class="flex items-start justify-between">
                  <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-3">
                      <h4 class="text-lg font-semibold text-slate-900">{{ auction.title }}</h4>
                      <span :class="[
                        'px-3 py-1 text-xs font-medium rounded-full',
                        auction.status === 'live' ? 'bg-green-100 text-green-800' :
                        auction.status === 'scheduled' ? 'bg-blue-100 text-blue-800' :
                        auction.status === 'completed' ? 'bg-slate-100 text-slate-800' :
                        'bg-red-100 text-red-800'
                      ]">
                        {{ auction.status }}
                      </span>
                    </div>
                    <p class="text-slate-600 mb-4">{{ auction.description }}</p>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                      <div>
                        <p class="text-slate-500">Start Time</p>
                        <p class="font-semibold text-slate-900">{{ auction.startTime }}</p>
                      </div>
                      <div>
                        <p class="text-slate-500">Lots</p>
                        <p class="font-semibold text-slate-900">{{ auction.lotCount }}</p>
                      </div>
                      <div>
                        <p class="text-slate-500">Bidders</p>
                        <p class="font-semibold text-slate-900">{{ auction.bidderCount }}</p>
                      </div>
                      <div>
                        <p class="text-slate-500">Current Bid</p>
                        <p class="font-semibold text-slate-900">${{ auction.currentBid.toLocaleString() }}</p>
                      </div>
                    </div>
                  </div>
                  <div class="flex space-x-2 ml-4">
                    <button v-if="auction.status === 'scheduled'" @click="startAuction(auction.id)" :disabled="loading" class="px-4 py-2 bg-emerald-500 text-white rounded-xl hover:bg-emerald-600 transition-colors disabled:opacity-50">
                      Start Auction
                    </button>
                    <button v-if="auction.status === 'live'" @click="pauseAuction(auction.id)" :disabled="loading" class="px-4 py-2 bg-amber-500 text-white rounded-xl hover:bg-amber-600 transition-colors disabled:opacity-50">
                      Pause Auction
                    </button>
                    <button v-if="auction.status === 'live'" @click="endAuction(auction.id)" :disabled="loading" class="px-4 py-2 bg-red-500 text-white rounded-xl hover:bg-red-600 transition-colors disabled:opacity-50">
                      End Auction
                    </button>
                    <button @click="viewAuctionDetails(auction)" class="px-4 py-2 bg-slate-500 text-white rounded-xl hover:bg-slate-600 transition-colors">
                      View Details
                    </button>
                    <button @click="showAssignAuctioneerModal = true; selectedAuction = auction" class="px-4 py-2 bg-purple-500 text-white rounded-xl hover:bg-purple-600 transition-colors">
                      Assign Auctioneer
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Live Bidding Tab -->
          <div v-if="activeTab === 'bidding'" class="space-y-6">
            <div class="flex items-center justify-between">
              <h3 class="text-xl font-semibold text-slate-900">Live Bidding Control</h3>
              <div class="flex space-x-2">
                <button class="px-4 py-2 bg-green-500 text-white rounded-xl hover:bg-green-600 transition-colors">
                  Start Bidding
                </button>
                <button class="px-4 py-2 bg-red-500 text-white rounded-xl hover:bg-red-600 transition-colors">
                  Stop Bidding
                </button>
              </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
              <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                <h4 class="text-lg font-semibold text-slate-900 mb-4">Current Lot</h4>
                <div class="space-y-4">
                  <div class="text-center">
                    <h5 class="text-xl font-bold text-slate-900">Antique Victorian Mirror</h5>
                    <p class="text-slate-600">Lot #001</p>
                  </div>
                  <div class="text-center">
                    <p class="text-3xl font-bold text-amber-600">$2,500</p>
                    <p class="text-slate-500">Current Bid</p>
                  </div>
                  <div class="flex justify-center space-x-2">
                    <button class="px-4 py-2 bg-amber-500 text-white rounded-xl hover:bg-amber-600 transition-colors">
                      Accept Bid
                    </button>
                    <button class="px-4 py-2 bg-slate-500 text-white rounded-xl hover:bg-slate-600 transition-colors">
                      Pass Lot
                    </button>
                  </div>
                </div>
              </div>

              <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                <h4 class="text-lg font-semibold text-slate-900 mb-4">Active Bidders</h4>
                <div class="space-y-3">
                  <div v-for="bidder in activeBidders" :key="bidder.id" class="flex items-center justify-between p-3 bg-white rounded-xl">
                    <div class="flex items-center space-x-3">
                      <div class="w-8 h-8 bg-gradient-to-br from-slate-500 to-slate-600 rounded-lg flex items-center justify-center">
                        <span class="text-white text-sm font-bold">{{ bidder.number }}</span>
                      </div>
                      <div>
                        <p class="font-semibold text-slate-900">{{ bidder.name }}</p>
                        <p class="text-sm text-slate-500">{{ bidder.bidAmount ? `$${bidder.bidAmount.toLocaleString()}` : 'No bid' }}</p>
                      </div>
                    </div>
                    <div class="flex space-x-1">
                      <button class="p-1 text-green-600 hover:bg-green-100 rounded">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                      </button>
                      <button class="p-1 text-red-600 hover:bg-red-100 rounded">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Auctioneer Management Tab -->
          <div v-if="activeTab === 'auctioneers'" class="space-y-6">
            <div class="flex items-center justify-between">
              <h3 class="text-xl font-semibold text-slate-900">Auctioneer Management</h3>
              <button class="px-4 py-2 bg-purple-500 text-white rounded-xl hover:bg-purple-600 transition-colors">
                Add Auctioneer
              </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              <div v-for="auctioneer in auctioneers" :key="auctioneer.id" class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                <div class="text-center">
                  <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-white font-bold text-xl">{{ auctioneer.name.charAt(0) }}</span>
                  </div>
                  <h4 class="text-lg font-semibold text-slate-900">{{ auctioneer.name }}</h4>
                  <p class="text-slate-600">{{ auctioneer.email }}</p>
                  <p class="text-sm text-slate-500 mt-2">Experience: {{ auctioneer.experience }} years</p>
                  <div class="mt-4">
                    <span :class="[
                      'px-3 py-1 text-xs font-medium rounded-full',
                      auctioneer.status === 'available' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-800'
                    ]">
                      {{ auctioneer.status }}
                    </span>
                  </div>
                  <div class="mt-4 flex justify-center space-x-2">
                    <button class="px-3 py-1 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 transition-colors">
                      Assign
                    </button>
                    <button class="px-3 py-1 bg-slate-500 text-white text-sm rounded-lg hover:bg-slate-600 transition-colors">
                      Profile
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Auction Details Modal -->
    <div v-if="selectedAuction" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-2xl p-6 w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">Auction Details</h3>
        <div class="space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-slate-700">Title</label>
              <p class="text-slate-900">{{ selectedAuction.title }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Status</label>
              <span :class="[
                'px-3 py-1 text-xs font-medium rounded-full',
                selectedAuction.status === 'live' ? 'bg-green-100 text-green-800' :
                selectedAuction.status === 'scheduled' ? 'bg-blue-100 text-blue-800' :
                selectedAuction.status === 'completed' ? 'bg-slate-100 text-slate-800' :
                'bg-red-100 text-red-800'
              ]">
                {{ selectedAuction.status }}
              </span>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Start Time</label>
              <p class="text-slate-900">{{ selectedAuction.startTime }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">End Time</label>
              <p class="text-slate-900">{{ selectedAuction.endTime }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Auctioneer</label>
              <p class="text-slate-900">{{ selectedAuction.auctioneer }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Category</label>
              <p class="text-slate-900">{{ selectedAuction.category }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Location</label>
              <p class="text-slate-900">{{ selectedAuction.location }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Reserve Price</label>
              <p class="text-slate-900">${{ selectedAuction.reservePrice?.toLocaleString() }}</p>
            </div>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Description</label>
            <p class="text-slate-900">{{ selectedAuction.description }}</p>
          </div>
          <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div>
              <label class="block text-sm font-medium text-slate-700">Lot Count</label>
              <p class="text-slate-900 font-semibold">{{ selectedAuction.lotCount }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Bidder Count</label>
              <p class="text-slate-900 font-semibold">{{ selectedAuction.bidderCount }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Current Bid</label>
              <p class="text-slate-900 font-semibold">${{ selectedAuction.currentBid?.toLocaleString() }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Total Bids</label>
              <p class="text-slate-900 font-semibold">{{ selectedAuction.totalBids }}</p>
            </div>
          </div>
          <div v-if="selectedAuction.finalRevenue">
            <label class="block text-sm font-medium text-slate-700">Final Revenue</label>
            <p class="text-slate-900 font-semibold text-lg">${{ selectedAuction.finalRevenue.toLocaleString() }}</p>
          </div>
        </div>
        <div class="flex justify-end mt-6 space-x-3">
          <button @click="selectedAuction = null" class="px-4 py-2 text-slate-600 hover:text-slate-800">Close</button>
          <button v-if="selectedAuction.status === 'scheduled'" @click="startAuction(selectedAuction.id)" class="px-4 py-2 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600">Start Auction</button>
        </div>
      </div>
    </div>

    <!-- Auctioneer Profile Modal -->
    <div v-if="selectedAuctioneer" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-2xl p-6 w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">Auctioneer Profile</h3>
        <div class="space-y-4">
          <div class="text-center">
            <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
              <span class="text-white font-bold text-2xl">{{ selectedAuctioneer.name.charAt(0) }}</span>
            </div>
            <h4 class="text-xl font-semibold text-slate-900">{{ selectedAuctioneer.name }}</h4>
            <p class="text-slate-600">{{ selectedAuctioneer.email }}</p>
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-slate-700">Experience</label>
              <p class="text-slate-900">{{ selectedAuctioneer.experience }} years</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Rating</label>
              <p class="text-slate-900">{{ selectedAuctioneer.rating }}/5.0</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Total Auctions</label>
              <p class="text-slate-900">{{ selectedAuctioneer.totalAuctions }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Status</label>
              <span :class="[
                'px-3 py-1 text-xs font-medium rounded-full',
                selectedAuctioneer.status === 'available' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-800'
              ]">
                {{ selectedAuctioneer.status }}
              </span>
            </div>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Specializations</label>
            <div class="flex flex-wrap gap-2 mt-1">
              <span v-for="spec in selectedAuctioneer.specializations" :key="spec" class="px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded-full">
                {{ spec }}
              </span>
            </div>
          </div>
          <div v-if="selectedAuctioneer.currentAuction">
            <label class="block text-sm font-medium text-slate-700">Current Auction</label>
            <p class="text-slate-900">{{ selectedAuctioneer.currentAuction }}</p>
          </div>
        </div>
        <div class="flex justify-end mt-6">
          <button @click="selectedAuctioneer = null" class="px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700">Close</button>
        </div>
      </div>
    </div>

    <!-- Assign Auctioneer Modal -->
    <div v-if="showAssignAuctioneerModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4">
        <h3 class="text-lg font-semibold text-slate-900 mb-4">Assign Auctioneer</h3>
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Auction</label>
            <p class="text-slate-900">{{ selectedAuction?.title }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Select Auctioneer</label>
            <select v-model="selectedAuctioneer" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
              <option value="">Choose an auctioneer</option>
              <option v-for="auctioneer in auctioneers.filter(a => a.status === 'available')" :key="auctioneer.id" :value="auctioneer">
                {{ auctioneer.name }} ({{ auctioneer.experience }} years)
              </option>
            </select>
          </div>
        </div>
        <div class="flex justify-end mt-6 space-x-3">
          <button @click="showAssignAuctioneerModal = false; selectedAuction = null" class="px-4 py-2 text-slate-600 hover:text-slate-800">Cancel</button>
          <button @click="assignAuctioneer(selectedAuction.id, selectedAuctioneer.id); showAssignAuctioneerModal = false; selectedAuction = null" :disabled="!selectedAuctioneer" class="px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600 disabled:opacity-50">Assign</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useAuthStore } from '@/stores/auth'

const authStore = useAuthStore()

const activeTab = ref('auctions')
const loading = ref(false)
const showCreateAuctionModal = ref(false)
const showAssignAuctioneerModal = ref(false)
const selectedAuction = ref(null)
const selectedAuctioneer = ref(null)

const tabs = [
  { id: 'auctions', name: 'Auction Management', icon: 'svg', count: computed(() => auctions.value.length) },
  { id: 'bidding', name: 'Live Bidding', icon: 'svg', count: computed(() => liveAuctions.value.length) },
  { id: 'auctioneers', name: 'Auctioneers', icon: 'svg', count: computed(() => auctioneers.value.length) }
]

const stats = ref({
  activeAuctions: 5,
  liveBidsToday: 23,
  activeBidders: 12,
  totalRevenue: 125000
})

const auctions = ref([
  {
    id: 1,
    title: 'Fine Art & Antiques Auction',
    description: 'Premium collection of fine art and antiques',
    status: 'live',
    startTime: '2024-01-15 14:00',
    endTime: '2024-01-15 18:00',
    lotCount: 45,
    bidderCount: 23,
    currentBid: 12500,
    totalBids: 156,
    auctioneer: 'Michael Chen',
    category: 'Fine Art',
    location: 'Main Gallery',
    reservePrice: 10000
  },
  {
    id: 2,
    title: 'Jewelry & Watches Auction',
    description: 'Exquisite jewelry and luxury timepieces',
    status: 'scheduled',
    startTime: '2024-01-20 16:00',
    endTime: '2024-01-20 20:00',
    lotCount: 32,
    bidderCount: 18,
    currentBid: 0,
    totalBids: 0,
    auctioneer: 'Sarah Williams',
    category: 'Jewelry',
    location: 'Main Gallery',
    reservePrice: 5000
  },
  {
    id: 3,
    title: 'Vintage Cars Auction',
    description: 'Classic and vintage automobiles',
    status: 'completed',
    startTime: '2024-01-10 10:00',
    endTime: '2024-01-10 14:00',
    lotCount: 15,
    bidderCount: 35,
    currentBid: 0,
    totalBids: 89,
    auctioneer: 'David Brown',
    category: 'Automobiles',
    location: 'Outdoor Pavilion',
    reservePrice: 25000,
    finalRevenue: 450000
  }
])

const liveAuctions = computed(() => auctions.value.filter(auction => auction.status === 'live'))

const activeBidders = ref([
  {
    id: 1,
    number: 'BN2024001',
    name: 'Alice Johnson',
    email: 'alice@example.com',
    bidAmount: 2500,
    lastBidTime: '2024-01-15 15:30',
    totalBids: 8,
    status: 'active'
  },
  {
    id: 2,
    number: 'BN2024002',
    name: 'Bob Wilson',
    email: 'bob@example.com',
    bidAmount: null,
    lastBidTime: null,
    totalBids: 0,
    status: 'registered'
  },
  {
    id: 3,
    number: 'BN2024003',
    name: 'Carol Davis',
    email: 'carol@example.com',
    bidAmount: 3200,
    lastBidTime: '2024-01-15 15:45',
    totalBids: 12,
    status: 'active'
  }
])

const auctioneers = ref([
  {
    id: 1,
    name: 'Michael Chen',
    email: 'michael@auctionhouse.com',
    phone: '+1-555-0101',
    experience: 8,
    status: 'available',
    specializations: ['Fine Art', 'Antiques'],
    totalAuctions: 156,
    rating: 4.8,
    currentAuction: null
  },
  {
    id: 2,
    name: 'Sarah Williams',
    email: 'sarah@auctionhouse.com',
    phone: '+1-555-0102',
    experience: 12,
    status: 'busy',
    specializations: ['Jewelry', 'Watches'],
    totalAuctions: 203,
    rating: 4.9,
    currentAuction: 'Jewelry & Watches Auction'
  },
  {
    id: 3,
    name: 'David Brown',
    email: 'david@auctionhouse.com',
    phone: '+1-555-0103',
    experience: 15,
    status: 'available',
    specializations: ['Automobiles', 'Collectibles'],
    totalAuctions: 189,
    rating: 4.7,
    currentAuction: null
  }
])

const recentActivity = ref([
  {
    id: 1,
    type: 'bid',
    message: 'New bid: $3,200 on Lot #15 by Carol Davis',
    timestamp: new Date(Date.now() - 5 * 60 * 1000),
    auctionId: 1
  },
  {
    id: 2,
    type: 'auction_started',
    message: 'Fine Art & Antiques Auction started',
    timestamp: new Date(Date.now() - 30 * 60 * 1000),
    auctionId: 1
  },
  {
    id: 3,
    type: 'auctioneer_assigned',
    message: 'Sarah Williams assigned to Jewelry & Watches Auction',
    timestamp: new Date(Date.now() - 2 * 60 * 60 * 1000),
    auctionId: 2
  }
])

// Methods
const startAuction = async (auctionId: number) => {
  loading.value = true
  try {
    const auction = auctions.value.find(a => a.id === auctionId)
    if (auction) {
      auction.status = 'live'
      recentActivity.value.unshift({
        id: Date.now(),
        type: 'auction_started',
        message: `${auction.title} started`,
        timestamp: new Date(),
        auctionId: auctionId
      })
    }
  } catch (error) {
    console.error('Error starting auction:', error)
  } finally {
    loading.value = false
  }
}

const pauseAuction = async (auctionId: number) => {
  loading.value = true
  try {
    const auction = auctions.value.find(a => a.id === auctionId)
    if (auction) {
      auction.status = 'paused'
    }
  } catch (error) {
    console.error('Error pausing auction:', error)
  } finally {
    loading.value = false
  }
}

const endAuction = async (auctionId: number) => {
  loading.value = true
  try {
    const auction = auctions.value.find(a => a.id === auctionId)
    if (auction) {
      auction.status = 'completed'
      auction.finalRevenue = auction.currentBid * 0.85 // Assuming 15% commission
      recentActivity.value.unshift({
        id: Date.now(),
        type: 'auction_completed',
        message: `${auction.title} completed - Revenue: $${auction.finalRevenue?.toLocaleString()}`,
        timestamp: new Date(),
        auctionId: auctionId
      })
    }
  } catch (error) {
    console.error('Error ending auction:', error)
  } finally {
    loading.value = false
  }
}

const assignAuctioneer = async (auctionId: number, auctioneerId: number) => {
  loading.value = true
  try {
    const auction = auctions.value.find(a => a.id === auctionId)
    const auctioneer = auctioneers.value.find(a => a.id === auctioneerId)
    if (auction && auctioneer) {
      auction.auctioneer = auctioneer.name
      auctioneer.status = 'busy'
      auctioneer.currentAuction = auction.title
      recentActivity.value.unshift({
        id: Date.now(),
        type: 'auctioneer_assigned',
        message: `${auctioneer.name} assigned to ${auction.title}`,
        timestamp: new Date(),
        auctionId: auctionId
      })
    }
  } catch (error) {
    console.error('Error assigning auctioneer:', error)
  } finally {
    loading.value = false
  }
}

const viewAuctionDetails = (auction: any) => {
  selectedAuction.value = auction
}

const viewAuctioneerProfile = (auctioneer: any) => {
  selectedAuctioneer.value = auctioneer
}

const createAuction = async (auctionData: any) => {
  loading.value = true
  try {
    const newAuction = {
      id: Date.now(),
      ...auctionData,
      status: 'scheduled',
      bidderCount: 0,
      currentBid: 0,
      totalBids: 0
    }
    auctions.value.push(newAuction)
    showCreateAuctionModal.value = false
  } catch (error) {
    console.error('Error creating auction:', error)
  } finally {
    loading.value = false
  }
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
    console.log('Refreshing auction data...')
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
