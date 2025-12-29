<template>
    <div v-if="orders.length > 0" class="mb-5" :aria-label="`${title} Section`">
        <h3 class="mb-3">
            <i :class="iconClass" class="me-2"></i>
            {{ title }}
        </h3>
        <div class="row">
            <div v-for="order in orders" :key="order.id" class="col-12 mb-4">
                <OrderCard
                        :order="order"
                        @view-details="$emit('view-details', $event)"
                        @cancel-order="$emit('cancel-order', $event)"
                />
            </div>
        </div>
    </div>
</template>

<script>
import OrderCard from './OrderCard.vue'

export default {
    name: 'OrderSection',
    components: {
        OrderCard
    },
    props: {
        orders: {
            type: Array,
            required: true
        },
        title: {
            type: String,
            required: true
        },
        iconClass: {
            type: String,
            required: true
        }
    },
    emits: ['view-details', 'cancel-order']
}
</script>