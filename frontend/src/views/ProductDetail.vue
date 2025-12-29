<template>
	<div class="container py-5" role="main" aria-label="Product Detail Page">
		<toast-notification
			:show="showToast"
			:message="toastMessage"
			:type="toastType"
			@close="showToast = false"
		/>
        <!-- Loading Skeleton -->
        <LoadingSkeleton v-if="loading" />

		<div v-else-if="product" class="product-section">
			<!-- Main Product Section -->
			<div class="row">
				<div class="col-md-6 mb-4">
					<div class="product-image-container">
						<img
								:src="product.img_src"
								class="img-fluid product-image"
								:alt="product.name"
								aria-label="Product Image"
						>
						<div class="product-badge" :class="product.gender">
							{{ product.gender }}
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="product-details ps-md-4">
						<h6 class="text-muted text-uppercase mb-2 fw-medium letter-spacing">{{ product.brand }}</h6>
						<h1 class="display-4 fw-light mb-3">{{ product.name }}</h1>
						<p class="concentration mb-4">{{ product.concentration }}</p>
						<p class="lead text-muted mb-4 description">{{ product.description }}</p>

						<div class="product-meta mb-4">
							<div class="row g-3">
								<div class="col-6">
									<div class="meta-item">
										<p class="small text-uppercase mb-1 fw-medium">Size</p>
										<p class="h4 fw-bold mb-0">{{ product.size }}ml</p>
									</div>
								</div>
								<div class="col-6">
									<div class="meta-item">
										<p class="small text-uppercase mb-1 fw-medium">Price</p>
										<p class="h4 fw-bold mb-0">${{ product.price }}</p>
									</div>
								</div>
							</div>
						</div>

						<button
								@click="addToCart"
								class="btn btn-dark btn-lg w-100 mb-4 text-uppercase"
								:disabled="loading || !isLoggedIn"
								aria-label="Add to cart"
						>
							{{ isLoggedIn ? 'Add to Cart' : 'Please log in to add to cart!' }}
						</button>
					</div>
				</div>
			</div>

			<!-- Fragrance Notes Section -->
			<div class="row mt-5" aria-label="Fragrance Notes Section">
				<div class="col-12">
					<div class="notes-section">
						<div class="section-body">
							<h3 class="fw-light text-center mb-5">Fragrance Notes</h3>

							<div class="row g-4">
								<div class="col-md-4">
									<div class="notes-card top-notes" aria-label="Top Notes">
										<div class="notes-header">
											<h4 class="fw-light mb-4">Top Notes</h4>
											<div class="notes-accent top"></div>
										</div>
										<ul class="list-unstyled">
											<li v-for="note in product.top_notes" :key="note" class="mb-2">
												{{ note }}
											</li>
										</ul>
									</div>
								</div>
								<div class="col-md-4">
									<div class="notes-card middle-notes" aria-label="Middle Notes">
										<div class="notes-header">
											<h4 class="fw-light mb-4">Middle Notes</h4>
											<div class="notes-accent middle"></div>
										</div>
										<ul class="list-unstyled">
											<li v-for="note in product.middle_notes" :key="note" class="mb-2">
												{{ note }}
											</li>
										</ul>
									</div>
								</div>
								<div class="col-md-4">
									<div class="notes-card base-notes" aria-label="Base Notes">
										<div class="notes-header">
											<h4 class="fw-light mb-4">Base Notes</h4>
											<div class="notes-accent base"></div>
										</div>
										<ul class="list-unstyled">
											<li v-for="note in product.base_notes" :key="note" class="mb-2">
												{{ note }}
											</li>
										</ul>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Reviews Section -->
			<div class="row mt-5" aria-label="Reviews Section">
				<div class="col-12">
					<div class="reviews-section">
						<div class="section-body">
							<h3 class="fw-light text-center mb-5">Reviews</h3>

							<div class="row">
								<div class="col-lg-8">
									<!-- Reviews List -->
									<div v-if="ratings.length === 0" class="empty-reviews">
										<div class="text-center text-muted py-5">
											<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="mb-3">
												<path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
											</svg>
											<p class="mb-0">No reviews yet. Be the first to review this product!</p>
										</div>
									</div>

									<div v-else v-for="rating in ratings" :key="rating.id" class="review-card">
										<div class="d-flex justify-content-between align-items-start mb-3">
											<div>
												<h6 class="fw-medium mb-1">
													{{ rating.name }}
													<span v-if="rating.user_id === $store.state.user?.id" 
														class="badge bg-secondary ms-2">
														You
													</span>
												</h6>
												<div class="stars">
													<i v-for="n in 5" :key="n"
													   class="fas fa-star"
													   :class="{ 'text-warning': n <= rating.stars, 'text-muted': n > rating.stars }">
													</i>
												</div>
											</div>
											<small class="text-muted">{{ formatDate(rating.created_at) }}</small>
										</div>
										<p class="mb-0 review-text">{{ rating.comment }}</p>
									</div>
								</div>

								<!-- Add Review Form -->
								<div class="col-lg-4">
									<div class="review-form sticky-top" style="top: 2rem">
										<div class="review-form-card">
											<div class="card-body">
												<h5 class="fw-light mb-4">Add Your Review</h5>
												<form @submit.prevent="submitReview">
													<div class="mb-3">
														<label class="form-label small text-uppercase fw-medium">Rating</label>
														<div class="rating-input mb-3" aria-label="Rating stars">
															<i
																	v-for="n in 5"
																	:key="n"
																	class="fas fa-star me-1"
																	:class="{
																		'text-warning': n <= (hoveredStar || rating),
																		'text-muted': n > (hoveredStar || rating)
																	}"
																	@click="rating = n"
																	@mouseenter="hoveredStar = n"
																	@mouseleave="hoveredStar = 0"
															></i>
														</div>
													</div>
													<div class="mb-3">
														<label class="form-label small text-uppercase fw-medium">Your Review</label>
														<textarea
																v-model="reviewText"
																class="form-control"
																rows="4"
																placeholder="Share your experience with this fragrance..."
																aria-label="Review comment"
														></textarea>
													</div>
													<button
															type="submit"
															class="btn btn-dark w-100 text-uppercase"
															:disabled="loading || !isLoggedIn"
															aria-label="Submit review"
													>
														{{ isLoggedIn ? 'Submit Review' : 'Please log in to review!' }}
													</button>
												</form>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div v-else class="text-center py-5">
			<h2 class="fw-light text-muted">Product not found</h2>
		</div>
	</div>
