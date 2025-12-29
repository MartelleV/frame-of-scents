// Pinia store for global state management
import { defineStore } from 'pinia'
import axios from 'axios'

export const useMainStore = defineStore('main', {
    state: () => ({
        // Persisted user object from localStorage (null if not logged in)
        user: JSON.parse(localStorage.getItem('user')) || null,
        // Shopping cart items (fetched after login)
        cart: []
    }),

    actions: {
        // Set the current user and persist to localStorage
        setUser(user) {
            this.user = user
            if (user) {
                localStorage.setItem('user', JSON.stringify(user))
            } else {
                localStorage.removeItem('user')
            }
        },

        // Replace current cart with new data
        setCart(cart) {
            this.cart = cart
        },

        // Clear the cart
        clearCart() {
            this.cart = []
        },

        // Handle login flow: post credentials, set user state
        async login(credentials) {
            const response = await axios.post('/api/login', credentials)
            this.setUser(response.data.user)
            return response.data
        },

        // Handle logout: notify backend, clear user and cart from state
        async logout() {
            await axios.post('/api/logout')
            this.setUser(null)
            this.clearCart()
        },

        // Fetch latest cart items from the backend DB via API and update state
        async fetchCart() {
            const response = await axios.get('/api/cart')
            this.setCart(response.data.items)
        }
    }
})