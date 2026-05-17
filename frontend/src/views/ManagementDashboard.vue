<template>
  <ManagementLayout>
    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
            <!-- Page Header -->
            <div class="md:flex md:items-center md:justify-between">
              <div class="flex-1 min-w-0">
                <h2 class="text-2xl font-bold leading-7 text-slate-900 sm:text-3xl sm:truncate">Dashboard Overview</h2>
                <p class="mt-1 text-sm text-slate-500">Monitor and manage all auction operations from one central location</p>
              </div>
              <div class="mt-4 flex md:mt-0 md:ml-4">
                <button type="button" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-slate-600 hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500">
                  <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                  </svg>
                  New Auction
                </button>
              </div>
            </div>

            <!-- Key Metrics -->
            <div class="mt-8">
              <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Revenue Card -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                  <div class="p-5">
                    <div class="flex items-center">
                      <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                          </svg>
                        </div>
                      </div>
                      <div class="ml-5 w-0 flex-1">
                        <dl>
                          <dt class="text-sm font-medium text-slate-500 truncate">Today's Revenue</dt>
                          <dd class="text-lg font-medium text-slate-900">$45,230</dd>
                        </dl>
                      </div>
                    </div>
                    <div class="mt-1">
                      <div class="flex items-baseline">
                        <div class="flex items-baseline text-sm font-semibold text-green-600">
                          +12.5%
                        </div>
                        <div class="ml-2 text-sm text-slate-500">from yesterday</div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Active Auctions Card -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                  <div class="p-5">
                    <div class="flex items-center">
                      <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                          </svg>
                        </div>
                      </div>
                      <div class="ml-5 w-0 flex-1">
                        <dl>
                          <dt class="text-sm font-medium text-slate-500 truncate">Active Auctions</dt>
                          <dd class="text-lg font-medium text-slate-900">3</dd>
                        </dl>
                      </div>
                    </div>
                    <div class="mt-1">
                      <div class="flex items-baseline">
                        <div class="flex items-baseline text-sm font-semibold text-blue-600">
                          2 starting soon
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Pending Items Card -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                  <div class="p-5">
                    <div class="flex items-center">
                      <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-amber-500 rounded-md flex items-center justify-center">
                          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                          </svg>
                        </div>
                      </div>
                      <div class="ml-5 w-0 flex-1">
                        <dl>
                          <dt class="text-sm font-medium text-slate-500 truncate">Pending Items</dt>
                          <dd class="text-lg font-medium text-slate-900">23</dd>
                        </dl>
                      </div>
                    </div>
                    <div class="mt-1">
                      <div class="flex items-baseline">
                        <div class="flex items-baseline text-sm font-semibold text-amber-600">
                          8 urgent
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Active Users Card -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                  <div class="p-5">
                    <div class="flex items-center">
                      <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                          </svg>
                        </div>
                      </div>
                      <div class="ml-5 w-0 flex-1">
                        <dl>
                          <dt class="text-sm font-medium text-slate-500 truncate">Active Users</dt>
                          <dd class="text-lg font-medium text-slate-900">1,247</dd>
                        </dl>
                      </div>
                    </div>
                    <div class="mt-1">
                      <div class="flex items-baseline">
                        <div class="flex items-baseline text-sm font-semibold text-purple-600">
                          +23 this hour
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Department Status Grid -->
            <div class="mt-8">
              <h3 class="text-lg leading-6 font-medium text-slate-900 mb-4">Department Status</h3>
              <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <!-- Registration Department -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                  <div class="px-4 py-5 sm:p-6">
                    <div class="flex items-center">
                      <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-emerald-500 rounded-md flex items-center justify-center">
                          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4" />
                          </svg>
                        </div>
                      </div>
                      <div class="ml-5 w-0 flex-1">
                        <dl>
                          <dt class="text-sm font-medium text-slate-500 truncate">Registration</dt>
                          <dd class="text-lg font-medium text-slate-900">8 Pending Validations</dd>
                        </dl>
                      </div>
                    </div>
                    <div class="mt-4">
                      <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-500">New registrations today</span>
                        <span class="font-medium text-slate-900">12</span>
                      </div>
                      <div class="mt-2">
                        <div class="flex items-center justify-between">
                          <span class="text-slate-500">Bidding numbers issued</span>
                          <span class="font-medium text-slate-900">45</span>
                        </div>
                      </div>
                    </div>
                    <div class="mt-4">
                      <router-link to="/management/registration" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-emerald-700 bg-emerald-100 hover:bg-emerald-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                        Manage Department
                        <svg class="ml-2 -mr-0.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                      </router-link>
                    </div>
                  </div>
                </div>

                <!-- Auction Department -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                  <div class="px-4 py-5 sm:p-6">
                    <div class="flex items-center">
                      <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-amber-500 rounded-md flex items-center justify-center">
                          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                          </svg>
                        </div>
                      </div>
                      <div class="ml-5 w-0 flex-1">
                        <dl>
                          <dt class="text-sm font-medium text-slate-500 truncate">Auction</dt>
                          <dd class="text-lg font-medium text-slate-900">3 Live Auctions</dd>
                        </dl>
                      </div>
                    </div>
                    <div class="mt-4">
                      <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-500">Active bidders</span>
                        <span class="font-medium text-slate-900">23</span>
                      </div>
                      <div class="mt-2">
                        <div class="flex items-center justify-between">
                          <span class="text-slate-500">Auctioneers online</span>
                          <span class="font-medium text-slate-900">8</span>
                        </div>
                      </div>
                    </div>
                    <div class="mt-4">
                      <router-link to="/management/auction" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-amber-700 bg-amber-100 hover:bg-amber-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500">
                        Manage Department
                        <svg class="ml-2 -mr-0.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                      </router-link>
                    </div>
                  </div>
                </div>

                <!-- Financial Department -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                  <div class="px-4 py-5 sm:p-6">
                    <div class="flex items-center">
                      <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                          </svg>
                        </div>
                      </div>
                      <div class="ml-5 w-0 flex-1">
                        <dl>
                          <dt class="text-sm font-medium text-slate-500 truncate">Financial</dt>
                          <dd class="text-lg font-medium text-slate-900">15 Pending Payments</dd>
                        </dl>
                      </div>
                    </div>
                    <div class="mt-4">
                      <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-500">Overdue invoices</span>
                        <span class="font-medium text-slate-900">3</span>
                      </div>
                      <div class="mt-2">
                        <div class="flex items-center justify-between">
                          <span class="text-slate-500">Today's revenue</span>
                          <span class="font-medium text-slate-900">$45,230</span>
                        </div>
                      </div>
                    </div>
                    <div class="mt-4">
                      <router-link to="/management/financial" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Manage Department
                        <svg class="ml-2 -mr-0.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                      </router-link>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Recent Activity & Alerts -->
            <div class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-2">
              <!-- Recent Activity -->
              <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                  <h3 class="text-lg leading-6 font-medium text-slate-900 mb-4">Recent Activity</h3>
                  <div class="flow-root">
                    <ul class="-mb-8">
                      <li>
                        <div class="relative pb-8">
                          <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-slate-200" aria-hidden="true"></span>
                          <div class="relative flex space-x-3">
                            <div>
                              <span class="h-8 w-8 rounded-full bg-green-500 flex items-center justify-center ring-8 ring-white">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                              </span>
                            </div>
                            <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                              <div>
                                <p class="text-sm text-slate-500">Payment completed: <span class="font-medium text-slate-900">$15,000 from Bob Wilson</span></p>
                              </div>
                              <div class="text-right text-sm whitespace-nowrap text-slate-500">
                                2m ago
                              </div>
                            </div>
                          </div>
                        </div>
                      </li>
                      <li>
                        <div class="relative pb-8">
                          <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-slate-200" aria-hidden="true"></span>
                          <div class="relative flex space-x-3">
                            <div>
                              <span class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center ring-8 ring-white">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                              </span>
                            </div>
                            <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                              <div>
                                <p class="text-sm text-slate-500">New auction started: <span class="font-medium text-slate-900">Fine Art Collection</span></p>
                              </div>
                              <div class="text-right text-sm whitespace-nowrap text-slate-500">
                                15m ago
                              </div>
                            </div>
                          </div>
                        </div>
                      </li>
                      <li>
                        <div class="relative pb-8">
                          <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-slate-200" aria-hidden="true"></span>
                          <div class="relative flex space-x-3">
                            <div>
                              <span class="h-8 w-8 rounded-full bg-amber-500 flex items-center justify-center ring-8 ring-white">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4" />
                                </svg>
                              </span>
                            </div>
                            <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                              <div>
                                <p class="text-sm text-slate-500">User approved: <span class="font-medium text-slate-900">Alice Johnson</span></p>
                              </div>
                              <div class="text-right text-sm whitespace-nowrap text-slate-500">
                                1h ago
                              </div>
                            </div>
                          </div>
                        </div>
                      </li>
                      <li>
                        <div class="relative">
                          <div class="relative flex space-x-3">
                            <div>
                              <span class="h-8 w-8 rounded-full bg-red-500 flex items-center justify-center ring-8 ring-white">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                              </span>
                            </div>
                            <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                              <div>
                                <p class="text-sm text-slate-500">Payment failed: <span class="font-medium text-slate-900">$8,500 from Carol Davis</span></p>
                              </div>
                              <div class="text-right text-sm whitespace-nowrap text-slate-500">
                                2h ago
                              </div>
                            </div>
                          </div>
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>

              <!-- System Alerts -->
              <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                  <h3 class="text-lg leading-6 font-medium text-slate-900 mb-4">System Alerts</h3>
                  <div class="space-y-4">
                    <div class="flex items-start">
                      <div class="flex-shrink-0">
                        <div class="w-2 h-2 bg-red-500 rounded-full mt-2"></div>
                      </div>
                      <div class="ml-3">
                        <p class="text-sm font-medium text-red-800">3 Overdue Payments</p>
                        <p class="text-sm text-red-600">Requires immediate attention</p>
                        <div class="mt-2">
                          <button class="text-sm text-red-600 hover:text-red-500">View details →</button>
                        </div>
                      </div>
                    </div>
                    
                    <div class="flex items-start">
                      <div class="flex-shrink-0">
                        <div class="w-2 h-2 bg-amber-500 rounded-full mt-2"></div>
                      </div>
                      <div class="ml-3">
                        <p class="text-sm font-medium text-amber-800">8 Pending Approvals</p>
                        <p class="text-sm text-amber-600">Registration department</p>
                        <div class="mt-2">
                          <button class="text-sm text-amber-600 hover:text-amber-500">Review now →</button>
                        </div>
                      </div>
                    </div>
                    
                    <div class="flex items-start">
                      <div class="flex-shrink-0">
                        <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                      </div>
                      <div class="ml-3">
                        <p class="text-sm font-medium text-blue-800">Auction Starting Soon</p>
                        <p class="text-sm text-blue-600">Fine Art Auction in 30 min</p>
                        <div class="mt-2">
                          <button class="text-sm text-blue-600 hover:text-blue-500">Join auction →</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
    
  </ManagementLayout>
</template>

<script setup lang="ts">
import ManagementLayout from '@/components/layout/ManagementLayout.vue'
</script>