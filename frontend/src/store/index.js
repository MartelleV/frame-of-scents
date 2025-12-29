// Vuex store for global state management
import { createStore } from "vuex";
import axios from "axios";

export default createStore({
  state: {
    // Persisted user object from localStorage (null if not logged in)
    user: JSON.parse(localStorage.getItem("user")) || null,
    // Shopping cart items (fetched after login)
    cart: [],
  },
  mutations: {
    // Set the current user and persist to localStorage
    setUser(state, user) {
      state.user = user;
      if (user) {
        localStorage.setItem("user", JSON.stringify(user));
      } else {
        localStorage.removeItem("user");
      }
    },

    // Replace current cart with new data
    setCart(state, cart) {
      state.cart = cart;
    },

    // Clear the cart
    clearCart(state) {
      state.cart = [];
    },
  },
  actions: {
    // Handle login flow: post credentials, set user state
    async login({ commit }, credentials) {
      const response = await axios.post("/api/login", credentials);
      commit("setUser", response.data.user);
      return response.data;
    },

    // Handle logout: notify backend, clear user and cart from state
    async logout({ commit }) {
      await axios.post("/api/logout");
      commit("setUser", null);
      commit("clearCart");
    },

    // Fetch latest cart items from the backend DB via API and update state
    async fetchCart({ commit }) {
      const response = await axios.get("/api/cart");
      commit("setCart", response.data.items);
    },
  },
});
