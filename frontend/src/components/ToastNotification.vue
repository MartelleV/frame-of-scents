<template>
	<transition name="toast">
		<div v-if="show" :class="['toast-notification', type]" role="alert">
			<div class="toast-content">
				<i v-if="type === 'success'" class="fas fa-check-circle me-2"></i>
				<i v-else-if="type === 'error'" class="fas fa-exclamation-circle me-2"></i>
				<i v-else-if="type === 'info'" class="fas fa-info-circle me-2"></i>
				<span aria-label="Notification message">{{ message }}</span>
			</div>
			<button @click="$emit('close')" class="close-btn" aria-label="Close notification">
				<i class="fas fa-times"></i>
			</button>
		</div>
	</transition>
</template>

<script>
export default {
    name: 'ToastNotification',
    props: {
        show: Boolean,
        message: String,
        type: {
            type: String,
            default: 'info',
            validator: value => ['success', 'error', 'info'].includes(value)
        }
    },
    watch: {
        show(newVal) {
            if (newVal) {
                setTimeout(() => {
                    this.$emit('close')
                }, 5000)
            }
        }
    }
}
</script>

<style scoped>
.toast-notification {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 1rem 1.5rem;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-width: 300px;
    max-width: 400px;
    backdrop-filter: blur(10px);
    z-index: 1000;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    border: 1px solid rgba(255,255,255,0.1);
}

.toast-content {
    display: flex;
    align-items: center;
    font-size: 0.9rem;
    letter-spacing: 0.3px;
}

.success {
    background: rgba(25, 135, 84, 0.95);
    color: white;
}

.error {
    background: rgba(220, 53, 69, 0.95);
    color: white;
}

.info {
    background: rgba(13, 110, 253, 0.95);
    color: white;
}

.close-btn {
    background: none;
    border: none;
    color: white;
    opacity: 0.8;
    cursor: pointer;
    padding: 0;
    margin-left: 1rem;
    transition: opacity 0.3s ease;
}

.close-btn:hover {
    opacity: 1;
}

/* Toast Animation */
.toast-enter-active, .toast-leave-active {
    transition: all 0.3s ease;
}

.toast-enter-from {
    opacity: 0;
    transform: translateY(-20px);
}

.toast-leave-to {
    opacity: 0;
    transform: translateX(20px);
}

@media (max-width: 600px) {
    .toast-notification {
        top: 10px;
        left: 10px;
        right: 10px;
        padding: 0.75rem 1rem;
        width: auto;
        min-width: unset;
        max-width: 90vw;
        font-size: 0.85rem;
        border-radius: 6px;
        flex-direction: row;
        gap: 0.5rem;
    }

    .toast-content {
        font-size: 0.85rem;
        flex: 1;
        flex-wrap: wrap;
        word-break: break-word;
    }

    .close-btn {
        font-size: 1rem;
        margin-left: 0.5rem;
    }
}

@media (max-width: 375px) {
    .toast-notification {
        top: 8px;
        left: 8px;
        right: 8px;
        padding: 0.6rem 0.8rem;
        max-width: 92vw;
        font-size: 0.8rem;
        border-radius: 5px;
    }

    .toast-content {
        font-size: 0.8rem;
    }

    .close-btn {
        font-size: 0.95rem;
        margin-left: 0.3rem;
    }
}
</style>
