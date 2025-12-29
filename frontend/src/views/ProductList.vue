<template>
    <div class="container py-5" role="main" aria-label="Product List Page">
        <toast-notification
                :show="showToast"
                :message="toastMessage"
                :type="toastType"
                @close="showToast = false"
        />
        <div class="hero-section" aria-labelledby="collection-heading">
            <h1 class="display-4 fw-light text-center mb-3" id="collection-heading">Our Collection</h1>
            <p class="text-center text-muted mb-5">Discover our curated selection of luxury fragrances</p>
        </div>

        <!-- Filters Section -->
        <div class="row justify-content-center mb-5">
            <div class="col-md-10">
                <div class="filter-card">
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-lg-4">
                                <div class="search-container mb-0">
                                    <label class="form-label small text-uppercase mb-2 fw-medium">Search</label>
                                    <div class="input-group search-focus-group">
										<span class="input-group-text bg-transparent">
										<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
										  <circle cx="11" cy="11" r="8"></circle>
										  <path d="m21 21-4.35-4.35"></path>
										</svg>
										</span>
                                        <input
                                                v-model="search"
                                                v-debounce="filterProducts"
                                                class="form-control"
                                                placeholder="Search fragrances..."
                                                v-focus
                                                aria-label="Search input"
                                        >
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <label class="form-label small text-uppercase mb-2 fw-medium">Gender</label>
                                <select v-model="selectedGender" class="form-select custom-select" aria-label="Gender filter">
                                    <option value="">All</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label small text-uppercase mb-2 fw-medium">Concentration</label>
                                <select v-model="selectedConcentration" class="form-select custom-select" aria-label="Concentration filter">
                                    <option value="">All</option>
                                    <option v-for="concentration in concentrations" :key="concentration" :value="concentration">
                                        {{ concentration }}
                                    </option>
                                </select>
                            </div>
                            <div class="col-lg-3">
                                <label class="form-label small text-uppercase mb-2 fw-medium">
                                    Price: ${{ priceRange[0] }} - ${{ priceRange[1] }}
                                </label>
                                <div class="price-slider">
                                    <div class="range-slider">
                                        <input
                                                type="range"
                                                v-model.number="priceRange[0]"
                                                :min="minPrice"
                                                :max="maxPrice"
                                                class="range-min"
                                                aria-label="Minimum price"
                                        >
                                        <input
                                                type="range"
                                                v-model.number="priceRange[1]"
                                                :min="minPrice"
                                                :max="maxPrice"
                                                class="range-max"
                                                aria-label="Maximum price"
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sort Options -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="results-count">
                <span class="badge bg-dark">{{ filteredProducts.length }} products</span>
            </div>
            <div class="sort-container" style="width: 200px">
                <select v-model="sortBy" class="form-select custom-select" aria-label="Sort products">
                    <option value="name">Sort by Name</option>
                    <option value="price-asc">Price: Low to High</option>
                    <option value="price-desc">Price: High to Low</option>
                    <option value="brand">Sort by Brand</option>
                </select>
            </div>
        </div>

        <!-- Loading Skeleton -->
        <LoadingSkeleton v-if="loading" />

        <!-- Products Grid -->
        <div class="row g-4">
            <div v-for="product in paginatedProducts" :key="product.id" class="col-6 col-md-4">
                <div class="product-card h-100">
                    <div class="card border-0 h-100">
                        <div class="card-img-wrapper">
                            <img :src="product.img_src" class="card-img-top" :alt="product.name">
                            <div class="product-badge" :class="product.gender">
                                {{ product.gender }}
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <div class="product-info mb-4">
                                <h6 class="text-muted small text-uppercase mb-2 fw-medium letter-spacing">{{ product.brand }}</h6>
                                <h5 class="card-title fw-medium mb-2">{{ product.name }}</h5>
                                <p class="concentration small mb-3">{{ product.concentration }}</p>
                                <p class="size text-muted small mb-3">{{ product.size }}ml</p>
                                <p class="price">${{ product.price }}</p>
                            </div>

                            <div class="d-grid gap-2 mt-auto">
                                <button v-if="isLoggedIn" @click="addToCart(product)" class="btn btn-dark mb-2" aria-label="Add to cart">
                                    Add to Cart
                                </button>
                                <router-link :to="'/products/' + product.id" class="btn btn-outline-dark" aria-label="View product details">
                                    View Details
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5">
            <paginate
                    v-model="currentPage"
                    :force-page="currentPage"
                    :page-count="totalPages"
                    :click-handler="goToPage"
                    :prev-text="'Prev'"
                    :next-text="'Next'"
                    :container-class="'pagination'"
                    :page-class="'page-item'"
                    :page-link-class="'page-link'"
                    :prev-class="'page-item'"
                    :next-class="'page-item'"
                    :prev-link-class="'page-link'"
                    :next-link-class="'page-link'"
                    :active-class="'active'"
                    :disabled-class="'disabled'"
            />
        </div>
    </div>
