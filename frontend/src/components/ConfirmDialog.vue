<template>
	<transition name="dialog">
		<div
			v-if="show"
			class="dialog-overlay"
			@click.self="$emit('close')"
			role="dialog"
			aria-modal="true"
			aria-labelledby="dialog-title"
		>
			<div class="dialog-content">
				<div class="dialog-header">
					<h5 class="dialog-title" id="dialog-title">{{ title }}</h5>
					<button @click="$emit('close')" class="close-btn" aria-label="Close dialog">
						<i class="fas fa-times"></i>
					</button>
				</div>
				<div class="dialog-body">
					<slot></slot>
				</div>
				<div class="dialog-footer">
					<button
						@click="$emit('close')"
						class="btn btn-outline-secondary me-2"
						aria-label="Cancel"
					>
						{{ cancelText }}
					</button>
					<button
						@click="$emit('confirm')"
						class="btn btn-dark"
						aria-label="Confirm"
					>
						{{ confirmText }}
					</button>
				</div>
			</div>
		</div>
	</transition>
</template>

<script>
export default {
	name: 'ConfirmDialog',
	props: {
		show: Boolean,
		title: String,
		confirmText: {
			type: String,
			default: 'Confirm'
		},
		cancelText: {
			type: String,
			default: 'Cancel'
		}
	}
}
</script>

<style scoped>
.dialog-overlay {
	position: fixed;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	background: rgba(0, 0, 0, 0.5);
	display: flex;
	align-items: center;
	justify-content: center;
	z-index: 1050;
	backdrop-filter: blur(5px);
}

.dialog-content {
	background: #fff;
	border-radius: 12px;
	width: 90%;
	max-width: 500px;
	max-height: 90vh;
	overflow-y: auto;
	box-shadow: 0 8px 32px rgba(0,0,0,0.15);
}

.dialog-header {
	padding: 1.5rem;
	border-bottom: 1px solid #f1f3f4;
	display: flex;
	align-items: center;
	justify-content: space-between;
}

.dialog-title {
	margin: 0;
	font-weight: 300;
	letter-spacing: 0.5px;
}

.dialog-body {
	padding: 1.5rem;
	line-height: 1.6;
}

.dialog-footer {
	padding: 1rem 1.5rem;
	border-top: 1px solid #f1f3f4;
	display: flex;
	justify-content: flex-end;
	gap: 0.5rem;
}

.close-btn {
	background: none;
	border: none;
	color: #6c757d;
	opacity: 0.8;
	cursor: pointer;
	padding: 0;
	transition: opacity 0.3s ease;
}

.close-btn:hover {
	opacity: 1;
}

.btn {
	text-transform: uppercase;
	letter-spacing: 1px;
	font-size: 0.85rem;
	font-weight: 500;
	padding: 0.75rem 1.5rem;
	border-radius: 6px;
	transition: all 0.3s ease;
}

.btn-dark {
	background: linear-gradient(135deg, #212529 0%, #495057 100%);
	color: white;
	border: none;
}

.btn-dark:hover {
	background: linear-gradient(135deg, #1a1e21 0%, #3d4449 100%);
	transform: translateY(-1px);
	box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.btn-outline-secondary {
	border: 2px solid #6c757d;
	color: #6c757d;
}

.btn-outline-secondary:hover {
	background: #6c757d;
	color: white;
	transform: translateY(-1px);
}

/* Dialog Animation */
.dialog-enter-active,
.dialog-leave-active {
	transition: all 0.3s ease;
}

.dialog-enter-from,
.dialog-leave-to {
	opacity: 0;
}

.dialog-enter-from .dialog-content,
.dialog-leave-to .dialog-content {
	transform: scale(0.9);
}

.dialog-enter-to .dialog-content,
.dialog-leave-from .dialog-content {
	transform: scale(1);
}
</style>
