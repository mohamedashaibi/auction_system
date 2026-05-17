import api from './api'

export interface Auction {
  id: number
  title: string
  description: string
  starting_price: number
  reserve_price?: number
  current_bid?: number
  bid_increment: number
  start_time: string
  end_time: string
  status: 'draft' | 'scheduled' | 'active' | 'paused' | 'completed' | 'cancelled'
  type: 'live' | 'online' | 'timed'
  location?: string
  images?: string[]
  category?: string
  terms_conditions?: string
  created_by: number
  lot_id?: number
  creator?: {
    id: number
    name: string
    email: string
  }
  lot?: {
    id: number
    lot_number: string
    title: string
    description: string
    estimated_low?: number
    estimated_high?: number
    images?: string[]
    artist?: string
    year_created?: number
    medium?: string
    dimensions?: string
  }
  bids_count?: number
  created_at: string
  updated_at: string
}

export interface CreateAuctionData {
  title: string
  description: string
  starting_price: number
  reserve_price?: number
  bid_increment: number
  start_time: string
  end_time: string
  type: 'live' | 'online' | 'timed'
  location?: string
  images?: string[]
  category?: string
  terms_conditions?: string
  lot_id?: number
}

export interface UpdateAuctionData extends Partial<CreateAuctionData> {
  status?: 'draft' | 'scheduled' | 'active' | 'paused' | 'completed' | 'cancelled'
}

export const auctionService = {
  async getAuctions(params?: {
    status?: string
    type?: string
    category?: string
    search?: string
    page?: number
    per_page?: number
  }): Promise<{ data: Auction[]; meta: any }> {
    const response = await api.get('/auctions', { params })
    return response.data
  },

  async getAuction(id: number): Promise<{ data: Auction }> {
    const response = await api.get(`/auctions/${id}`)
    return response.data
  },

  async createAuction(data: CreateAuctionData): Promise<{ data: Auction }> {
    const response = await api.post('/auctions', data)
    return response.data
  },

  async updateAuction(id: number, data: UpdateAuctionData): Promise<{ data: Auction }> {
    const response = await api.put(`/auctions/${id}`, data)
    return response.data
  },

  async deleteAuction(id: number): Promise<void> {
    await api.delete(`/auctions/${id}`)
  },

  async startAuction(id: number): Promise<{ data: Auction }> {
    const response = await api.post(`/auctions/${id}/start`)
    return response.data
  },

  async pauseAuction(id: number): Promise<{ data: Auction }> {
    const response = await api.post(`/auctions/${id}/pause`)
    return response.data
  },

  async completeAuction(id: number): Promise<{ data: Auction }> {
    const response = await api.post(`/auctions/${id}/complete`)
    return response.data
  }
}
