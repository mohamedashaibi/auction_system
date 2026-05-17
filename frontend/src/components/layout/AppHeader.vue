<template>
  <header 
    class="backdrop-blur-2xl shadow-2xl border-b border-slate-100 sticky top-0 z-50 transition-all duration-300"
    :class="isScrolled ? 'bg-white/80' : 'bg-white/98'"
  >
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
      <div class="flex justify-between items-center h-24">
        <!-- Logo and brand -->
        <div class="flex items-center">
          <router-link to="/" class="group flex items-center space-x-4">
            <div class="relative">
              <div class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-2xl border-2 border-slate-200 bg-gradient-to-br from-slate-900 to-slate-800 group-hover:shadow-3xl group-hover:scale-105 transition-all duration-500">
                <img 
                  src="/src/assets/castle.png" 
                  alt="Auction House Logo" 
                  class="w-8 h-8 object-contain filter brightness-0 invert"
                />
              </div>
              <div class="absolute inset-0 rounded-2xl bg-gradient-to-br from-slate-800/20 to-slate-900/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <div class="flex flex-col">
              <span class="text-2xl font-bold text-slate-900 group-hover:text-slate-700 transition-colors duration-300">Castle</span>
              <span class="text-sm font-medium text-slate-500 -mt-1 group-hover:text-slate-400 transition-colors duration-300">Auction House</span>
            </div>
          </router-link>
        </div>

        <!-- Desktop Navigation -->
        <nav class="hidden md:flex items-center space-x-1">
          <router-link
            to="/auctions"
            class="group relative px-6 py-3 rounded-2xl text-sm font-semibold transition-all duration-300"
            :class="$route.name === 'auctions' 
              ? 'text-slate-900 bg-slate-100 shadow-lg border border-slate-200' 
              : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'"
          >
            <span class="relative z-10">Auctions</span>
            <div v-if="$route.name === 'auctions'" class="absolute inset-0 bg-slate-100 rounded-2xl"></div>
            <div v-else class="absolute inset-0 bg-slate-50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          </router-link>
          <router-link
            to="/lots"
            class="group relative px-6 py-3 rounded-2xl text-sm font-semibold transition-all duration-300"
            :class="$route.name === 'lots' 
              ? 'text-slate-900 bg-slate-100 shadow-lg border border-slate-200' 
              : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'"
          >
            <span class="relative z-10">Lots</span>
            <div v-if="$route.name === 'lots'" class="absolute inset-0 bg-slate-100 rounded-2xl"></div>
            <div v-else class="absolute inset-0 bg-slate-50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          </router-link>
          <router-link
            to="/categories"
            class="group relative px-6 py-3 rounded-2xl text-sm font-semibold transition-all duration-300"
            :class="$route.name === 'categories' 
              ? 'text-slate-900 bg-slate-100 shadow-lg border border-slate-200' 
              : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50'"
          >
            <span class="relative z-10">Categories</span>
            <div v-if="$route.name === 'categories'" class="absolute inset-0 bg-slate-100 rounded-2xl"></div>
            <div v-else class="absolute inset-0 bg-slate-50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          </router-link>
        </nav>

        <!-- User menu -->
        <div class="flex items-center space-x-6">
          <template v-if="authStore.isAuthenticated">
            <!-- Bidding actions for bidders -->
            <template v-if="authStore.isBidder">
              <router-link
                to="/my-bids"
                class="group relative px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:text-slate-900 transition-all duration-300 hover:bg-slate-50"
              >
                <span class="relative z-10">My Bids</span>
                <div class="absolute inset-0 bg-slate-50 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
              </router-link>
            </template>

            <!-- Admin/Auctioneer actions -->
            <template v-if="authStore.isAdmin || authStore.isAuctioneer">
              <router-link
                to="/auctions/create"
                class="group relative px-6 py-3 bg-gradient-to-r from-slate-900 to-slate-800 text-white rounded-2xl text-sm font-semibold shadow-2xl hover:shadow-3xl transform hover:-translate-y-1 transition-all duration-500 border border-slate-700"
              >
                <span class="relative z-10 flex items-center space-x-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                  </svg>
                  <span>Create Auction</span>
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-slate-800 to-slate-700 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
              </router-link>
            </template>

            <!-- Management Dashboard -->
            <template v-if="authStore.isAdmin">
              <router-link
                to="/management"
                class="group relative px-6 py-3 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-2xl text-sm font-semibold shadow-2xl hover:shadow-3xl transform hover:-translate-y-1 transition-all duration-500 border border-purple-500"
              >
                <span class="relative z-10 flex items-center space-x-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                  </svg>
                  <span>Management</span>
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
              </router-link>
            </template>

            <!-- User dropdown -->
            <div class="relative" ref="userMenuRef">
              <button
                @click="toggleUserMenu"
                class="group flex items-center space-x-3 px-5 py-3 rounded-2xl text-sm font-semibold text-slate-600 hover:text-slate-900 transition-all duration-300 hover:bg-slate-50 shadow-sm hover:shadow-lg"
              >
                <div class="w-10 h-10 bg-gradient-to-br from-slate-900 to-slate-800 rounded-2xl flex items-center justify-center text-white text-sm font-bold shadow-lg group-hover:shadow-xl transition-all duration-300">
                  {{ authStore.user?.name?.charAt(0).toUpperCase() }}
                </div>
                <span class="hidden md:block font-medium">{{ authStore.user?.name }}</span>
                <ChevronDownIcon class="w-4 h-4 transition-transform duration-300" :class="showUserMenu ? 'rotate-180' : ''" />
              </button>

              <!-- Dropdown menu -->
              <div
                v-if="showUserMenu"
                class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl py-2 z-50 border border-gray-200/50 backdrop-blur-sm"
              >
                <div class="px-4 py-2 border-b border-gray-100">
                  <p class="text-sm font-medium text-gray-900">{{ authStore.user?.name }}</p>
                  <p class="text-xs text-gray-500">{{ authStore.user?.email }}</p>
                </div>
                <router-link
                  to="/dashboard"
                  class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors duration-200"
                  @click="closeUserMenu"
                >
                  <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z" />
                  </svg>
                  Dashboard
                </router-link>
                <router-link
                  to="/profile"
                  class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors duration-200"
                  @click="closeUserMenu"
                >
                  <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                  Profile
                </router-link>
                <template v-if="authStore.isAdmin">
                  <router-link
                    to="/admin"
                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors duration-200"
                    @click="closeUserMenu"
                  >
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Admin Panel
                  </router-link>
                </template>
                <div class="border-t border-gray-100 my-1"></div>
                <button
                  @click="handleLogout"
                  class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors duration-200"
                >
                  <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                  </svg>
                  Sign out
                </button>
              </div>
            </div>
          </template>

          <template v-else>
            <router-link
              to="/login"
              class="group relative px-6 py-3 rounded-2xl text-sm font-semibold text-slate-700 hover:text-slate-900 transition-all duration-300 hover:bg-slate-50 border border-slate-200 shadow-sm hover:shadow-lg"
            >
              <span class="relative z-10 flex items-center">
                <svg class="w-4 h-4 mr-2 text-slate-500 group-hover:text-slate-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                </svg>
                Sign in
              </span>
              <div class="absolute inset-0 bg-slate-50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </router-link>
            <router-link
              to="/register"
              class="group relative px-8 py-3 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white rounded-2xl text-sm font-semibold shadow-2xl hover:shadow-3xl transform hover:-translate-y-1 transition-all duration-500 border border-slate-700 overflow-hidden"
            >
              <span class="relative z-10 flex items-center">
                <svg class="w-4 h-4 mr-2 text-white group-hover:text-slate-100 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                Create Account
              </span>
              <div class="absolute inset-0 bg-gradient-to-r from-slate-800 via-slate-700 to-slate-800 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
              <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
            </router-link>
          </template>

          <!-- Mobile menu button -->
          <button
            @click="toggleMobileMenu"
            class="md:hidden group inline-flex items-center justify-center p-3 rounded-2xl text-slate-700 hover:text-slate-900 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-slate-500 transition-all duration-300 shadow-sm hover:shadow-lg"
          >
            <Bars3Icon v-if="!showMobileMenu" class="w-6 h-6 transition-transform duration-300" />
            <XMarkIcon v-else class="w-6 h-6 transition-transform duration-300 rotate-90" />
          </button>
        </div>
      </div>

      <!-- Mobile menu -->
      <div v-if="showMobileMenu" class="md:hidden">
        <div class="px-6 pt-6 pb-8 space-y-3 border-t border-slate-200 bg-gradient-to-br from-slate-50 to-white">
          <router-link
            to="/auctions"
            class="group flex items-center px-6 py-4 text-slate-700 hover:text-slate-900 hover:bg-slate-50 rounded-2xl text-base font-semibold transition-all duration-300 shadow-sm hover:shadow-lg"
            @click="closeMobileMenu"
          >
            <svg class="w-5 h-5 mr-4 text-slate-500 group-hover:text-slate-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
            Auctions
          </router-link>
          <router-link
            to="/lots"
            class="group flex items-center px-6 py-4 text-slate-700 hover:text-slate-900 hover:bg-slate-50 rounded-2xl text-base font-semibold transition-all duration-300 shadow-sm hover:shadow-lg"
            @click="closeMobileMenu"
          >
            <svg class="w-5 h-5 mr-4 text-slate-500 group-hover:text-slate-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            Lots
          </router-link>
          <router-link
            to="/categories"
            class="group flex items-center px-6 py-4 text-slate-700 hover:text-slate-900 hover:bg-slate-50 rounded-2xl text-base font-semibold transition-all duration-300 shadow-sm hover:shadow-lg"
            @click="closeMobileMenu"
          >
            <svg class="w-5 h-5 mr-4 text-slate-500 group-hover:text-slate-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
            </svg>
            Categories
          </router-link>
          
          <template v-if="authStore.isAuthenticated">
            <div class="border-t border-slate-200 my-2"></div>
            <router-link
              to="/dashboard"
              class="flex items-center px-4 py-3 text-slate-700 hover:text-slate-800 hover:bg-white rounded-xl text-base font-semibold transition-all duration-300"
              @click="closeMobileMenu"
            >
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z" />
              </svg>
              Dashboard
            </router-link>
            <router-link
              to="/my-bids"
              v-if="authStore.isBidder"
              class="flex items-center px-4 py-3 text-slate-700 hover:text-slate-800 hover:bg-white rounded-xl text-base font-semibold transition-all duration-300"
              @click="closeMobileMenu"
            >
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
              </svg>
              My Bids
            </router-link>
            <button
              @click="handleLogout"
              class="flex items-center w-full px-4 py-3 text-red-600 hover:bg-red-50 rounded-xl text-base font-semibold transition-all duration-300"
            >
              <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg>
              Sign out
            </button>
          </template>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { ChevronDownIcon, Bars3Icon, XMarkIcon } from '@heroicons/vue/24/outline'

const router = useRouter()
const authStore = useAuthStore()

const showUserMenu = ref(false)
const showMobileMenu = ref(false)
const userMenuRef = ref<HTMLElement>()
const isScrolled = ref(false)

const toggleUserMenu = () => {
  showUserMenu.value = !showUserMenu.value
}

const toggleMobileMenu = () => {
  showMobileMenu.value = !showMobileMenu.value
}

const closeUserMenu = () => {
  showUserMenu.value = false
}

const closeMobileMenu = () => {
  showMobileMenu.value = false
}

const handleLogout = async () => {
  await authStore.logout()
  router.push('/')
  closeUserMenu()
  closeMobileMenu()
}

// Close dropdown when clicking outside
const handleClickOutside = (event: Event) => {
  if (userMenuRef.value && !userMenuRef.value.contains(event.target as Node)) {
    showUserMenu.value = false
  }
}

// Handle scroll for navbar opacity
const handleScroll = () => {
  isScrolled.value = window.scrollY > 50
}

onMounted(() => {
  document.addEventListener('click', handleClickOutside)
  window.addEventListener('scroll', handleScroll)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
  window.removeEventListener('scroll', handleScroll)
})
</script>