</template>

<script>
import axios from 'axios'
import Paginate from 'vuejs-paginate-next'
import { mapState, mapActions } from 'vuex'
import focus from '../directives/focus'
import debounce from '../directives/debounce'
import ToastNotification from '../components/ToastNotification.vue'
import LoadingSkeleton from "@/components/LoadingSkeleton.vue";

export default {
    components: {
        LoadingSkeleton,
        ToastNotification,
        Paginate
    },
    data() {
        return {
            products: [],
            search: '',
            selectedGender: '',
            selectedConcentration: '',
            priceRange: [0, 1000],
            sortBy: 'name',
            minPrice: 0,
            maxPrice: 1000,
            loading: true,
            showToast: false,
            toastMessage: '',
            toastType: 'info',
            currentPage: 1,
            screenWidth: window.innerWidth
        }
    },
    directives: {
        focus,
        debounce
    },
    computed: {
        ...mapState(['user']),
        isLoggedIn() {
            return !!this.user
        },
        concentrations() {
            return [...new Set(this.products.map(p => p.concentration))]
        },
        filteredProducts() {
            return this.products.filter(p => {
                const query = this.search.toLowerCase()
                return (
                    (p.name.toLowerCase().includes(query) ||
                        p.brand.toLowerCase().includes(query) ||
                        p.description.toLowerCase().includes(query)) &&
                    (!this.selectedGender || p.gender === this.selectedGender) &&
                    (!this.selectedConcentration || p.concentration === this.selectedConcentration) &&
                    p.price >= this.priceRange[0] &&
                    p.price <= this.priceRange[1]
                )
            })
        },
        sortedAndFilteredProducts() {
            return [...this.filteredProducts].sort((a, b) => {
                switch (this.sortBy) {
                    case 'price-asc': return a.price - b.price
                    case 'price-desc': return b.price - a.price
                    case 'brand': return a.brand.localeCompare(b.brand)
                    default: return a.name.localeCompare(b.name)
                }
            })
        },
        itemsPerPage() {
            // Show 6 items on small screens (2 items/row)
            // and 9 on medium and up (3 items/row)
            return this.screenWidth < 768 ? 6 : 9
        },
        totalPages() {
            return Math.ceil(this.filteredProducts.length / this.itemsPerPage) || 1
        },
        paginatedProducts() {
            const start = (this.currentPage - 1) * this.itemsPerPage
            return this.sortedAndFilteredProducts.slice(start, start + this.itemsPerPage)
        }
    },
    watch: {
        // Reset to page 1 if filters or search change
        search() {
            this.currentPage = 1
        },
        selectedGender() {
            this.currentPage = 1
        },
        selectedConcentration() {
            this.currentPage = 1
        },
        priceRange: {
            deep: true,
            handler() {
                this.currentPage = 1
            }
        }
    },
    async mounted() {
        window.addEventListener('resize', this.updateScreenWidth)
        try {
            const response = await axios.get('/api/products')
            this.products = response.data
            this.minPrice = Math.min(...this.products.map(p => p.price))
            this.maxPrice = Math.max(...this.products.map(p => p.price))
            this.priceRange = [this.minPrice, this.maxPrice]
        } catch (error) {
            console.error('Error fetching products:', error)
        } finally {
            this.loading = false
        }
    },
    beforeUnmount() {
        window.removeEventListener('resize', this.updateScreenWidth)
    },
    methods: {
        ...mapActions(['fetchCart']),
        updateScreenWidth() {
            this.screenWidth = window.innerWidth
        },
        showNotification(message, type = 'info') {
            this.toastMessage = message
            this.toastType = type
            this.showToast = true
        },
        async addToCart(product) {
            try {
                await axios.post('/api/cart', {
                    product_id: product.id,
                    quantity: 1
                })
                this.showNotification(`${product.brand} ${product.name} has been added to your cart`, 'success')
            } catch (error) {
                this.showNotification('Failed to add product to cart', 'error')
            }
        },
        filterProducts(value) {
            // This is triggered via v-debounce on search input
            this.search = value
            this.currentPage = 1 // Ensure always reset to first page
        },
        goToPage(page) {
            if (page >= 1 && page <= this.totalPages) {
                this.currentPage = page
            }
        }
    }
}
</script>

