<template>
    <div class="container py-5" role="main" aria-label="Order Form Page">
        <!-- Custom Loading Overlay, made especially for OrderForm -->
        <div v-if="loading" class="loading-overlay" aria-label="Processing your order">
            <div class="loading-content text-center">
                <div class="spinner-grow text-dark mb-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <h4 class="mb-2">Processing Your Order</h4>
                <p class="text-muted">Please wait while we confirm your purchase...</p>
            </div>
        </div>

        <toast-notification
                :show="showToast"
                :message="toastMessage"
                :type="toastType"
                @close="showToast = false"
        />
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-5">
                        <h2 class="fw-light text-center mb-4">Complete Your Order</h2>
                        <form @submit.prevent="placeOrder">
                            <div class="mb-4">
                                <div class="mb-3">
                                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
                                        <label for="shippingAddress" class="form-label small text-uppercase mb-0">Shipping Address</label>
                                        <button
                                                type="button"
                                                class="btn btn-link btn-sm text-light px-2 py-1"
                                                @click="useDefaultAddress"
                                                aria-label="Use default address"
                                        >
                                            <i class="fas fa-home me-1 text-light"></i> Use My Default Address
                                        </button>
                                    </div>
                                </div>
                                <!-- v-focus to auto focus on this textbox -->
                                <textarea
                                        v-model="shippingAddress"
                                        class="form-control"
                                        id="shippingAddress"
                                        rows="4"
                                        required
                                        v-focus
                                        @input="validateAddress"
                                        :class="{ 'is-invalid': addressError }"
                                        placeholder="Enter your complete shipping address"
                                        aria-label="Shipping address input"
                                ></textarea>
                                <div v-if="addressError" class="invalid-feedback">
                                    {{ addressError }}
                                </div>
                                <small class="form-text text-muted mt-2">
                                    <i class="fas fa-info-circle me-1"></i>
                                    You can use your default address or enter a different shipping address.
                                </small>
                            </div>
                            <button
                                    type="submit"
                                    class="btn btn-dark w-100 text-uppercase py-3"
                                    :disabled="!isValidAddress"
                                    aria-label="Place order"
                            >
                                Place Order
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios'
import { mapActions } from 'vuex'
import focus from '../directives/focus'
import ToastNotification from '../components/ToastNotification.vue'

export default {
    components: {
        ToastNotification
    },
    data() {
        return {
            shippingAddress: '',
            addressError: '',
            showToast: false,
            toastMessage: '',
            toastType: 'info',
            loading: false,
            defaultAddress: null
        }
    },
    async created() {
        await this.fetchDefaultAddress()
    },
    computed: {
        isValidAddress() {
            return this.shippingAddress.trim().length >= 20 && !this.addressError
        }
    },
    directives: {
        focus
    },
    methods: {
        ...mapActions(['fetchCart']),
        showNotification(message, type = 'info') {
            this.toastMessage = message
            this.toastType = type
            this.showToast = true
        },
        validateAddress() {
            const address = this.shippingAddress.trim()

            if (!address) {
                this.addressError = 'Shipping address is required!'
            } else if (address.length < 20) {
                this.addressError = 'Please provide a more detailed address (at least 20 characters)'
            } else if (!address.includes(',')) {
                this.addressError = 'Please include street, city, and other details separated by commas.'
            } else {
                this.addressError = ''
            }
        },
        async fetchDefaultAddress() {
            try {
                const response = await axios.get('/api/profile')
                this.defaultAddress = response.data.address
            } catch (error) {
                console.error('Error fetching default address:', error)
            }
        },

        useDefaultAddress() {
            if (this.defaultAddress) {
                this.shippingAddress = this.defaultAddress
                this.validateAddress()
                this.showNotification('Default address applied', 'success')
            } else {
                this.showNotification('No default address found. Please add one in your profile.', 'warning')
            }
        },

        async placeOrder() {
            if (!this.isValidAddress) {
                this.showNotification('Please provide a valid shipping address', 'error')
                return
            }

            this.loading = true

            try {
                // Simulate processing delay (2-5 seconds)
                const delay = Math.floor(Math.random() * 3000) + 2000
                await new Promise(resolve => setTimeout(resolve, delay))

                await axios.post('/api/orders', { shipping_address: this.shippingAddress })
                this.fetchCart()
                this.showNotification('Order placed successfully! You will be redirected to the Orders page.', 'success')

                setTimeout(() => {
                    this.$router.push('/orders')
                }, 1500)
            } catch (error) {
                this.showNotification('Failed to place order. Please try again.', 'error')
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style scoped>
.card {
    background: linear-gradient(135deg, #fff 0%, #fafbfc 100%);
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
}

.form-label {
    font-size: 1rem;
    letter-spacing: 1.5px;
    margin-bottom: 0.75rem;
    color: #6c757d;
    text-transform: uppercase;
    font-weight: 600;
}

.form-control {
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 1rem;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #fff;
}

.form-control:focus {
    box-shadow: 0 0 0 0.2rem rgba(33, 37, 41, 0.1);
    border-color: #495057;
}

.form-control::placeholder {
    color: #adb5bd;
    font-style: italic;
}

textarea.form-control {
    min-height: 120px;
    line-height: 1.6;
    resize: none;
}

.btn {
    text-transform: uppercase;
    letter-spacing: 2px;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s ease;
    background: linear-gradient(135deg, #212529 0%, #495057 100%);
}

.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.95);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    backdrop-filter: blur(5px);
}

.loading-content {
    animation: fadeInUp 0.5s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.spinner-grow {
    width: 3rem;
    height: 3rem;
}

.btn-link {
    text-decoration: none;
    font-weight: 500;
    font-size: 0.9rem;
}

.btn-link:hover {
    text-decoration: underline;
}

.form-text {
    font-size: 0.8rem;
    color: #6c757d;
    line-height: 1.5;
}

.form-control.is-invalid {
    border-color: #dc3545;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 1rem top 1rem;
    background-size: 1rem 1rem;
}

.invalid-feedback {
    display: block;
    font-size: 0.8rem;
    color: #dc3545;
    margin-top: 0.5rem;
    letter-spacing: 0.3px;
}

.btn:hover:not(:disabled) {
	background: linear-gradient(135deg, #1a1e21 0%, #3d4449 100%);
	transform: translateY(-1px);
	box-shadow: 0 4px 12px rgba(33, 37, 41, 0.3);
}

.btn:disabled {
	background: linear-gradient(135deg, #dee2e6 0%, #adb5bd 100%);
	cursor: not-allowed;
	color: #6c757d;
	transform: none !important;
	box-shadow: none !important;
	opacity: 0.8;
	border: none;
}
</style>