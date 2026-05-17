<template>
  <div class="bg-gradient-to-br from-slate-50 via-white to-gray-50 min-h-screen">
    <!-- Hero section -->
    <div class="relative bg-gradient-to-br from-slate-50 via-white to-gray-50 overflow-hidden">
      <!-- Professional background elements -->
      <div class="absolute inset-0">
        <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-bl from-slate-100/30 to-transparent rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-gradient-to-tr from-gray-100/30 to-transparent rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-gradient-to-r from-slate-200/20 to-gray-200/20 rounded-full blur-3xl"></div>
      </div>
      
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center min-h-[80vh] py-16">
          <!-- Content -->
          <div class="text-center lg:text-left">
            <!-- Logo -->
            <div class="mb-10 flex justify-center lg:justify-start">
              <div class="w-20 h-20 bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl flex items-center justify-center shadow-xl border border-slate-200">
                <img 
                  src="/src/assets/castle.png" 
                  alt="Auction House Logo" 
                  class="w-12 h-12 object-contain filter brightness-0 invert"
                />
              </div>
            </div>
            
            <!-- Headline -->
            <h1 class="text-5xl sm:text-6xl lg:text-7xl xl:text-8xl font-bold text-slate-900 leading-[0.9] tracking-tight">
              <span class="block font-light">Discover</span>
              <span class="block bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">Extraordinary</span>
              <span class="block bg-gradient-to-r from-slate-600 to-slate-500 bg-clip-text text-transparent">Treasures</span>
            </h1>
            
            <!-- Subtitle -->
            <p class="mt-8 text-xl sm:text-2xl lg:text-3xl text-slate-600 leading-relaxed max-w-3xl mx-auto lg:mx-0 font-light">
              Curated auctions featuring exceptional fine art, rare antiques, and collectibles from around the world. 
              <span class="text-slate-500">Experience the thrill of bidding on extraordinary pieces.</span>
            </p>
            
            <!-- CTA Buttons -->
            <div class="mt-12 flex flex-col sm:flex-row gap-6 justify-center lg:justify-start">
              <router-link
                to="/auctions"
                class="group inline-flex items-center justify-center px-10 py-5 bg-gradient-to-r from-slate-800 to-slate-900 text-white font-semibold rounded-2xl shadow-2xl hover:shadow-3xl hover:from-slate-900 hover:to-slate-800 transform hover:-translate-y-1 transition-all duration-300 border border-slate-700"
              >
                <span class="text-lg">Explore Auctions</span>
                <svg class="ml-3 w-5 h-5 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
              </router-link>
              <router-link
                to="/lots"
                class="group inline-flex items-center justify-center px-10 py-5 border-2 border-slate-300 text-slate-700 font-semibold rounded-2xl bg-white/80 backdrop-blur-sm hover:bg-slate-50 hover:border-slate-400 shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300"
              >
                <span class="text-lg">View Catalog</span>
                <svg class="ml-3 w-5 h-5 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
              </router-link>
            </div>
          </div>
          
          <!-- Hero Image -->
          <div class="relative">
            <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-slate-200">
              <img
                class="w-full h-80 sm:h-96 lg:h-[500px] object-cover"
                src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2069&q=80"
                alt="Auction house interior"
              />
              <!-- Professional overlay gradient -->
              <div class="absolute inset-0 bg-gradient-to-t from-slate-900/30 via-transparent to-transparent"></div>
            </div>
            
            <!-- Professional floating stats cards -->
            <div class="absolute -bottom-8 -left-8 bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl p-6 border border-slate-200">
              <div class="text-center">
                <div class="text-3xl font-bold text-slate-800">500+</div>
                <div class="text-sm text-slate-600 font-medium">Active Auctions</div>
                <div class="w-12 h-1 bg-gradient-to-r from-slate-400 to-slate-600 rounded-full mx-auto mt-2"></div>
              </div>
            </div>
            
            <div class="absolute -top-8 -right-8 bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl p-6 border border-slate-200">
              <div class="text-center">
                <div class="text-3xl font-bold text-slate-800">10K+</div>
                <div class="text-sm text-slate-600 font-medium">Trusted Bidders</div>
                <div class="w-12 h-1 bg-gradient-to-r from-slate-400 to-slate-600 rounded-full mx-auto mt-2"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

        <!-- Featured auctions section -->
        <div class="py-24 bg-gradient-to-br from-white via-slate-50 to-gray-50">
          <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
              <div class="inline-flex items-center px-4 py-2 bg-slate-100 rounded-full text-sm font-medium text-slate-600 mb-6">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                Featured Collections
              </div>
              <h2 class="text-5xl font-bold text-slate-900 sm:text-6xl mb-8 tracking-tight">
                <span class="bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">Exclusive</span>
                <span class="text-slate-700"> Auctions</span>
              </h2>
              <p class="text-xl text-slate-600 font-light max-w-4xl mx-auto leading-relaxed">
                Curated collections featuring exceptional fine art, rare antiques, and collectibles from renowned artists and collectors worldwide
              </p>
            </div>

        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
          <!-- Auction card 1 -->
          <div class="group bg-white/80 backdrop-blur-sm rounded-3xl shadow-xl overflow-hidden hover:shadow-2xl transform hover:-translate-y-3 transition-all duration-500 border border-slate-200">
            <div class="relative overflow-hidden">
              <img
                class="h-64 w-full object-cover group-hover:scale-110 transition-transform duration-700"
                src="https://images.unsplash.com/photo-1541961017774-22349e4a1262?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
                alt="Fine Art Auction"
              />
              <div class="absolute inset-0 bg-gradient-to-t from-slate-900/20 to-transparent"></div>
              <div class="absolute top-6 right-6">
                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-emerald-500 text-white shadow-lg backdrop-blur-sm">
                  <div class="w-2 h-2 bg-white rounded-full mr-2 animate-pulse"></div>
                  Live Now
                </span>
              </div>
            </div>
            <div class="p-8">
              <div class="flex items-center justify-between mb-4">
                <h3 class="text-2xl font-bold text-slate-900">Fine Art Collection</h3>
                <div class="w-12 h-1 bg-gradient-to-r from-slate-400 to-slate-600 rounded-full"></div>
              </div>
              <p class="text-slate-600 font-light leading-relaxed mb-6 text-lg">Contemporary and modern art pieces from renowned artists around the world</p>
              <div class="flex items-center justify-between">
                <div>
                  <span class="text-sm text-slate-500 font-medium">Starting Bid</span>
                  <div class="text-2xl font-bold text-slate-800">$1,000</div>
                </div>
                <button class="group/btn inline-flex items-center px-6 py-3 bg-slate-800 text-white rounded-xl font-semibold hover:bg-slate-900 transition-all duration-300 shadow-lg hover:shadow-xl">
                  View Details
                  <svg class="ml-2 w-4 h-4 group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <!-- Auction card 2 -->
          <div class="group bg-white/80 backdrop-blur-sm rounded-3xl shadow-xl overflow-hidden hover:shadow-2xl transform hover:-translate-y-3 transition-all duration-500 border border-slate-200">
            <div class="relative overflow-hidden">
              <img
                class="h-64 w-full object-cover group-hover:scale-110 transition-transform duration-700"
                src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
                alt="Antiques Auction"
              />
              <div class="absolute inset-0 bg-gradient-to-t from-slate-900/20 to-transparent"></div>
              <div class="absolute top-6 right-6">
                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-blue-500 text-white shadow-lg backdrop-blur-sm">
                  <svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                  </svg>
                  Upcoming
                </span>
              </div>
            </div>
            <div class="p-8">
              <div class="flex items-center justify-between mb-4">
                <h3 class="text-2xl font-bold text-slate-900">Antiques & Collectibles</h3>
                <div class="w-12 h-1 bg-gradient-to-r from-slate-400 to-slate-600 rounded-full"></div>
              </div>
              <p class="text-slate-600 font-light leading-relaxed mb-6 text-lg">Rare antiques and vintage collectibles from different eras</p>
              <div class="flex items-center justify-between">
                <div>
                  <span class="text-sm text-slate-500 font-medium">Starting Bid</span>
                  <div class="text-2xl font-bold text-slate-800">$500</div>
                </div>
                <button class="group/btn inline-flex items-center px-6 py-3 bg-slate-800 text-white rounded-xl font-semibold hover:bg-slate-900 transition-all duration-300 shadow-lg hover:shadow-xl">
                  View Details
                  <svg class="ml-2 w-4 h-4 group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <!-- Auction card 3 -->
          <div class="group bg-white/80 backdrop-blur-sm rounded-3xl shadow-xl overflow-hidden hover:shadow-2xl transform hover:-translate-y-3 transition-all duration-500 border border-slate-200">
            <div class="relative overflow-hidden">
              <img
                class="h-64 w-full object-cover group-hover:scale-110 transition-transform duration-700"
                src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
                alt="Jewelry Auction"
              />
              <div class="absolute inset-0 bg-gradient-to-t from-slate-900/20 to-transparent"></div>
              <div class="absolute top-6 right-6">
                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-amber-500 text-white shadow-lg backdrop-blur-sm">
                  <svg class="w-3 h-3 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                  </svg>
                  Timed
                </span>
              </div>
            </div>
            <div class="p-8">
              <div class="flex items-center justify-between mb-4">
                <h3 class="text-2xl font-bold text-slate-900">Luxury Jewelry</h3>
                <div class="w-12 h-1 bg-gradient-to-r from-slate-400 to-slate-600 rounded-full"></div>
              </div>
              <p class="text-slate-600 font-light leading-relaxed mb-6 text-lg">Exquisite jewelry pieces and luxury accessories</p>
              <div class="flex items-center justify-between">
                <div>
                  <span class="text-sm text-slate-500 font-medium">Starting Bid</span>
                  <div class="text-2xl font-bold text-slate-800">$2,000</div>
                </div>
                <button class="group/btn inline-flex items-center px-6 py-3 bg-slate-800 text-white rounded-xl font-semibold hover:bg-slate-900 transition-all duration-300 shadow-lg hover:shadow-xl">
                  View Details
                  <svg class="ml-2 w-4 h-4 group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="mt-20 text-center">
              <router-link
                to="/auctions"
                class="group inline-flex items-center justify-center px-12 py-5 border border-slate-300 text-lg font-semibold rounded-2xl text-slate-700 bg-white/80 backdrop-blur-sm hover:bg-slate-50 hover:border-slate-400 shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300"
              >
            <span>Explore All Collections</span>
            <svg class="ml-3 w-5 h-5 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
          </router-link>
        </div>
      </div>
    </div>

        <!-- Features section -->
        <div class="py-24 bg-gradient-to-br from-slate-50 via-white to-gray-50">
          <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
              <div class="inline-flex items-center px-4 py-2 bg-slate-100 rounded-full text-sm font-medium text-slate-600 mb-6">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Why Choose Us
              </div>
              <h2 class="text-5xl font-bold text-slate-900 sm:text-6xl mb-8 tracking-tight">
                <span class="bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">Trusted</span>
                <span class="text-slate-700"> Excellence</span>
              </h2>
              <p class="text-xl text-slate-600 font-light max-w-4xl mx-auto leading-relaxed">
                We provide the highest standards of authentication, security, and service in the auction industry
              </p>
            </div>

        <div class="grid grid-cols-1 gap-12 sm:grid-cols-2 lg:grid-cols-3">
          <div class="group text-center">
            <div class="mx-auto h-24 w-24 bg-gradient-to-br from-slate-800 to-slate-900 rounded-3xl flex items-center justify-center shadow-2xl group-hover:shadow-3xl group-hover:scale-110 transition-all duration-500 border border-slate-200">
              <svg class="h-12 w-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <h3 class="mt-8 text-2xl font-bold text-slate-900 mb-4">Authenticated Items</h3>
            <p class="text-slate-600 font-light leading-relaxed text-lg">Every item is professionally authenticated by certified experts and comes with detailed certificates of authenticity and provenance.</p>
          </div>

          <div class="group text-center">
            <div class="mx-auto h-24 w-24 bg-gradient-to-br from-slate-800 to-slate-900 rounded-3xl flex items-center justify-center shadow-2xl group-hover:shadow-3xl group-hover:scale-110 transition-all duration-500 border border-slate-200">
              <svg class="h-12 w-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
              </svg>
            </div>
            <h3 class="mt-8 text-2xl font-bold text-slate-900 mb-4">Transparent Bidding</h3>
            <p class="text-slate-600 font-light leading-relaxed text-lg">Fair and transparent bidding process with real-time updates, comprehensive lot information, and professional auction management.</p>
          </div>

          <div class="group text-center">
            <div class="mx-auto h-24 w-24 bg-gradient-to-br from-slate-800 to-slate-900 rounded-3xl flex items-center justify-center shadow-2xl group-hover:shadow-3xl group-hover:scale-110 transition-all duration-500 border border-slate-200">
              <svg class="h-12 w-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
              </svg>
            </div>
            <h3 class="mt-8 text-2xl font-bold text-slate-900 mb-4">Secure Payments</h3>
            <p class="text-slate-600 font-light leading-relaxed text-lg">Bank-level security with encrypted payment processing, multiple payment options, and comprehensive buyer protection policies.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
// No additional logic needed for the home page
</script>