</template>

<script>
import axios from 'axios'
import { mapState, mapActions } from 'vuex'
import ToastNotification from '../components/ToastNotification.vue'
import LoadingSkeleton from "@/components/LoadingSkeleton.vue";

export default {
	components: {
        LoadingSkeleton,
		ToastNotification
	},
	data() {
		return {
			product: null,
			ratings: [],
			hoveredStar: 0,
			newRating: { stars: 0, comment: '' },
			loading: true,
			submitting: false,
			showToast: false,
			toastMessage: '',
			toastType: 'info',
			reviewText: '',
			rating: 0,
		}
	},
	computed: {
		...mapState(['user']),
		isLoggedIn() {
			return !!this.user
		}
	},
	async mounted() {
		try {
			const productId = this.$route.params.id
			const [productRes, ratingsRes] = await Promise.all([
				axios.get(`/api/products/${productId}`),
				axios.get(`/api/ratings?product_id=${productId}`)
			])

			this.product = productRes.data
			this.ratings = ratingsRes.data
		} catch (error) {
			console.error('Error loading product:', error)
		} finally {
			this.loading = false
		}
	},
	methods: {
		...mapActions(['fetchCart']),
		showNotification(message, type = 'info') {
			this.toastMessage = message
			this.toastType = type
			this.showToast = true
		},
		async fetchProductReviews() {
			try {
				const res = await axios.get(`/api/ratings?product_id=${this.$route.params.id}`)
				this.ratings = res.data
			} catch (error) {
				console.error('Failed to fetch reviews:', error)
			}
		},
		async addToCart() {
			if (this.loading) return

			this.loading = true
			try {
				await axios.post('/api/cart', { product_id: this.product.id, quantity: 1 })
				this.fetchCart()
				this.showNotification(`${this.product.brand} ${this.product.name} has been added to your cart`, 'success')
			} catch (error) {
				this.showNotification('Failed to add product to cart', 'error')
			} finally {
				this.loading = false
			}
		},
		validateReview() {
			if (!this.rating) {
				this.showNotification('Please select a rating', 'error')
				return false
			}
			if (!this.reviewText.trim()) {
				this.showNotification('Please write a review comment', 'error')
				return false
			}
			return true
		},
		async submitReview() {
			if (!this.validateReview()) {
				return
			}

			try {
				await axios.post('/api/ratings', {
					product_id: this.$route.params.id,
					stars: this.rating,
					comment: this.reviewText.trim()
				})

				this.showNotification('Thank you for your review!', 'success')
				this.reviewText = ''
				this.rating = 0
				this.fetchProductReviews() // Refresh reviews list
			} catch (error) {
				console.error('Submit review error:', error)
				this.showNotification('Failed to submit review. Please try again.', 'error')
			}
		},
		formatDate(date) {
			return new Date(date).toLocaleDateString('en-US', {
				year: 'numeric',
				month: 'long',
				day: 'numeric'
			})
		}
	}
}
</script>

<style scoped>
.letter-spacing {
	letter-spacing: 0.5px;
}

.description {
	line-height: 1.7;
}

/* Product Section */
.product-section {
	max-width: 1200px;
	margin: 0 auto;
}

