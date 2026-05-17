import api from './api'

export interface Bid {
  id: number
  amount: number
  type: 'live' | 'online' | 'proxy' | 'phone'
  status: 'active' | 'outbid' | 'winning' | 'cancelled'
  bid_time: string
  notes?: string
  bidder_id: number
  lot_id: number
  bidder?: {
    id: number
    name: string
    email: string
  }
  lot?: {
    id: number
    lot_number: string
    title: string
    current_bid: number
    bid_increment: number
  }
  formatted_amount?: string
  created_at: string
  updated_at: string
}

export interface CreateBidData {
  amount: number
  type: 'live' | 'online' | 'proxy' | 'phone'
  notes?: string
  lot_id: number
}

export interface UpdateBidData {
  amount?: number
  type?: 'live' | 'online' | 'proxy' | 'phone'
  notes?: string
}

export const bidService = {
  async getBids(params?: {
    lot_id?: number
    auction_id?: number
    bidder_id?: number
    status?: string
    type?: string
    page?: number
    per_page?: number
  }): Promise<{ data: Bid[]; meta: any }> {
    const response = await api.get('/bids', { params })
    return response.data
  },

  async getBid(id: number): Promise<{ data: Bid }> {
    const response = await api.get(`/bids/${id}`)
    return response.data
  },

  async createBid(data: CreateBidData): Promise<{ data: Bid }> {
    const response = await api.post('/bids', data)
    return response.data
  },

  async updateBid(id: number, data: UpdateBidData): Promise<{ data: Bid }> {
    const response = await api.put(`/bids/${id}`, data)
    return response.data
  },

  async deleteBid(id: number): Promise<void> {
    await api.delete(`/bids/${id}`)
  },

  async cancelBid(id: number): Promise<{ data: Bid }> {
    const response = await api.post(`/bids/${id}/cancel`)
    return response.data
  },

  async getLotBids(lotId: number): Promise<{ data: Bid[] }> {
    const response = await api.get(`/bids/lot/${lotId}`)
    return response.data
  },

  async getAuctionBids(auctionId: number): Promise<{ data: Bid[] }> {
    const response = await api.get(`/bids/auction/${auctionId}`)
    return response.data
  },

  async getUserBids(): Promise<{ data: Bid[] }> {
    const response = await api.get('/my-bids')
    return response.data
  }
}
