import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { paymentService, type Payment, type CreatePaymentData, type UpdatePaymentData } from '@/services/payment'

export const usePaymentStore = defineStore('payment', () => {
  const payments = ref<Payment[]>([])
  const currentPayment = ref<Payment | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)
  const pagination = ref({
    current_page: 1,
    last_page: 1,
    per_page: 15,
    total: 0
  })

  const pendingPayments = computed(() => 
    payments.value.filter(payment => payment.status === 'pending')
  )

  const completedPayments = computed(() => 
    payments.value.filter(payment => payment.status === 'completed')
  )

  const failedPayments = computed(() => 
    payments.value.filter(payment => payment.status === 'failed')
  )

  const getPayments = async (params?: {
    lot_id?: number
    auction_id?: number
    payer_id?: number
    status?: string
    payment_method?: string
    page?: number
    per_page?: number
  }) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await paymentService.getPayments(params)
      payments.value = response.data
      if (response.meta) {
        pagination.value = response.meta
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch payments'
      throw err
    } finally {
      loading.value = false
    }
  }

  const getPayment = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await paymentService.getPayment(id)
      currentPayment.value = response.data
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch payment'
      throw err
    } finally {
      loading.value = false
    }
  }

  const createPayment = async (data: CreatePaymentData) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await paymentService.createPayment(data)
      payments.value.unshift(response.data)
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to create payment'
      throw err
    } finally {
      loading.value = false
    }
  }

  const updatePayment = async (id: number, data: UpdatePaymentData) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await paymentService.updatePayment(id, data)
      const index = payments.value.findIndex(payment => payment.id === id)
      if (index !== -1) {
        payments.value[index] = response.data
      }
      if (currentPayment.value?.id === id) {
        currentPayment.value = response.data
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to update payment'
      throw err
    } finally {
      loading.value = false
    }
  }

  const deletePayment = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      await paymentService.deletePayment(id)
      payments.value = payments.value.filter(payment => payment.id !== id)
      if (currentPayment.value?.id === id) {
        currentPayment.value = null
      }
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to delete payment'
      throw err
    } finally {
      loading.value = false
    }
  }

  const processPayment = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await paymentService.processPayment(id)
      const index = payments.value.findIndex(payment => payment.id === id)
      if (index !== -1) {
        payments.value[index] = response.data
      }
      if (currentPayment.value?.id === id) {
        currentPayment.value = response.data
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to process payment'
      throw err
    } finally {
      loading.value = false
    }
  }

  const completePayment = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await paymentService.completePayment(id)
      const index = payments.value.findIndex(payment => payment.id === id)
      if (index !== -1) {
        payments.value[index] = response.data
      }
      if (currentPayment.value?.id === id) {
        currentPayment.value = response.data
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to complete payment'
      throw err
    } finally {
      loading.value = false
    }
  }

  const failPayment = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await paymentService.failPayment(id)
      const index = payments.value.findIndex(payment => payment.id === id)
      if (index !== -1) {
        payments.value[index] = response.data
      }
      if (currentPayment.value?.id === id) {
        currentPayment.value = response.data
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to mark payment as failed'
      throw err
    } finally {
      loading.value = false
    }
  }

  const refundPayment = async (id: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await paymentService.refundPayment(id)
      const index = payments.value.findIndex(payment => payment.id === id)
      if (index !== -1) {
        payments.value[index] = response.data
      }
      if (currentPayment.value?.id === id) {
        currentPayment.value = response.data
      }
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to refund payment'
      throw err
    } finally {
      loading.value = false
    }
  }

  const getLotPayments = async (lotId: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await paymentService.getLotPayments(lotId)
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch lot payments'
      throw err
    } finally {
      loading.value = false
    }
  }

  const getAuctionPayments = async (auctionId: number) => {
    loading.value = true
    error.value = null
    
    try {
      const response = await paymentService.getAuctionPayments(auctionId)
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch auction payments'
      throw err
    } finally {
      loading.value = false
    }
  }

  const getUserPayments = async () => {
    loading.value = true
    error.value = null
    
    try {
      const response = await paymentService.getUserPayments()
      payments.value = response.data
      return response
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Failed to fetch user payments'
      throw err
    } finally {
      loading.value = false
    }
  }

  const clearError = () => {
    error.value = null
  }

  const setCurrentPayment = (payment: Payment | null) => {
    currentPayment.value = payment
  }

  return {
    payments,
    currentPayment,
    loading,
    error,
    pagination,
    pendingPayments,
    completedPayments,
    failedPayments,
    getPayments,
    getPayment,
    createPayment,
    updatePayment,
    deletePayment,
    processPayment,
    completePayment,
    failPayment,
    refundPayment,
    getLotPayments,
    getAuctionPayments,
    getUserPayments,
    clearError,
    setCurrentPayment
  }
})
