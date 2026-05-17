import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { bidService, type Bid, type CreateBidData, type UpdateBidData } from '@/services/bid'

export const useBidStore = defineStore('bid', () => {
  const bids = ref<Bid[]>([])
  const currentBid = ref<Bid | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)
  const pagination = ref({
    current_page: 1,
    last_page: 1,
    per_page: 15,
    total: 0
  })

  const activeBids = computed(() => 
    bids.value.filter(bid => bid.status === 'active')
  )

  const winningBids = computed(() => 
    bids.value.filter(bid => bid.status === 'winning')
  )

  const outbidBids = computed(() => 
    bids.value.filter(bid => bid.status === 'outbid')
  )

  const getBids = async (params?: {
    lot_id?: number
    auction_id?: number
    bidder_id?: number
    status?: string
    type?: string
    page?: number
    per_page?: number
  }) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await bidService.getBids(params)
      bids.value = response.data
      if (response.meta) {
        pagination.value = response.meta
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch bids'
      throw err
    } finally {
      loading.value = false
    }
  }

  const getBid = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await bidService.getBid(id)
      currentBid.value = response.data
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch bid'
      throw err
    } finally {
      loading.value = false
    }
  }

  const createBid = async (data: CreateBidData) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await bidService.createBid(data)
      bids.value.unshift(response.data)
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to create bid'
      throw err
    } finally {
      loading.value = false
    }
  }

  const updateBid = async (id: number, data: UpdateBidData) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await bidService.updateBid(id, data)
      const index = bids.value.findIndex(bid => bid.id === id)
      if (index !== -1) {
        bids.value[index] = response.data
      }
      if (currentBid.value?.id === id) {
        currentBid.value = response.data
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to update bid'
      throw err
    } finally {
      loading.value = false
    }
  }

  const deleteBid = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      await bidService.deleteBid(id)
      bids.value = bids.value.filter(bid => bid.id !== id)
      if (currentBid.value?.id === id) {
        currentBid.value = null
      }
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to delete bid'
      throw err
    } finally {
      loading.value = false
    }
  }

  const cancelBid = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await bidService.cancelBid(id)
      const index = bids.value.findIndex(bid => bid.id === id)
      if (index !== -1) {
        bids.value[index] = response.data
      }
      if (currentBid.value?.id === id) {
        currentBid.value = response.data
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to cancel bid'
      throw err
    } finally {
      loading.value = false
    }
  }

  const getLotBids = async (lotId: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await bidService.getLotBids(lotId)
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch lot bids'
      throw err
    } finally {
      loading.value = false
    }
  }

  const getAuctionBids = async (auctionId: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await bidService.getAuctionBids(auctionId)
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch auction bids'
      throw err
    } finally {
      loading.value = false
    }
  }

  const getUserBids = async () => {
    loading.value = true
    error.value = null
    
    try {
      const response = await bidService.getUserBids()
      bids.value = response.data
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch user bids'
      throw err
    } finally {
      loading.value = false
    }
  }

  const clearError = () => {
    error.value = null
  }

  const setCurrentBid = (bid: Bid | null) => {
    currentBid.value = bid
  }

  return {
    bids,
    currentBid,
    loading,
    error,
    pagination,
    activeBids,
    winningBids,
    outbidBids,
    getBids,
    getBid,
    createBid,
    updateBid,
    deleteBid,
    cancelBid,
    getLotBids,
    getAuctionBids,
    getUserBids,
    clearError,
    setCurrentBid
  }
})