<style scoped>
.hero-section {
    margin-bottom: 3rem;
}

.letter-spacing {
    letter-spacing: 0.5px;
}

.filter-card {
    background: linear-gradient(135deg, #fafbfc 0%, #f8f9fa 100%);
    border: 1px solid #e9ecef;
    border-radius: 8px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
}

.filter-card:hover {
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.input-group-text {
    color: #6c757d;
    border: 1px solid #dee2e6;
}

.search-focus-group {
    border: 1px solid #dee2e6;
    border-radius: 6px;
    overflow: hidden;
    transition: all 0.3s ease;
    background-color: #fff;
}

.search-focus-group:focus-within {
    box-shadow: 0 0 0 0.2rem rgba(33, 37, 41, 0.1);
    border-color: #495057;
}

.search-focus-group .input-group-text,
.search-focus-group .form-control {
    border: none !important;
    box-shadow: none !important;
}

.custom-select {
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 0.75rem 1rem;
    font-size: 0.9rem;
    background-color: #fff;
    transition: all 0.3s ease;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 16px 12px;
}

.custom-select:focus {
    box-shadow: 0 0 0 0.2rem rgba(33, 37, 41, 0.1);
    border-color: #495057;
    outline: none;
}

.product-info {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
}

.product-info .price {
    margin-top: auto;
    font-size: 1.4rem;
    font-weight: 600;
    color: #212529;
}

.product-card {
    transition: all 0.3s ease;
}

.product-card:hover {
    transform: translateY(-8px);
}

.product-card .card {
    display: flex;
    flex-direction: column;
    height: 100%;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    transition: all 0.3s ease;
}

.product-card:hover .card {
    box-shadow: 0 8px 32px rgba(0,0,0,0.12);
}

.card-img-wrapper {
    position: relative;
    padding: 2.5rem;
    background: linear-gradient(135deg, #fafbfc 0%, #f8f9fa 100%);
    border-bottom: 1px solid #f1f3f4;
}

.product-badge {
    position: absolute;
    top: 1.5rem;
    right: 1.5rem;
    padding: 0.4rem 0.8rem;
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

.card-img-top {
    object-fit: contain;
    height: 280px;
    width: 100%;
    transition: transform 0.4s ease;
}

.product-card:hover .card-img-top {
    transform: scale(1.08);
}

.card-body {
    padding: 2rem 1.5rem;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.concentration {
    color: #6c757d;
    font-style: italic;
    font-weight: 400;
}

.btn {
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.85rem;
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

.btn-dark:hover {
    background: linear-gradient(135deg, #1a1e21 0%, #3d4449 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(33, 37, 41, 0.3);
}

.btn-outline-dark {
    border-color: #212529;
    color: #212529;
}

.btn-outline-dark:hover {
    background: #212529;
    color: #fff;
    border-color: #212529;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(33, 37, 41, 0.2);
}

.form-control, .form-select {
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 0.75rem 1rem;
    font-size: 0.9rem;
    background-color: #fff;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    box-shadow: 0 0 0 0.2rem rgba(33, 37, 41, 0.1);
    border-color: #495057;
}

.price-slider {
    padding: 0 12px;
}

.range-slider {
    position: relative;
    height: 4px;
    background: linear-gradient(to right, #e9ecef 0%, #e9ecef 100%);
    border-radius: 2px;
    margin-top: 35px;
}

.range-slider input[type="range"] {
    -webkit-appearance: none;
    appearance: none;
    position: absolute;
    width: 100%;
    height: 4px;
    background: none;
    top: 0;
    pointer-events: none;
    outline: none;
}

.range-slider input[type="range"]::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 20px;
    height: 20px;
    background: linear-gradient(135deg, #212529 0%, #495057 100%);
    border-radius: 50%;
    cursor: pointer;
    pointer-events: auto;
    border: 3px solid #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    transition: all 0.2s ease;
}

.range-slider input[type="range"]::-webkit-slider-thumb:hover {
    transform: scale(1.1);
    box-shadow: 0 3px 12px rgba(0,0,0,0.25);
}

.range-min {
    z-index: 1;
}

.range-max {
    z-index: 2;
}

.results-count .badge {
    font-size: 0.9rem;
    padding: 0.6rem 1.2rem;
    border-radius: 20px;
    font-weight: 500;
    letter-spacing: 0.2px;
    background: linear-gradient(135deg, #212529 0%, #495057 100%);
}

.sort-container .form-select {
    font-size: 0.9rem;
    height: auto;
    padding: 0.6rem 1rem;
    border-radius: 6px;
}

:deep(.pagination) {
    display: flex;
    gap: 0.5rem;
    padding: 0;
    list-style: none;
}

:deep(.page-item) {
    display: inline-block;
}

:deep(.page-link) {
    display: inline-block;
    padding: 0.6rem 1rem;
    border-radius: 6px;
    background: #fff;
    color: #212529;
    border: 1px solid #dee2e6;
    font-size: 0.9rem;
    font-weight: 500;
    text-transform: uppercase;
    transition: all 0.3s ease;
}

:deep(.page-link:hover) {
    background: #f1f3f4;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    transform: translateY(-1px);
}

:deep(.page-item.active .page-link) {
    background: linear-gradient(135deg, #212529 0%, #495057 100%);
    color: #fff;
    border-color: #212529;
    box-shadow: 0 4px 12px rgba(33,37,41,0.25);
}

:deep(.page-item.disabled .page-link) {
    background: #f8f9fa;
    color: #adb5bd;
    pointer-events: none;
    opacity: 0.6;
}

@media (max-width: 768px) {
    .hero-section {
        margin-bottom: 2rem;
    }

    .card-img-wrapper {
        padding: 1rem;
    }

    .card-img-top {
        height: 160px;
    }

    .card-body {
        padding: 1rem 0.75rem;
    }

    .product-info .price {
        font-size: 1.2rem;
    }

    .card-title {
        font-size: 0.9rem;
    }

    .concentration, .size {
        font-size: 0.75rem;
    }

    .btn {
        font-size: 0.75rem;
        padding: 0.5rem 0.75rem;
    }

    .product-badge {
        top: 0.75rem;
        right: 0.75rem;
        padding: 0.3rem 0.6rem;
        font-size: 0.65rem;
    }

    .product-card:hover {
        transform: translateY(-4px);
    }

    .filter-card .card-body {
        padding: 1.5rem;
    }

    .hero-section h1 {
        font-size: 2rem;
    }

    .sort-container {
        width: 150px !important;
    }

    .results-count .badge {
        font-size: 0.8rem;
        padding: 0.4rem 0.8rem;
    }

    :deep(.page-link) {
        padding: 0.4rem 0.6rem;
        font-size: 0.8rem;
    }
}

@media (min-width: 768px) and (max-width: 991px) {
    .card-img-wrapper {
        padding: 1.5rem;
    }

    .card-img-top {
        height: 200px;
    }

    .card-body {
        padding: 1.5rem 1rem;
    }
}
</style>