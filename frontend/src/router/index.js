// Vue Router configuration file
import { createRouter, createWebHistory } from 'vue-router'
import store from '../store'

// 1. Define the list of routes in the application
const routes = [
    // Home page
    { path: '/', component: () => import('../views/HomeView.vue') },

    // Auth routes
    { path: '/login', component: () => import('../views/LoginView.vue') },
    { path: '/register', component: () => import('../views/RegisterView.vue') },

    // Product listing and detail pages
    { path: '/products', component: () => import('../views/ProductList.vue') },
    {
        path: '/products/:id',
        component: () => import('../views/ProductDetail.vue'),
        meta: { requiresAuth: false } // Does not require login to view a product
    },

    // Shopping cart — requires user to be logged in
    {
        path: '/cart',
        component: () => import('../views/CartView.vue'),
        meta: { requiresAuth: true }
    },

    // Order form — only accessible from the cart page
    {
        path: '/order',
        component: () => import('../views/OrderForm.vue'),
        meta: { requiresAuth: true },
        beforeEnter: (to, from, next) => {
            // Guard: only allow access if user comes directly from the cart
            if (from.path === '/cart') {
                next()
            } else {
                next('/cart')
            }
        }
    },

    // User's orders overview — requires login
    {
        path: '/orders',
        component: () => import('../views/OrderPage.vue'),
        meta: { requiresAuth: true }
    },

    // Detail view of a specific order
    {
        path: '/orders/:id',
        component: () => import('../views/OrderDetail.vue'),
        meta: { requiresAuth: true }
    },

    // User profile page — requires login
    {
        path: '/profile',
        component: () => import('../views/ProfileView.vue'),
        meta: { requiresAuth: true }
    }
]

// Initialize Vue Router with history mode and defined routes
const router = createRouter({
    history: createWebHistory(),
    routes
})

// Global navigation guard for authentication
router.beforeEach((to, from, next) => {
    const user = store.state.user
    // If route requires authentication and user is not logged in, redirect to login
    if (to.meta.requiresAuth && !user) {
        next('/login')
    }
    else {
        next()
    }
})

export default router