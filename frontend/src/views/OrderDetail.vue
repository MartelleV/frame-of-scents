<template>
	<div class="container py-5" role="main" aria-label="Order Detail Page">
        <!-- Loading Skeleton -->
        <LoadingSkeleton v-if="loading" />

		<!-- Order Details -->
		<div v-else class="row" aria-labelledby="order-heading">
			<div class="col-12 mb-4">
				<div class="d-flex justify-content-between align-items-center">
					<h1 class="display-5" id="order-heading">Order #{{ order.id }}</h1>
					<span :class="getStatusBadgeClass(order.status)" class="status-badge">
                        {{ order.status }}
                    </span>
				</div>
				<p class="text-muted mb-4">
					Ordered on {{ new Date(order.created_at).toLocaleDateString() }}
				</p>
			</div>

			<!-- Shipping Info -->
			<div class="col-md-4 mb-4">
				<div class="card h-100" aria-label="Shipping Information">
					<div class="card-body">
						<h5 class="card-title mb-4">Shipping Information</h5>
						<p class="mb-1"><strong>Full Name:</strong> {{ order.user.name }}</p>
						<p class="mb-1"><strong>Email:</strong> {{ order.user.email }}</p>
						<p class="mb-1"><strong>Address:</strong></p>
						<p class="text-muted">{{ order.shipping_address }}</p>
					</div>
				</div>
			</div>

			<!-- Order Summary -->
			<div class="col-md-8 mb-4">
				<div class="card h-100" aria-label="Order Summary">
					<div class="card-body">
						<h5 class="card-title mb-4">Order Summary</h5>
						<div class="table-responsive">
							<table class="table table-borderless">
								<thead>
								<tr>
									<th>Product</th>
									<th>Quantity</th>
									<th class="text-end">Price</th>
									<th class="text-end">Total</th>
								</tr>
								</thead>
								<tbody>
								<tr v-for="item in order.items" :key="item.id">
									<td>
										<div class="d-flex align-items-center">
											<img :src="item.img_src" :alt="item.name" class="product-thumbnail me-3">
											<div>
												<h6 class="mb-0">{{ item.name }}</h6>
												<small class="text-muted">{{ item.brand }}</small>
											</div>
										</div>
									</td>
									<td>{{ item.quantity }}</td>
									<td class="text-end">${{ Number(item.price).toFixed(2) }}</td>
									<td class="text-end">${{ (Number(item.price) * item.quantity).toFixed(2) }}</td>
								</tr>
								</tbody>
								<tfoot>
								<tr>
									<td colspan="3" class="text-end"><strong>Total:</strong></td>
									<td class="text-end"><strong>${{ Number(order.total_amount).toFixed(2) }}</strong></td>
								</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
			</div>

			<!-- Status Timeline -->
			<div class="col-12">
				<div class="card" aria-label="Order Timeline">
					<div class="card-body">
						<h5 class="card-title mb-4">Order Timeline</h5>
						<div class="timeline">
							<div class="timeline-item" :class="{ active: isStatusReached('pending') }">
								<div class="timeline-badge">
									<i class="fas fa-clock"></i>
								</div>
								<div class="timeline-content">
									<h6>Order Placed</h6>
									<p class="text-muted mb-0">Your order has been confirmed</p>
								</div>
							</div>
							<div class="timeline-item" :class="{ active: isStatusReached('shipping') }">
								<div class="timeline-badge">
									<i class="fas fa-box"></i>
								</div>
								<div class="timeline-content">
									<h6>Processing</h6>
									<p class="text-muted mb-0">Your order is being prepared</p>
								</div>
							</div>
							<div class="timeline-item" :class="{ active: isStatusReached('shipped') }">
								<div class="timeline-badge">
									<i class="fas fa-shipping-fast"></i>
								</div>
								<div class="timeline-content">
									<h6>Shipped</h6>
									<p class="text-muted mb-0">Your order is on its way!</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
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
import LoadingSkeleton from "@/components/LoadingSkeleton.vue";

