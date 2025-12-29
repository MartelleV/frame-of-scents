<template>
    <div class="container py-5" aria-label="Shopping Cart">
        <toast-notification
                :show="showToast"
                :message="toastMessage"
                :type="toastType"
                @close="showToast = false"
        />

        <confirm-dialog
                :show="showRemoveDialog"
                title="Remove Item"
                confirmText="Remove"
                @close="showRemoveDialog = false"
                @confirm="removeConfirmed"
        >
            <p>Are you sure you want to remove <strong>{{ itemToRemove?.name }}</strong> from your cart?</p>
        </confirm-dialog>

        <confirm-dialog
                :show="showCheckoutDialog"
                title="Confirm Checkout"
                confirmText="Proceed to Checkout"
                @close="showCheckoutDialog = false"
                @confirm="proceedToCheckout"
        >
            <div class="checkout-summary">
                <h6 class="mb-3">Order Summary</h6>
                <div class="checkout-items">
                    <div v-for="item in cart" :key="item.product_id" class="checkout-item">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>{{ item.name }}</span>
                            <span class="text-muted">x{{ item.quantity }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center text-muted small mb-2">
                            <span>${{ item.price }} each</span>
                            <span>${{ (item.price * item.quantity).toFixed(2) }}</span>
                        </div>
                    </div>
                </div>
                <div class="checkout-total mt-3 pt-3 border-top">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Total</span>
                        <span class="fw-bold">${{ total }}</span>
                    </div>
                </div>
            </div>
        </confirm-dialog>

        <div class="card border-0 shadow-sm" aria-labelledby="cart-heading" role="region">
            <h1 class="display-4 fw-light text-center mb-5" id="cart-heading">Shopping Cart</h1>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-borderless align-middle">
                        <thead>
                        <tr class="text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="item in cart" :key="item.product_id">
                            <td class="fw-medium">{{ item.name }}</td>
                            <td>${{ item.price }}</td>
                            <td>
                                <div class="quantity-control">
                                    <button
                                            class="quantity-btn"
                                            @click="decrementQuantity(item)"
                                            :disabled="item.quantity <= 1"
                                            aria-label="Decrease quantity"
                                    >
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input
                                            v-model.number="item.quantity"
                                            type="number"
                                            min="1"
                                            max="99"
                                            class="form-control form-control-sm quantity-input"
                                            @input="validateQuantity(item)"
                                            @change="updateQuantity(item)"
                                            @keypress="validateNumberInput"
                                            aria-label="Quantity input"
                                    >
                                    <button
                                            class="quantity-btn"
                                            @click="incrementQuantity(item)"
                                            :disabled="item.quantity >= 99"
                                            aria-label="Increase quantity"
                                    >
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <small v-if="item.error" class="text-danger d-block mt-1">
                                    {{ item.error }}
                                </small>
                            </td>
                            <td class="fw-bold">${{ (item.price * item.quantity).toFixed(2) }}</td>
                            <td>
                                <button
                                        @click="confirmRemove(item)"
                                        class="btn btn-outline-danger btn-sm"
                                        aria-label="Remove item from cart"
                                >
                                    Remove
                                </button>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row justify-content-end mt-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">Total</span>
                            <span class="h4 mb-0">${{ total }}</span>
                        </div>
                        <button
                                @click="confirmCheckout"
                                class="btn btn-dark w-100 text-uppercase"
                                style="letter-spacing: 1px;"
                                :disabled="!cart.length"
                                :title="!cart.length ? 'Your cart is empty' : ''"
                                aria-label="Proceed to Checkout"
                        >
                            {{ cart.length ? 'Proceed to Checkout' : 'Cart is Empty' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios'
import { mapState, mapActions } from 'vuex'
import ToastNotification from '../components/ToastNotification.vue'
import ConfirmDialog from '../components/ConfirmDialog.vue'

export default {
    components: {
        ToastNotification,
        ConfirmDialog
    },
    data() {
        return {
            showToast: false,
            toastMessage: '',
            toastType: 'info',
            showRemoveDialog: false,
            showCheckoutDialog: false,
            itemToRemove: null
        }
    },
    computed: {
        ...mapState(['cart']),
        total() {
            return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0).toFixed(2)
        }
    },
    methods: {
        ...mapActions(['fetchCart']),
        showNotification(message, type = 'info') {
            this.toastMessage = message
            this.toastType = type
            this.showToast = true
        },
        validateNumberInput(event) {
            const keyCode = event.keyCode
            if (keyCode < 48 || keyCode > 57) {
                event.preventDefault()
            }
        },
        validateQuantity(item) {
            if (!item.quantity || item.quantity < 1) {
                item.quantity = 1
                item.error = 'Minimum quantity is 1'
            } else if (item.quantity > 99) {
                item.quantity = 99
                item.error = 'Maximum quantity is 99'
            } else {
                item.error = null
            }
        },
        incrementQuantity(item) {
            if (item.quantity < 99) {
                item.quantity++
                this.updateQuantity(item)
            }
        },
        decrementQuantity(item) {
            if (item.quantity > 1) {
                item.quantity--
                this.updateQuantity(item)
            }
        },
        async updateQuantity(item) {
            try {
                await axios.put('/api/cart', { product_id: item.product_id, quantity: item.quantity })
                this.fetchCart()
                this.showNotification('Cart updated successfully', 'success')
            } catch (error) {
                this.showNotification('Failed to update cart', 'error')
            }
        },
        confirmRemove(item) {
            this.itemToRemove = item
            this.showRemoveDialog = true
        },
        async removeConfirmed() {
            try {
                await axios.delete('/api/cart', { data: { product_id: this.itemToRemove.product_id } })
                this.showRemoveDialog = false
                this.fetchCart()
                this.showNotification('Item removed from cart', 'success')
            } catch (error) {
                this.showNotification('Failed to remove item from cart', 'error')
            }
            this.itemToRemove = null
        },
        confirmCheckout() {
            this.showCheckoutDialog = true
        },
        proceedToCheckout() {
            this.showCheckoutDialog = false
            this.$router.push('/order')
        }
    },
    mounted() {
        this.fetchCart()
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

.form-control {
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 0.75rem;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    background: #fff;
}

.form-control:focus {
    box-shadow: 0 0 0 0.2rem rgba(33, 37, 41, 0.1);
    border-color: #495057;
}

.btn {
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.85rem;
    font-weight: 500;
    padding: 0.75rem 1.25rem;
    transition: all 0.3s ease;
    border-radius: 6px;
}

.btn-outline-danger {
    border-width: 2px;
}

.btn-outline-danger:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(220, 53, 69, 0.2);
}

.btn-dark {
    background: linear-gradient(135deg, #212529 0%, #495057 100%);
}

.btn-dark:hover {
    background: linear-gradient(135deg, #1a1e21 0%, #3d4449 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.btn-dark:disabled {
    background: linear-gradient(135deg, #dee2e6 0%, #adb5bd 100%);
    cursor: not-allowed;
    color: black;
    transform: none !important;
    box-shadow: none !important;
    opacity: 0.8;
    border: none;
}

.table {
    margin-bottom: 0;
}

.table th {
    border-top: none;
    border-bottom: 2px solid #dee2e6;
    padding: 1.5rem 1rem;
    font-weight: 500;
    color: #495057;
}

.table td {
    padding: 1.5rem 1rem;
    border-bottom: 1px solid #f1f3f4;
    vertical-align: middle;
    transition: background-color 0.3s ease;
}

.table tr:hover td {
    background-color: rgba(0,0,0,0.01);
}

/* Checkout Dialog Styles */
.checkout-summary {
    max-height: 60vh;
    overflow-y: auto;
}

.checkout-items {
    margin: 1rem 0;
}

.checkout-item {
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 8px;
    margin-bottom: 1rem;
}

.checkout-item:last-child {
    margin-bottom: 0;
}

.checkout-total {
    font-size: 1.1rem;
}

/* Quantity Controls */
.quantity-control {
    display: flex;
    align-items: center;
    max-width: 150px;
}

.quantity-input {
    text-align: center;
    margin: 0 0.5rem;
    padding: 0.5rem;
    width: 60px;
    border-radius: 6px;
}

.quantity-input::-webkit-inner-spin-button,
.quantity-input::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.quantity-input[type=number] {
    appearance: textfield;
}

.quantity-btn {
    background: none;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #495057;
    transition: all 0.3s ease;
    padding: 0;
}

.quantity-btn:hover:not(:disabled) {
    background-color: #f8f9fa;
    border-color: #adb5bd;
    color: #212529;
}

.quantity-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.text-danger {
    font-size: 0.75rem;
    letter-spacing: 0.5px;
}
</style>