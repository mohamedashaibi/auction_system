import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { authService, type User, type LoginCredentials, type RegisterData } from '@/services/auth'

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(null)
  const token = ref<string | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)

  const isAuthenticated = computed(() => !!token.value)
  const isAdmin = computed(() => user.value?.roles?.includes('admin') || false)
  const isAuctioneer = computed(() => user.value?.roles?.includes('auctioneer') || false)
  const isBidder = computed(() => user.value?.roles?.includes('bidder') || false)
  const isConsignor = computed(() => user.value?.roles?.includes('consignor') || false)
  
  // Department manager roles
  const isRegistrationManager = computed(() => user.value?.roles?.includes('registration_manager') || false)
  const isAuctionManager = computed(() => user.value?.roles?.includes('auction_manager') || false)
  const isFinancialManager = computed(() => user.value?.roles?.includes('financial_manager') || false)
  
  // Department staff roles
  const isRegistrationStaff = computed(() => user.value?.roles?.includes('registration_staff') || false)
  const isFinancialStaff = computed(() => user.value?.roles?.includes('financial_staff') || false)

  const login = async (credentials: LoginCredentials) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await authService.login(credentials)
      if (response.success) {
        user.value = response.data.user
        token.value = response.data.token
        authService.setAuthData(response.data.user, response.data.token)
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Login failed'
      throw err
    } finally {
      loading.value = false
    }
  }

  const register = async (data: RegisterData) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await authService.register(data)
      if (response.success) {
        user.value = response.data.user
        token.value = response.data.token
        authService.setAuthData(response.data.user, response.data.token)
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Registration failed'
      throw err
    } finally {
      loading.value = false
    }
  }

  const logout = async () => {
    loading.value = true
    
    try {
      await authService.logout()
    } catch (err) {
      console.error('Logout error:', err)
    } finally {
      user.value = null
      token.value = null
      localStorage.removeItem('auth_token')
      localStorage.removeItem('user')
      loading.value = false
    }
  }

  const getMe = async () => {
    loading.value = true
    error.value = null
    
    try {
      const response = await authService.getMe()
      if (response.success) {
        user.value = response.data
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to get user data'
      throw err
    } finally {
      loading.value = false
    }
  }

  const refresh = async () => {
    loading.value = true
    error.value = null
    
    try {
      const response = await authService.refresh()
      if (response.success) {
        user.value = response.data.user
        token.value = response.data.token
        authService.setAuthData(response.data.user, response.data.token)
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Token refresh failed'
      throw err
    } finally {
      loading.value = false
    }
  }

  const initializeAuth = () => {
    const storedToken = localStorage.getItem('auth_token')
    const storedUser = localStorage.getItem('user')
    
    if (storedToken && storedUser) {
      token.value = storedToken
      user.value = JSON.parse(storedUser)
    }
  }

  const clearError = () => {
    error.value = null
  }

  return {
    user,
    token,
    loading,
    error,
    isAuthenticated,
    isAdmin,
    isAuctioneer,
    isBidder,
    isConsignor,
    isRegistrationManager,
    isAuctionManager,
    isFinancialManager,
    isRegistrationStaff,
    isFinancialStaff,
    login,
    register,
    logout,
    getMe,
    refresh,
    initializeAuth,
    clearError
  }
})