export default {
	name: 'OrderDetail',
	components: {
        LoadingSkeleton,
		ToastNotification
	},
	data() {
		return {
			order: null,
			loading: true,
			showToast: false,
			toastMessage: '',
			toastType: 'info'
		}
	},
	async created() {
		await this.fetchOrderDetails()
		this.startStatusSimulation()
	},
	methods: {
		showNotification(message, type = 'info') {
			this.toastMessage = message
			this.toastType = type
			this.showToast = true
		},
		async fetchOrderDetails() {
			try {
				const response = await axios.get(`/api/orders/${this.$route.params.id}`)
				this.order = response.data
				this.loading = false
			} catch (error) {
				this.showNotification('Error loading order details', 'error')
				this.$router.push('/orders')
			}
		},
		getStatusBadgeClass(status) {
			const classes = {
				pending: 'status-pending',
				shipping: 'status-shipping',
				shipped: 'status-shipped'
			}
			return `badge ${classes[status] || 'bg-secondary'}`
		},
		isStatusReached(status) {
			const statusOrder = ['pending', 'shipping', 'shipped']
			const currentIndex = statusOrder.indexOf(this.order?.status)
			const targetIndex = statusOrder.indexOf(status)
			return currentIndex >= targetIndex
		},
		startStatusSimulation() {
			if (this.order?.status === 'pending') {
				const shippingDelay = Math.floor(Math.random() * 5000) + 5000 // 5-10 seconds
				setTimeout(async () => {
					try {
						await axios.post(`/api/orders/${this.order.id}/status`, { status: 'shipping' })
						this.order.status = 'shipping'

						// Schedule shipped status
						const deliveryDelay = Math.floor(Math.random() * 5000) + 5000 // 5-10 seconds
						setTimeout(async () => {
							try {
								await axios.post(`/api/orders/${this.order.id}/status`, { status: 'shipped' })
								this.order.status = 'shipped'
								this.showNotification('Your order has been shipped!', 'success')
							} catch (error) {
								this.showNotification('Error updating order status', 'error')
							}
						}, deliveryDelay)
					} catch (error) {
						this.showNotification('Error updating order status', 'error')
					}
				}, shippingDelay)
			}
		}
	}
}
</script>

<style scoped>
.card {
	background: rgba(255, 255, 255, 0.95);
	border: none;
	border-radius: 12px;
	box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
	backdrop-filter: blur(10px);
	transition: all 0.3s ease;
}

.card:hover {
	transform: translateY(-2px);
	box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
}

.card-body {
	padding: 2rem;
}

.card-title {
	color: #212529;
	font-weight: 600;
	margin-bottom: 1.5rem;
}

.status-badge {
	padding: 0.75rem 1.5rem;
	font-size: 0.75rem;
	text-transform: uppercase;
	letter-spacing: 1.5px;
	font-weight: 700;
	border-radius: 25px;
	transition: all 0.3s ease;
}

.status-pending {
	background: #ffc107;
	color: #212529;
	box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3);
}

.status-shipping {
	background: #17a2b8;
	color: #ffffff;
	box-shadow: 0 4px 12px rgba(23, 162, 184, 0.3);
}

.status-shipped {
	background: #28a745;
	color: #ffffff;
	box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
}

.product-thumbnail {
	width: 60px;
	height: 60px;
	object-fit: cover;
	border-radius: 8px;
	box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.table {
	margin-bottom: 0;
}

.table th {
	border-bottom: 2px solid #dee2e6;
	font-weight: 600;
	color: #212529;
	padding: 1rem 0.75rem;
}

.table td {
	padding: 1rem 0.75rem;
	border-bottom: 1px solid #f8f9fa;
}

.table tbody tr:hover {
	background: rgba(33, 37, 41, 0.02);
	transition: all 0.2s ease;
}

.timeline {
	position: relative;
	padding: 0;
	list-style: none;
}

.timeline::before {
	content: '';
	position: absolute;
	top: 0;
	left: 20px;
	height: 100%;
	width: 3px;
	background: linear-gradient(to bottom, #dee2e6 0%, #adb5bd 100%);
	border-radius: 1.5px;
}

.timeline-item {
	position: relative;
	padding-left: 60px;
	padding-bottom: 40px;
	opacity: 0.4;
	transition: all 0.4s ease;
}

.timeline-item.active {
	opacity: 1;
}

.timeline-item.active .timeline-badge {
	background: #28a745;
	border-color: #28a745;
	color: #ffffff;
	box-shadow: 0 4px 16px rgba(40, 167, 69, 0.3);
	transform: scale(1.1);
}

.timeline-item.active .timeline-content {
	background: rgba(33, 37, 41, 0.02);
	border-color: #212529;
	transform: translateX(8px);
}

.timeline-badge {
	position: absolute;
	left: 0;
	width: 40px;
	height: 40px;
	border-radius: 50%;
	background: #ffffff;
	border: 3px solid #dee2e6;
	display: flex;
	align-items: center;
	justify-content: center;
	z-index: 1;
	transition: all 0.4s ease;
	box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.timeline-content {
	background: rgba(255, 255, 255, 0.8);
	padding: 1.5rem;
	border-radius: 12px;
	border: 1px solid #dee2e6;
	transition: all 0.4s ease;
	backdrop-filter: blur(10px);
}

.timeline-content h6 {
	color: #212529;
	font-weight: 600;
	margin-bottom: 0.5rem;
}

.timeline-item:not(.active):hover .timeline-content {
	transform: translateX(4px);
	background: rgba(255, 255, 255, 0.9);
}

@keyframes fadeIn {
	from {
		opacity: 0;
		transform: translateY(-20px);
	}
	to {
		opacity: 1;
		transform: translateY(0);
	}
}

@media (max-width: 768px) {
	.timeline::before {
		left: 15px;
	}

	.timeline-item {
		padding-left: 50px;
		padding-bottom: 30px;
	}

	.timeline-badge {
		width: 30px;
		height: 30px;
		font-size: 0.75rem;
	}

	.card-body {
		padding: 1.5rem;
	}

	.status-badge {
		padding: 0.5rem 1rem;
		font-size: 0.65rem;
	}
}
</style>