.product-image-container {
	position: relative;
	background: linear-gradient(135deg, #fafbfc 0%, #f8f9fa 100%);
	padding: 3rem;
	border-radius: 8px;
	text-align: center;
	border: 1px solid #f1f3f4;
}

.product-image {
	border-radius: 4px;
	max-height: 400px;
	object-fit: contain;
	transition: transform 0.4s ease;
}

.product-image:hover {
	transform: scale(1.05);
}

.product-badge {
	position: absolute;
	top: 2.5rem;
	right: 2.5rem;
	padding: 0.5rem 1rem;
	border-radius: 20px;
	font-size: 0.75rem;
	text-transform: uppercase;
	letter-spacing: 1px;
	font-weight: 600;
	backdrop-filter: blur(10px);
}

.product-badge.male {
	background: rgba(24, 130, 220, 0.15);
	color: #495057;
	border: 1px solid rgba(24, 130, 220, 0.2);
}

.product-badge.female {
	background: rgba(220, 53, 212, 0.15);
	color: #e73232;
	border: 1px solid rgba(220, 53, 212, 0.2);
}

.concentration {
	font-size: 1.1rem;
	color: #6c757d;
	font-style: italic;
	font-weight: 400;
}

.meta-item {
	padding: 1.5rem;
	background: linear-gradient(135deg, #f8f9fa 0%, #f1f3f4 100%);
	border-radius: 8px;
	border: 1px solid #e9ecef;
	transition: all 0.3s ease;
}

.meta-item:hover {
	transform: translateY(-2px);
	box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

/* Notes Section */
.notes-section {
	background: linear-gradient(135deg, #fafbfc 0%, #f8f9fa 100%);
	border: 1px solid #e9ecef;
	border-radius: 8px;
	box-shadow: 0 2px 12px rgba(0,0,0,0.04);
}

.section-body {
	padding: 3rem;
}

.notes-card {
	height: 100%;
	padding: 2rem;
	border-radius: 8px;
	background: #fff;
	border: 1px solid #e9ecef;
	transition: all 0.3s ease;
	position: relative;
}

.notes-card:hover {
	transform: translateY(-5px);
	box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.notes-header {
	position: relative;
	margin-bottom: 1.5rem;
}

.notes-accent {
	position: absolute;
	top: -0.5rem;
	right: -0.5rem;
	width: 4px;
	height: 60px;
	border-radius: 2px;
}

.notes-accent.top {
	background: linear-gradient(135deg, #ffc107 0%, #ffeb3b 100%);
}

.notes-accent.middle {
	background: linear-gradient(135deg, #28a745 0%, #4caf50 100%);
}

.notes-accent.base {
	background: linear-gradient(135deg, #6f42c1 0%, #9c27b0 100%);
}

.notes-card li {
	color: #495057;
	font-size: 0.95rem;
	padding: 0.75rem 0;
	border-bottom: 1px solid rgba(0,0,0,0.05);
	transition: color 0.3s ease;
}

.notes-card li:hover {
	color: #212529;
}

.notes-card li:last-child {
	border-bottom: none;
}

/* Reviews Section */
.reviews-section {
	background: linear-gradient(135deg, #fafbfc 0%, #f8f9fa 100%);
	border: 1px solid #e9ecef;
	border-radius: 8px;
	box-shadow: 0 2px 12px rgba(0,0,0,0.04);
}

.empty-reviews svg {
	opacity: 0.5;
}

.review-card {
	padding: 2rem;
	border-radius: 8px;
	background: #fff;
	border: 1px solid #e9ecef;
	margin-bottom: 1.5rem;
	transition: all 0.3s ease;
}

.review-card:hover {
	transform: translateY(-2px);
	box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.review-text {
	line-height: 1.6;
	color: #495057;
}

.stars {
	font-size: 0.9rem;
}

.review-form-card {
	background: #fff;
	border: 1px solid #e9ecef;
	border-radius: 8px;
	box-shadow: 0 2px 12px rgba(0,0,0,0.06);
	padding: 2rem;
}

.rating-input {
	font-size: 1.5rem;
}

.rating-input i {
	cursor: pointer;
	transition: all 0.2s ease;
}

.rating-input i:hover {
	color: #ffc107 !important;
	transform: scale(1.1);
}

/* Form Elements */
.form-control {
	border: 1px solid #dee2e6;
	border-radius: 6px;
	padding: 0.75rem 1rem;
	font-size: 0.9rem;
	background-color: #fff;
	transition: all 0.3s ease;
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
	resize: vertical;
	min-height: 120px;
}

/* Buttons */
.btn {
	letter-spacing: 0.5px;
	font-size: 0.9rem;
	font-weight: 500;
	padding: 0.75rem 1.5rem;
	border-radius: 6px;
	transition: all 0.3s ease;
	border-width: 1px;
}

.btn-dark {
	background: linear-gradient(135deg, #212529 0%, #495057 100%);
	border-color: #212529;
}

.btn-dark:hover:not(:disabled) {
	background: linear-gradient(135deg, #1a1e21 0%, #3d4449 100%);
	transform: translateY(-1px);
	box-shadow: 0 4px 12px rgba(33, 37, 41, 0.3);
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

.btn-lg {
	padding: 1rem 2rem;
	font-size: 1rem;
}

/* Responsive */
@media (max-width: 768px) {
	.product-image-container {
		padding: 2rem;
	}

	.section-body {
		padding: 2rem;
	}

	.notes-card {
		padding: 1.5rem;
	}

	.review-card {
		padding: 1.5rem;
	}

	.review-form-card {
		padding: 1.5rem;
	}
}
</style>