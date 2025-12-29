<template>
    <div class="card order-card" :class="borderClass">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">
                    Order #{{ order.id }}
                    <span class="text-muted ms-2" style="font-size: 0.9rem;">
                        {{ new Date(order.created_at).toLocaleDateString() }}
                    </span>
                </h5>
                <div class="badge-container">
                    <span :class="getStatusBadgeClass(order.status)" class="status-badge">
                        {{ order.status }}
                    </span>
                </div>
            </div>
            <hr>
            <div class="d-flex justify-content-between align-items-center">
                <div class="order-meta">
                    <p class="text-muted">Total Items: {{ order.items.length }}</p>
                    <p class="text-muted">Total: ${{ order.total_amount.toFixed(2) }}</p>
                </div>
                <div class="btn-group">
                    <button
                            @click="$emit('view-details', order.id)"
                            class="btn btn-outline-dark btn-sm"
                    >
                        View Details
                    </button>
                    <button
                            v-if="showCancelButton"
                            @click="$emit('cancel-order', order.id)"
                            class="btn btn-outline-danger btn-sm ms-2"
                    >
                        Cancel Order
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'OrderCard',
    props: {
        order: {
            type: Object,
            required: true
        }
    },
    emits: ['view-details', 'cancel-order'],
    computed: {
        showCancelButton() {
            return this.order.status === 'pending'
        },
        borderClass() {
            const borderClasses = {
                pending: 'border-warning',
                cancelled: 'border-danger',
                shipping: 'border-info',
                shipped: 'border-success'
            }
            return borderClasses[this.order.status] || ''
        }
    },
    methods: {
        getStatusBadgeClass(status) {
            const classes = {
                pending: 'bg-warning text-dark',
                cancelled: 'bg-danger text-white',
                shipping: 'bg-info text-dark',
                shipped: 'bg-success'
            }
            return `badge ${classes[status] || 'bg-secondary'}`
        }
    }
}
</script>

<style scoped>
.order-card {
    transition: all 0.3s ease;
    border: 1px solid #dee2e6;
}

.order-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.order-card.border-success {
    border-color: #198754;
    border-width: 2px;
}

.order-card.border-warning {
    border-color: #ffc107;
    border-width: 2px;
}

.order-card.border-danger {
    border-color: #dc3545;
    border-width: 2px;
}

.order-card.border-info {
    border-color: #0dcaf0;
    border-width: 2px;
}

.status-badge {
    padding: 0.5rem 1rem;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
    border-radius: 20px;
}

.order-meta {
    font-size: 0.9rem;
}

.btn {
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.75rem;
    font-weight: 500;
    padding: 0.5rem 1rem;
    border-radius: 6px;
}

.btn-outline-dark:hover {
    background: linear-gradient(135deg, #212529 0%, #495057 100%);
}

.btn-outline-danger:hover {
    background: linear-gradient(135deg, #dc3545 0%, #bb2d3b 100%);
}

@media (max-width: 600px) {
    .order-card {
        padding: 0.8rem;
    }

    .order-meta {
        font-size: 0.85rem;
    }

    .btn-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .btn-group .btn {
        display: block;
        width: 100%;
        text-align: center;
        font-size: 0.7rem;
        padding: 0.45rem 0.9rem;
        border-radius: 8px !important; /* Ensure consistent rounding */
        line-height: 1.25;
        min-height: 38px;
        margin: 0 !important; /* Remove any ms-2 or margin overrides */
    }

    .card-title {
        font-size: 1.05rem;
    }

    .status-badge {
        font-size: 0.7rem;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
    }
}

@media (max-width: 375px) {
    .order-meta {
        font-size: 0.8rem;
    }

    .btn-group .btn {
        font-size: 0.65rem;
        padding: 0.35rem 0.7rem;
        min-height: 36px;
    }

    .card-title {
        font-size: 1rem;
    }

    .status-badge {
        font-size: 0.65rem;
        padding: 0.3rem 0.6rem;
    }
}
</style>