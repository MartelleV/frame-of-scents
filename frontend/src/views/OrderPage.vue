<template>
    <div class="container py-5" role="main" aria-label="My Orders Page">
        <div class="row" aria-labelledby="orders-heading">
            <div class="col-12">
                <h1 class="display-5 mb-4" id="orders-heading">My Orders</h1>
            </div>
        </div>

        <!-- Loading Skeleton -->
        <LoadingSkeleton v-if="loading" />

        <!-- Orders List -->
        <div v-else>
            <!-- Order Sections -->
            <OrderSection
                    v-for="section in orderSections"
                    :key="section.key"
                    :orders="section.orders"
                    :title="section.title"
                    :icon-class="section.iconClass"
                    @view-details="viewOrderDetails"
                    @cancel-order="cancelOrder"
            />
        </div>

        <!-- Empty State -->
        <div v-if="!loading && orders.length === 0" class="text-center py-5" aria-label="No Orders Message">
            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
            <h3>No Orders Yet</h3>
            <p class="text-muted">Start shopping to make your first order!</p>
            <router-link to="/products" class="btn btn-dark mt-3" aria-label="Browse Products">
                Browse Products
            </router-link>
        </div>

        <!-- Toast Notification -->
        <ToastNotification
                :show="showToast"
                :message="toastMessage"
                :type="toastType"
                @close="showToast = false"
        />
    </div>
</template>

<script>
import axios from 'axios'
import ToastNotification from '../components/ToastNotification.vue'
import OrderSection from '../components/OrderSection.vue'
import LoadingSkeleton from '../components/LoadingSkeleton.vue'

export default {
    name: 'OrderPage',
    components: {
        ToastNotification,
        OrderSection,
        LoadingSkeleton
    },
    data() {
        return {
            orders: [],
            loading: true,
            showToast: false,
            toastMessage: '',
            toastType: 'info'
        }
    },
    computed: {
        pendingOrders() {
            return this.orders.filter(order => order.status === 'pending')
        },
        cancelledOrders() {
            return this.orders.filter(order => order.status === 'cancelled')
        },
        shippedOrders() {
            return this.orders.filter(order => order.status === 'shipped')
        },
        shippingOrders() {
            return this.orders.filter(order => order.status === 'shipping')
        },
        orderSections() {
            return [
                {
                    key: 'pending',
                    orders: this.pendingOrders,
                    title: 'Pending Orders',
                    iconClass: 'fas fa-clock text-warning'
                },
                {
                    key: 'shipping',
                    orders: this.shippingOrders,
                    title: 'Shipping Orders',
                    iconClass: 'fas fa-box text-info'
                },
                {
                    key: 'cancelled',
                    orders: this.cancelledOrders,
                    title: 'Cancelled Orders',
                    iconClass: 'fas fa-times-circle text-danger'
                },
                {
                    key: 'shipped',
                    orders: this.shippedOrders,
                    title: 'Shipped Orders',
                    iconClass: 'fas fa-check-circle text-success'
                }
            ]
        }
    },
    async created() {
        await this.fetchOrders()
    },
    methods: {
        showNotification(message, type = 'info') {
            this.toastMessage = message
            this.toastType = type
            this.showToast = true
        },
        async fetchOrders() {
            try {
                const response = await axios.get('/api/orders')
                this.orders = response.data
                this.loading = false
            } catch (error) {
                this.showNotification('Error loading orders', 'error')
            }
        },
        viewOrderDetails(orderId) {
            this.$router.push(`/orders/${orderId}`)
        },
        async cancelOrder(orderId) {
            try {
                await axios.post(`/api/orders/${orderId}/cancel`)
                await this.fetchOrders()
                this.showNotification('Order cancelled successfully')
            } catch (error) {
                this.showNotification('Error cancelling order', 'error')
            }
        }
    }
}
</script>