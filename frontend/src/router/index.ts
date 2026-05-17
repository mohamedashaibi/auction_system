import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: () => import('../views/HomeView.vue'),
      meta: { requiresAuth: false }
    },
    {
      path: '/login',
      name: 'login',
      component: () => import('../views/auth/LoginView.vue'),
      meta: { requiresAuth: false, guestOnly: true }
    },
    {
      path: '/register',
      name: 'register',
      component: () => import('../views/auth/RegisterView.vue'),
      meta: { requiresAuth: false, guestOnly: true }
    },
    {
      path: '/dashboard',
      name: 'dashboard',
      component: () => import('../views/DashboardView.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/auctions',
      name: 'auctions',
      component: () => import('../views/auctions/AuctionsView.vue'),
      meta: { requiresAuth: false }
    },
    {
      path: '/auctions/:id',
      name: 'auction-detail',
      component: () => import('../views/auctions/AuctionDetailView.vue'),
      meta: { requiresAuth: false }
    },
    {
      path: '/auctions/create',
      name: 'auction-create',
      component: () => import('../views/auctions/AuctionCreateView.vue'),
      meta: { requiresAuth: true, roles: ['admin', 'auctioneer'] }
    },
    {
      path: '/auctions/:id/edit',
      name: 'auction-edit',
      component: () => import('../views/auctions/AuctionEditView.vue'),
      meta: { requiresAuth: true, roles: ['admin', 'auctioneer'] }
    },
    {
      path: '/lots',
      name: 'lots',
      component: () => import('../views/lots/LotsView.vue'),
      meta: { requiresAuth: false }
    },
    {
      path: '/lots/:id',
      name: 'lot-detail',
      component: () => import('../views/lots/LotDetailView.vue'),
      meta: { requiresAuth: false }
    },
    {
      path: '/lots/create',
      name: 'lot-create',
      component: () => import('../views/lots/LotCreateView.vue'),
      meta: { requiresAuth: true, roles: ['admin', 'auctioneer', 'consignor'] }
    },
    {
      path: '/lots/:id/edit',
      name: 'lot-edit',
      component: () => import('../views/lots/LotEditView.vue'),
      meta: { requiresAuth: true, roles: ['admin', 'auctioneer', 'consignor'] }
    },
    {
      path: '/bids',
      name: 'bids',
      component: () => import('../views/bids/BidsView.vue'),
      meta: { requiresAuth: true, roles: ['bidder', 'admin', 'auctioneer'] }
    },
    {
      path: '/my-bids',
      name: 'my-bids',
      component: () => import('../views/bids/MyBidsView.vue'),
      meta: { requiresAuth: true, roles: ['bidder', 'admin', 'auctioneer'] }
    },
    {
      path: '/payments',
      name: 'payments',
      component: () => import('../views/payments/PaymentsView.vue'),
      meta: { requiresAuth: true, roles: ['bidder', 'admin', 'auctioneer'] }
    },
    {
      path: '/my-payments',
      name: 'my-payments',
      component: () => import('../views/payments/MyPaymentsView.vue'),
      meta: { requiresAuth: true, roles: ['bidder', 'admin', 'auctioneer'] }
    },
    {
      path: '/categories',
      name: 'categories',
      component: () => import('../views/categories/CategoriesView.vue'),
      meta: { requiresAuth: false }
    },
    {
      path: '/admin',
      name: 'admin',
      component: () => import('../views/admin/AdminView.vue'),
      meta: { requiresAuth: true, roles: ['admin'] }
    },
    {
      path: '/management',
      name: 'management',
      component: () => import('../views/ManagementDashboard.vue'),
      meta: { requiresAuth: true, roles: ['admin', 'registration_manager', 'auction_manager', 'financial_manager'] }
    },
    {
      path: '/management/registration',
      name: 'management-registration',
      component: () => import('../views/management/RegistrationDashboard.vue'),
      meta: { requiresAuth: true, roles: ['admin', 'registration_manager', 'registration_staff'] }
    },
    {
      path: '/management/auction',
      name: 'management-auction',
      component: () => import('../views/management/AuctionDashboard.vue'),
      meta: { requiresAuth: true, roles: ['admin', 'auction_manager', 'auctioneer'] }
    },
    {
      path: '/management/financial',
      name: 'management-financial',
      component: () => import('../views/management/FinancialDashboard.vue'),
      meta: { requiresAuth: true, roles: ['admin', 'financial_manager', 'financial_staff'] }
    },
    {
      path: '/profile',
      name: 'profile',
      component: () => import('../views/ProfileView.vue'),
      meta: { requiresAuth: true }
    }
  ],
})

// Navigation guards
router.beforeEach(async (to, from, next) => {
  const authStore = useAuthStore()
  
  // Initialize auth if not already done
  if (!authStore.isAuthenticated && localStorage.getItem('auth_token')) {
    authStore.initializeAuth()
  }

  // Check if route requires authentication
  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next('/login')
    return
  }

  // Check if route is guest only (login/register)
  if (to.meta.guestOnly && authStore.isAuthenticated) {
    next('/dashboard')
    return
  }

  // Check role-based access
  if (to.meta.roles && authStore.isAuthenticated) {
    const userRoles = authStore.user?.roles || []
    const hasRequiredRole = to.meta.roles.some((role: string) => userRoles.includes(role))
    
    if (!hasRequiredRole) {
      next('/dashboard')
      return
    }
  }

  next()
})

export default router
