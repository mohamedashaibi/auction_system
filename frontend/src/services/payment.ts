import api from './api'

export interface Payment {
  id: number
  amount: number
  currency: string
  status: 'pending' | 'processing' | 'completed' | 'failed' | 'refunded'
  payment_method: 'credit_card' | 'bank_transfer' | 'check' | 'cash' | 'crypto'
  transaction_id?: string
  payment_reference?: string
  notes?: string
  payer_id: number
  lot_id: number
  payer?: {
    id: number
    name: string
    email: string
  }
  lot?: {
    id: number
    lot_number: string
    title: string
    current_bid: number
  }
  created_at: string
  updated_at: string
}

export interface CreatePaymentData {
  amount: number
  currency: string
  payment_method: 'credit_card' | 'bank_transfer' | 'check' | 'cash' | 'crypto'
  payment_reference?: string
  notes?: string
  lot_id: number
}

export interface UpdatePaymentData {
  amount?: number
  currency?: string
  payment_method?: 'credit_card' | 'bank_transfer' | 'check' | 'cash' | 'crypto'
  payment_reference?: string
  notes?: string
}

export const paymentService = {
  async getPayments(params?: {
    lot_id?: number
    auction_id?: number
    payer_id?: number
    status?: string
    payment_method?: string
    page?: number
    per_page?: number
  }): Promise<{ data: Payment[]; meta: any }> {
    const response = await api.get('/payments', { params })
    return response.data
  },

  async getPayment(id: number): Promise<{ data: Payment }> {
    const response = await api.get(`/payments/${id}`)
    return response.data
  },

  async createPayment(data: CreatePaymentData): Promise<{ data: Payment }> {
    const response = await api.post('/payments', data)
    return response.data
  },

  async updatePayment(id: number, data: UpdatePaymentData): Promise<{ data: Payment }> {
    const response = await api.put(`/payments/${id}`, data)
    return response.data
  },

  async deletePayment(id: number): Promise<void> {
    await api.delete(`/payments/${id}`)
  },

  async processPayment(id: number): Promise<{ data: Payment }> {
    const response = await api.post(`/payments/${id}/process`)
    return response.data
  },

  async completePayment(id: number): Promise<{ data: Payment }> {
    const response = await api.post(`/payments/${id}/complete`)
    return response.data
  },

  async failPayment(id: number): Promise<{ data: Payment }> {
    const response = await api.post(`/payments/${id}/fail`)
    return response.data
  },

  async refundPayment(id: number): Promise<{ data: Payment }> {
    const response = await api.post(`/payments/${id}/refund`)
    return response.data
  },

  async getLotPayments(lotId: number): Promise<{ data: Payment[] }> {
    const response = await api.get(`/payments/lot/${lotId}`)
    return response.data
  },

  async getAuctionPayments(auctionId: number): Promise<{ data: Payment[] }> {
    const response = await api.get(`/payments/auction/${auctionId}`)
    return response.data
  },

  async getUserPayments(): Promise<{ data: Payment[] }> {
    const response = await api.get('/my-payments')
    return response.data
  }
}
