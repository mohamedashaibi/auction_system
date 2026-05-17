import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { lotService, type Lot, type CreateLotData, type UpdateLotData } from '@/services/lot'

export const useLotStore = defineStore('lot', () => {
  const lots = ref<Lot[]>([])
  const currentLot = ref<Lot | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)
  const pagination = ref({
    current_page: 1,
    last_page: 1,
    per_page: 15,
    total: 0
  })

  const activeLots = computed(() => 
    lots.value.filter(lot => lot.status === 'active')
  )

  const soldLots = computed(() => 
    lots.value.filter(lot => lot.status === 'sold')
  )

  const draftLots = computed(() => 
    lots.value.filter(lot => lot.status === 'draft')
  )

  const getLots = async (params?: {
    status?: string
    search?: string
    artist?: string
    medium?: string
    year_from?: number
    year_to?: number
    price_min?: number
    price_max?: number
    page?: number
    per_page?: number
  }) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await lotService.getLots(params)
      lots.value = response.data
      if (response.meta) {
        pagination.value = response.meta
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch lots'
      throw err
    } finally {
      loading.value = false
    }
  }

  const getLot = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await lotService.getLot(id)
      currentLot.value = response.data
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch lot'
      throw err
    } finally {
      loading.value = false
    }
  }

  const createLot = async (data: CreateLotData) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await lotService.createLot(data)
      lots.value.unshift(response.data)
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to create lot'
      throw err
    } finally {
      loading.value = false
    }
  }

  const updateLot = async (id: number, data: UpdateLotData) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await lotService.updateLot(id, data)
      const index = lots.value.findIndex(lot => lot.id === id)
      if (index !== -1) {
        lots.value[index] = response.data
      }
      if (currentLot.value?.id === id) {
        currentLot.value = response.data
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to update lot'
      throw err
    } finally {
      loading.value = false
    }
  }

  const deleteLot = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      await lotService.deleteLot(id)
      lots.value = lots.value.filter(lot => lot.id !== id)
      if (currentLot.value?.id === id) {
        currentLot.value = null
      }
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to delete lot'
      throw err
    } finally {
      loading.value = false
    }
  }

  const activateLot = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await lotService.activateLot(id)
      const index = lots.value.findIndex(lot => lot.id === id)
      if (index !== -1) {
        lots.value[index] = response.data
      }
      if (currentLot.value?.id === id) {
        currentLot.value = response.data
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to activate lot'
      throw err
    } finally {
      loading.value = false
    }
  }

  const markSoldLot = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await lotService.markSoldLot(id)
      const index = lots.value.findIndex(lot => lot.id === id)
      if (index !== -1) {
        lots.value[index] = response.data
      }
      if (currentLot.value?.id === id) {
        currentLot.value = response.data
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to mark lot as sold'
      throw err
    } finally {
      loading.value = false
    }
  }

  const withdrawLot = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await lotService.withdrawLot(id)
      const index = lots.value.findIndex(lot => lot.id === id)
      if (index !== -1) {
        lots.value[index] = response.data
      }
      if (currentLot.value?.id === id) {
        currentLot.value = response.data
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to withdraw lot'
      throw err
    } finally {
      loading.value = false
    }
  }

  const clearError = () => {
    error.value = null
  }

  const setCurrentLot = (lot: Lot | null) => {
    currentLot.value = lot
  }

  return {
    lots,
    currentLot,
    loading,
    error,
    pagination,
    activeLots,
    soldLots,
    draftLots,
    getLots,
    getLot,
    createLot,
    updateLot,
    deleteLot,
    activateLot,
    markSoldLot,
    withdrawLot,
    clearError,
    setCurrentLot
  }
})
