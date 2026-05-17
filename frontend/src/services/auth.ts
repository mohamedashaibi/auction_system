import api from './api'

export interface User {
  id: number
  name: string
  email: string
  phone?: string
  address?: string
  city?: string
  state?: string
  country?: string
  postal_code?: string
  date_of_birth?: string
  status: string
  roles: string[]
}

export interface LoginCredentials {
  email: string
  password: string
}

export interface RegisterData {
  name: string
  email: string
  password: string
  password_confirmation: string
  phone?: string
  address?: string
  city?: string
  state?: string
  country?: string
  postal_code?: string
  date_of_birth?: string
}

export interface AuthResponse {
  success: boolean
  message: string
  data: {
    user: User
    token: string
  }
}

export const authService = {
  async login(credentials: LoginCredentials): Promise<AuthResponse> {
    const response = await api.post('/auth/login', credentials)
    return response.data
  },

  async register(data: RegisterData): Promise<AuthResponse> {
    const response = await api.post('/auth/register', data)
    return response.data
  },

  async logout(): Promise<void> {
    await api.post('/auth/logout')
    localStorage.removeItem('auth_token')
    localStorage.removeItem('user')
  },

  async getMe(): Promise<{ success: boolean; data: User }> {
    const response = await api.get('/auth/me')
    return response.data
  },

  async refresh(): Promise<AuthResponse> {
    const response = await api.post('/auth/refresh')
    return response.data
  },

  isAuthenticated(): boolean {
    return !!localStorage.getItem('auth_token')
  },

  getCurrentUser(): User | null {
    const userStr = localStorage.getItem('user')
    return userStr ? JSON.parse(userStr) : null
  },

  setAuthData(user: User, token: string): void {
    localStorage.setItem('auth_token', token)
    localStorage.setItem('user', JSON.stringify(user))
  }
}
