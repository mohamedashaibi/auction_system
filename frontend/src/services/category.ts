import api from './api'

export interface Category {
  id: number
  name: string
  description?: string
  parent_id?: number
  is_active: boolean
  sort_order?: number
  parent?: Category
  children?: Category[]
  created_at: string
  updated_at: string
}

export interface CreateCategoryData {
  name: string
  description?: string
  parent_id?: number
  is_active?: boolean
  sort_order?: number
}

export interface UpdateCategoryData extends Partial<CreateCategoryData> {}

export const categoryService = {
  async getCategories(params?: {
    parent_id?: number
    is_active?: boolean
    search?: string
    page?: number
    per_page?: number
  }): Promise<{ data: Category[]; meta: any }> {
    const response = await api.get('/categories', { params })
    return response.data
  },

  async getCategory(id: number): Promise<{ data: Category }> {
    const response = await api.get(`/categories/${id}`)
    return response.data
  },

  async getParentCategories(): Promise<{ data: Category[] }> {
    const response = await api.get('/categories/parents')
    return response.data
  },

  async getCategoryTree(): Promise<{ data: Category[] }> {
    const response = await api.get('/categories/tree')
    return response.data
  },

  async getCategoryChildren(id: number): Promise<{ data: Category[] }> {
    const response = await api.get(`/categories/${id}/children`)
    return response.data
  },

  async createCategory(data: CreateCategoryData): Promise<{ data: Category }> {
    const response = await api.post('/categories', data)
    return response.data
  },

  async updateCategory(id: number, data: UpdateCategoryData): Promise<{ data: Category }> {
    const response = await api.put(`/categories/${id}`, data)
    return response.data
  },

  async deleteCategory(id: number): Promise<void> {
    await api.delete(`/categories/${id}`)
  },

  async toggleCategoryActive(id: number): Promise<{ data: Category }> {
    const response = await api.post(`/categories/${id}/toggle-active`)
    return response.data
  }
}
