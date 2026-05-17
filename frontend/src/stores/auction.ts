import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { auctionService, type Auction, type CreateAuctionData, type UpdateAuctionData } from '@/services/auction'

export const useAuctionStore = defineStore('auction', () => {
  const auctions = ref<Auction[]>([])
  const currentAuction = ref<Auction | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)
  const pagination = ref({
    current_page: 1,
    last_page: 1,
    per_page: 15,
    total: 0
  })

  const activeAuctions = computed(() => 
    auctions.value.filter(auction => auction.status === 'active')
  )

  const scheduledAuctions = computed(() => 
    auctions.value.filter(auction => auction.status === 'scheduled')
  )

  const completedAuctions = computed(() => 
    auctions.value.filter(auction => auction.status === 'completed')
  )

  const getAuctions = async (params?: {
    status?: string
    type?: string
    category?: string
    search?: string
    page?: number
    per_page?: number
  }) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await auctionService.getAuctions(params)
      auctions.value = response.data
      if (response.meta) {
        pagination.value = response.meta
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch auctions'
      throw err
    } finally {
      loading.value = false
    }
  }

  const getAuction = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await auctionService.getAuction(id)
      currentAuction.value = response.data
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch auction'
      throw err
    } finally {
      loading.value = false
    }
  }

  const createAuction = async (data: CreateAuctionData) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await auctionService.createAuction(data)
      auctions.value.unshift(response.data)
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to create auction'
      throw err
    } finally {
      loading.value = false
    }
  }

  const updateAuction = async (id: number, data: UpdateAuctionData) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await auctionService.updateAuction(id, data)
      const index = auctions.value.findIndex(auction => auction.id === id)
      if (index !== -1) {
        auctions.value[index] = response.data
      }
      if (currentAuction.value?.id === id) {
        currentAuction.value = response.data
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to update auction'
      throw err
    } finally {
      loading.value = false
    }
  }

  const deleteAuction = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      await auctionService.deleteAuction(id)
      auctions.value = auctions.value.filter(auction => auction.id !== id)
      if (currentAuction.value?.id === id) {
        currentAuction.value = null
      }
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to delete auction'
      throw err
    } finally {
      loading.value = false
    }
  }

  const startAuction = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await auctionService.startAuction(id)
      const index = auctions.value.findIndex(auction => auction.id === id)
      if (index !== -1) {
        auctions.value[index] = response.data
      }
      if (currentAuction.value?.id === id) {
        currentAuction.value = response.data
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to start auction'
      throw err
    } finally {
      loading.value = false
    }
  }

  const pauseAuction = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await auctionService.pauseAuction(id)
      const index = auctions.value.findIndex(auction => auction.id === id)
      if (index !== -1) {
        auctions.value[index] = response.data
      }
      if (currentAuction.value?.id === id) {
        currentAuction.value = response.data
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to pause auction'
      throw err
    } finally {
      loading.value = false
    }
  }

  const completeAuction = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await auctionService.completeAuction(id)
      const index = auctions.value.findIndex(auction => auction.id === id)
      if (index !== -1) {
        auctions.value[index] = response.data
      }
      if (currentAuction.value?.id === id) {
        currentAuction.value = response.data
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to complete auction'
      throw err
    } finally {
      loading.value = false
    }
  }

  const clearError = () => {
    error.value = null
  }

  const setCurrentAuction = (auction: Auction | null) => {
    currentAuction.value = auction
  }

  return {
    auctions,
    currentAuction,
    loading,
    error,
    pagination,
    activeAuctions,
    scheduledAuctions,
    completedAuctions,
    getAuctions,
    getAuction,
    createAuction,
    updateAuction,
    deleteAuction,
    startAuction,
    pauseAuction,
    completeAuction,
    clearError,
    setCurrentAuction
  }
})
