<template>
  <div class="min-h-screen bg-slate-50 flex">
    <!-- Mobile sidebar overlay -->
    <div v-if="mobileMenuOpen" class="fixed inset-0 flex z-40 lg:hidden" @click="mobileMenuOpen = false">
      <div class="fixed inset-0 bg-slate-600 bg-opacity-75" aria-hidden="true"></div>
    </div>

    <!-- Sidebar Navigation -->
    <div :class="[
      'fixed inset-y-0 left-0 flex flex-col w-64 bg-white border-r border-slate-200 transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0',
      mobileMenuOpen ? 'translate-x-0' : '-translate-x-full'
    ]">
      <div class="flex flex-col flex-grow bg-white border-r border-slate-200 pt-5 pb-4 overflow-y-auto">
        <!-- Logo & Title -->
        <div class="flex items-center justify-between flex-shrink-0 px-4">
          <div class="flex items-center space-x-3">
            <div class="w-8 h-8 bg-gradient-to-br from-slate-600 to-slate-800 rounded-lg flex items-center justify-center">
              <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
              </svg>
            </div>
            <div>
              <h1 class="text-lg font-bold text-slate-900">Management</h1>
              <p class="text-xs text-slate-500">Control Center</p>
            </div>
          </div>
          <!-- Close button for mobile -->
          <button @click="mobileMenuOpen = false" class="lg:hidden p-2 rounded-md text-slate-400 hover:text-slate-500 hover:bg-slate-100">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Navigation -->
        <nav class="mt-8 flex-1 px-2 space-y-1">
          <!-- Dashboard Overview -->
          <router-link to="/management" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md bg-slate-100 text-slate-900">
            <svg class="mr-3 h-5 w-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z" />
            </svg>
            Dashboard Overview
          </router-link>

          <!-- Departments -->
          <div class="space-y-1">
            <div class="px-2 py-1">
              <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Departments</h3>
            </div>
            
            <router-link to="/management/registration" class="group flex items-center px-2 py-2 text-sm font-medium text-slate-600 rounded-md hover:bg-slate-50 hover:text-slate-900">
              <div class="w-2 h-2 bg-emerald-500 rounded-full mr-3"></div>
              Registration
              <span class="ml-auto bg-emerald-100 text-emerald-800 text-xs px-2 py-0.5 rounded-full">8</span>
            </router-link>
            
            <router-link to="/management/auction" class="group flex items-center px-2 py-2 text-sm font-medium text-slate-600 rounded-md hover:bg-slate-50 hover:text-slate-900">
              <div class="w-2 h-2 bg-amber-500 rounded-full mr-3"></div>
              Auction
              <span class="ml-auto bg-amber-100 text-amber-800 text-xs px-2 py-0.5 rounded-full">3</span>
            </router-link>
            
            <router-link to="/management/financial" class="group flex items-center px-2 py-2 text-sm font-medium text-slate-600 rounded-md hover:bg-slate-50 hover:text-slate-900">
              <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
              Financial
              <span class="ml-auto bg-blue-100 text-blue-800 text-xs px-2 py-0.5 rounded-full">15</span>
            </router-link>
          </div>

          <!-- Quick Actions -->
          <div class="space-y-1 mt-8">
            <div class="px-2 py-1">
              <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Quick Actions</h3>
            </div>
            
            <button class="group flex items-center w-full px-2 py-2 text-sm font-medium text-slate-600 rounded-md hover:bg-slate-50 hover:text-slate-900">
              <svg class="mr-3 h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
              </svg>
              Create Auction
            </button>
            
            <button class="group flex items-center w-full px-2 py-2 text-sm font-medium text-slate-600 rounded-md hover:bg-slate-50 hover:text-slate-900">
              <svg class="mr-3 h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              Generate Report
            </button>
            
            <button class="group flex items-center w-full px-2 py-2 text-sm font-medium text-slate-600 rounded-md hover:bg-slate-50 hover:text-slate-900">
              <svg class="mr-3 h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              System Settings
            </button>
          </div>
        </nav>

        <!-- User Profile -->
        <div class="flex-shrink-0 flex border-t border-slate-200 p-4">
          <div class="flex items-center">
            <div class="w-10 h-10 bg-gradient-to-br from-slate-500 to-slate-600 rounded-lg flex items-center justify-center">
              <span class="text-white text-sm font-medium">{{ (authStore.user?.name || 'M').charAt(0) }}</span>
            </div>
            <div class="ml-3">
              <p class="text-sm font-medium text-slate-900">{{ authStore.user?.name || 'Manager' }}</p>
              <p class="text-xs text-slate-500">Administrator</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="lg:pl-64 flex flex-col flex-1">
      <!-- Top Bar -->
      <div class="sticky top-0 z-10 flex-shrink-0 flex h-16 bg-white border-b border-slate-200">
        <div class="flex-1 px-4 flex justify-between">
          <div class="flex-1 flex">
            <!-- Mobile menu button -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="px-4 border-r border-slate-200 text-slate-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-slate-500 lg:hidden">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
              </svg>
            </button>
            
            <!-- Search -->
            <div class="flex-1 flex">
              <div class="w-full flex md:ml-0">
                <div class="relative w-full text-slate-400 focus-within:text-slate-600">
                  <div class="absolute inset-y-0 left-0 flex items-center pointer-events-none">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                  </div>
                  <input class="block w-full h-full pl-8 pr-3 py-2 border-transparent text-slate-900 placeholder-slate-500 focus:outline-none focus:placeholder-slate-400 focus:ring-0 focus:border-transparent sm:text-sm" placeholder="Search auctions, users, lots..." type="search" />
                </div>
              </div>
            </div>
          </div>
          
          <div class="ml-4 flex items-center md:ml-6">
            <!-- Notifications -->
            <button class="bg-white p-1 rounded-full text-slate-400 hover:text-slate-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500">
              <span class="sr-only">View notifications</span>
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4.5 5.5L9 10l-4.5 4.5L1 10l3.5-4.5z" />
              </svg>
              <span class="absolute -mt-1 -mr-1 h-4 w-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">3</span>
            </button>

            <!-- Back to site -->
            <router-link to="/" class="ml-3 bg-white p-1 rounded-full text-slate-400 hover:text-slate-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500">
              <span class="sr-only">Back to site</span>
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
              </svg>
            </router-link>
          </div>
        </div>
      </div>

      <!-- Main Content Area -->
      <main class="flex-1">
        <slot />
      </main>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useAuthStore } from '@/stores/auth'

const authStore = useAuthStore()
const mobileMenuOpen = ref(false)
</script>
