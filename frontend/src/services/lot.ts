import api from './api'

export interface Lot {
  id: number
  lot_number: string
  title: string
  description: string
  estimated_low?: number
  estimated_high?: number
  starting_price: number
  reserve_price?: number
  current_bid?: number
  bid_increment: number
  status: 'draft' | 'active' | 'sold' | 'withdrawn' | 'passed'
  images?: string[]
  provenance?: any[]
  condition_report?: string
  dimensions?: string
  medium?: string
  year_created?: number
  artist?: string
  consignor_id: number
  consignor?: {
    id: number
    name: string
    email: string
  }
  auction?: {
    id: number
    title: string
    start_time: string
    end_time: string
    status: string
  }
  bids_count?: number
  estimated_range?: string
  created_at: string
  updated_at: string
}

export interface CreateLotData {
  lot_number: string
  title: string
  description: string
  estimated_low?: number
  estimated_high?: number
  starting_price: number
  reserve_price?: number
  bid_increment: number
  images?: string[]
  provenance?: any[]
  condition_report?: string
  dimensions?: string
  medium?: string
  year_created?: number
  artist?: string
}

export interface UpdateLotData extends Partial<CreateLotData> {
  status?: 'draft' | 'active' | 'sold' | 'withdrawn' | 'passed'
}

export const lotService = {
  async getLots(params?: {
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
  }): Promise<{ data: Lot[]; meta: any }> {
    const response = await api.get('/lots', { params })
    return response.data
  },

  async getLot(id: number): Promise<{ data: Lot }> {
    const response = await api.get(`/lots/${id}`)
    return response.data
  },

  async createLot(data: CreateLotData): Promise<{ data: Lot }> {
    const response = await api.post('/lots', data)
    return response.data
  },

  async updateLot(id: number, data: UpdateLotData): Promise<{ data: Lot }> {
    const response = await api.put(`/lots/${id}`, data)
    return response.data
  },

  async deleteLot(id: number): Promise<void> {
    await api.delete(`/lots/${id}`)
  },

  async activateLot(id: number): Promise<{ data: Lot }> {
    const response = await api.post(`/lots/${id}/activate`)
    return response.data
  },

  async markSoldLot(id: number): Promise<{ data: Lot }> {
    const response = await api.post(`/lots/${id}/mark-sold`)
    return response.data
  },

  async withdrawLot(id: number): Promise<{ data: Lot }> {
    const response = await api.post(`/lots/${id}/withdraw`)
    return response.data
  }
}
