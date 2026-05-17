<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
      <h1 class="text-3xl font-bold text-gray-900">Profile</h1>
      <p class="mt-2 text-gray-600">Manage your account information and preferences</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- Profile Information -->
      <div class="lg:col-span-2">
        <div class="bg-white shadow rounded-lg">
          <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-6">Profile Information</h3>
            
            <form @submit.prevent="updateProfile" class="space-y-6">
              <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                  <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                  <input
                    id="name"
                    v-model="profile.name"
                    type="text"
                    required
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-auction-500 focus:border-auction-500 sm:text-sm"
                  />
                </div>
                
                <div>
                  <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                  <input
                    id="email"
                    v-model="profile.email"
                    type="email"
                    required
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-auction-500 focus:border-auction-500 sm:text-sm"
                  />
                </div>
              </div>

              <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                <input
                  id="phone"
                  v-model="profile.phone"
                  type="tel"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-auction-500 focus:border-auction-500 sm:text-sm"
                />
              </div>

              <div>
                <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                <textarea
                  id="address"
                  v-model="profile.address"
                  rows="3"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-auction-500 focus:border-auction-500 sm:text-sm"
                />
              </div>

              <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                <div>
                  <label for="city" class="block text-sm font-medium text-gray-700">City</label>
                  <input
                    id="city"
                    v-model="profile.city"
                    type="text"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-auction-500 focus:border-auction-500 sm:text-sm"
                  />
                </div>
                
                <div>
                  <label for="state" class="block text-sm font-medium text-gray-700">State</label>
                  <input
                    id="state"
                    v-model="profile.state"
                    type="text"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-auction-500 focus:border-auction-500 sm:text-sm"
                  />
                </div>
                
                <div>
                  <label for="postal_code" class="block text-sm font-medium text-gray-700">Postal Code</label>
                  <input
                    id="postal_code"
                    v-model="profile.postal_code"
                    type="text"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-auction-500 focus:border-auction-500 sm:text-sm"
                  />
                </div>
              </div>

              <div class="flex justify-end">
                <button
                  type="submit"
                  :disabled="loading"
                  class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-auction-600 hover:bg-auction-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-auction-500 disabled:opacity-50"
                >
                  {{ loading ? 'Updating...' : 'Update Profile' }}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Account Summary -->
      <div class="lg:col-span-1">
        <div class="bg-white shadow rounded-lg">
          <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Account Summary</h3>
            
            <dl class="space-y-4">
              <div>
                <dt class="text-sm font-medium text-gray-500">Member Since</dt>
                <dd class="text-sm text-gray-900">{{ formatDate(authStore.user?.created_at || '') }}</dd>
              </div>
              
              <div>
                <dt class="text-sm font-medium text-gray-500">Roles</dt>
                <dd class="text-sm text-gray-900">
                  <span
                    v-for="role in authStore.user?.roles"
                    :key="role"
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-auction-100 text-auction-800 mr-1"
                  >
                    {{ role }}
                  </span>
                </dd>
              </div>
              
              <div>
                <dt class="text-sm font-medium text-gray-500">Status</dt>
                <dd class="text-sm text-gray-900">
                  <span
                    :class="{
                      'bg-green-100 text-green-800': authStore.user?.status === 'active',
                      'bg-red-100 text-red-800': authStore.user?.status === 'inactive'
                    }"
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                  >
                    {{ authStore.user?.status }}
                  </span>
                </dd>
              </div>
            </dl>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'

const authStore = useAuthStore()

const loading = ref(false)
const profile = ref({
  name: '',
  email: '',
  phone: '',
  address: '',
  city: '',
  state: '',
  postal_code: ''
})

const updateProfile = async () => {
  loading.value = true
  try {
    // Here you would typically call an API to update the profile
    // For now, we'll just simulate the update
    await new Promise(resolve => setTimeout(resolve, 1000))
    console.log('Profile updated:', profile.value)
  } catch (error) {
    console.error('Error updating profile:', error)
  } finally {
    loading.value = false
  }
}

const formatDate = (dateString: string) => {
  if (!dateString) return 'N/A'
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

onMounted(() => {
  if (authStore.user) {
    profile.value = {
      name: authStore.user.name,
      email: authStore.user.email,
      phone: authStore.user.phone || '',
      address: authStore.user.address || '',
      city: authStore.user.city || '',
      state: authStore.user.state || '',
      postal_code: authStore.user.postal_code || ''
    }
  }
})
</script>
