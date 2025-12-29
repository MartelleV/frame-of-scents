<template>
	<div class="container py-5" role="main" aria-label="User Profile Page">
		<toast-notification
				:show="showToast"
				:message="toastMessage"
				:type="toastType"
				@close="showToast = false"
		/>

		<confirm-dialog
				:show="showConfirmDialog"
				title="Confirm Profile Update"
				@close="showConfirmDialog = false"
				@confirm="confirmUpdate"
		>
			<p>Please enter your current password to confirm changes:</p>
			<input
					type="password"
					class="form-control input"
					v-model="currentPassword"
					placeholder="Current password"
					required
					aria-label="Confirm password"
			/>
		</confirm-dialog>

		<div class="row justify-content-center">
			<div class="col-md-8">
				<div class="text-center mb-5" aria-labelledby="username-heading">
					<div class="avatar-wrapper mb-4">
						<img :src="'/' + 'default-avatar.png'" alt="Profile Avatar" class="rounded-circle avatar-img" aria-label="Profile avatar" />
						<div class="avatar-overlay">
							<i class="fas fa-camera"></i>
						</div>
					</div>
					<h1 class="display-5 fw-light mb-3" id="username-heading">{{ user.username }}</h1>
					<p style="font-style: italic;" class="fw-light mb-3 text-muted" aria-label="Full name">{{ user.name }}</p>
				</div>

				<div class="card border-0 shadow-sm mb-4">
					<div class="card-body p-4">
						<h2 class="h3 fw-bold mb-4 text-dark">Profile Information</h2>
						<form @submit.prevent="initiateUpdate" aria-label="Profile information form">
							<div class="row g-4">
								<div class="col-md-6">
									<label class="form-label small text-uppercase">Username</label>
									<div class="input-group-wrapper">
										<input
												type="text"
												class="form-control input"
												:class="{ 'is-invalid': usernameError, 'is-valid': form.username && !usernameError && form.username !== user.username }"
												v-model="form.username"
												:placeholder="user.username"
												@input="checkFieldChange('username'); validateUsername();"
												@blur="validateUsername"
												aria-label="Username input"
										/>
										<div v-if="usernameError" class="invalid-feedback">
											{{ usernameError }}
										</div>
										<div v-else-if="form.username && !usernameError && form.username !== user.username" class="valid-feedback">
											Username looks good!
										</div>
										<div v-if="fieldWarnings.username" class="field-warning">
											<i class="fas fa-info-circle me-1"></i>
											This is the same as your current username!
										</div>
									</div>
								</div>
								<div class="col-md-6">
									<label class="form-label small text-uppercase">Full Name</label>
									<div class="input-group-wrapper">
										<input
												type="text"
												class="form-control input"
												:class="{ 'is-invalid': nameError, 'is-valid': form.name && !nameError && form.name !== user.name }"
												v-model="form.name"
												:placeholder="user.name"
												@input="checkFieldChange('name'); validateName();"
												@blur="validateName"
												aria-label="Full name input"
										/>
										<div v-if="nameError" class="invalid-feedback">
											{{ nameError }}
										</div>
										<div v-else-if="form.name && !nameError && form.name !== user.name" class="valid-feedback">
											Name looks good!
										</div>
										<div v-if="fieldWarnings.name" class="field-warning">
											<i class="fas fa-info-circle me-1"></i>
											This is the same as your current full name!
										</div>
									</div>
								</div>
								<div class="col-md-12">
									<label class="form-label small text-uppercase">Email</label>
									<div class="input-group-wrapper">
										<input
												type="email"
												class="form-control input"
												:class="{ 'is-invalid': emailError, 'is-valid': form.email && !emailError && form.email !== user.email }"
												v-model="form.email"
												:placeholder="user.email"
												@input="checkFieldChange('email'); validateEmail();"
												@blur="validateEmail"
												aria-label="Email input"
										/>
										<div v-if="emailError" class="invalid-feedback">
											{{ emailError }}
										</div>
										<div v-else-if="form.email && !emailError && form.email !== user.email" class="valid-feedback">
											Email looks valid!
										</div>
										<div v-if="fieldWarnings.email" class="field-warning">
											<i class="fas fa-info-circle me-1"></i>
											This is the same as your current email!
										</div>
									</div>
								</div>
								<div class="col-12">
									<label class="form-label small text-uppercase">Default Address</label>
									<div class="input-group-wrapper">
                    <textarea
							class="form-control input"
							:class="{ 'is-invalid': addressError, 'is-valid': form.address && !addressError && form.address !== user.address }"
							v-model="form.address"
							rows="3"
							:placeholder="user.address"
							@input="checkFieldChange('address'); validateAddress();"
							@blur="validateAddress"
							aria-label="Default address input"
					></textarea>
										<div v-if="addressError" class="invalid-feedback">
											{{ addressError }}
										</div>
										<div v-else-if="form.address && !addressError && form.address !== user.address" class="valid-feedback">
											Address looks complete!
										</div>
										<div v-if="fieldWarnings.address" class="field-warning">
											<i class="fas fa-info-circle me-1"></i>
											This is the same as your current address!
										</div>
									</div>
								</div>
								<div class="col-12 text-end">
									<button type="submit" class="btn btn-dark btn" :disabled="updating || !hasValidChanges" aria-label="Submit profile update">
										<span v-if="updating" class="spinner-border spinner-border-sm me-2"></span>
										{{ updating ? 'Updating...' : 'Update Profile' }}
									</button>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</template>

<script>
import axios from 'axios'
import { mapState } from 'vuex'
import ToastNotification from '../components/ToastNotification.vue'
import ConfirmDialog from '../components/ConfirmDialog.vue'

export default {
	components: {
		ToastNotification,
		ConfirmDialog
	},
	data() {
		return {
			form: {
				username: '',
				name: '',
				email: '',
				address: ''
			},
			fieldWarnings: {
				username: false,
				name: false,
				email: false,
				address: false
			},
			// Error
			usernameError: '',
			nameError: '',
			emailError: '',
			addressError: '',
			currentPassword: '',
			updating: false,
			showToast: false,
			showConfirmDialog: false,
			toastMessage: '',
			toastType: 'info'
		}
	},
	computed: {
		...mapState(['user']),
		hasChanges() {
			return Object.keys(this.form).some(key =>
					this.form[key] !== '' && this.form[key] !== this.user[key]
			)
		},
		hasValidChanges() {
			return this.hasChanges && 
					!this.usernameError && 
					!this.nameError && 
					!this.emailError && 
					!this.addressError
		}
	},
	created() {
		this.initializeForm()
	},
	methods: {
		initializeForm() {
			this.form = {
				username: '',
				name: '',
				email: '',
				address: ''
			}
			this.fieldWarnings = {
				username: false,
				name: false,
				email: false,
				address: false
			}
			// Reset validation errors
			this.usernameError = ''
			this.nameError = ''
			this.emailError = ''
			this.addressError = ''
		},
		checkFieldChange(fieldName) {
			this.fieldWarnings[fieldName] = this.form[fieldName] !== '' && this.form[fieldName] === this.user[fieldName]
		},
		validateUsername() {
			const username = this.form.username.trim()

			if (!username) {
				this.usernameError = ''
			} else if (username.length < 5) {
				this.usernameError = 'Username must be at least 5 characters long'
			} else if (/\s/.test(username)) {
				this.usernameError = 'Username cannot contain spaces or tabs'
			} else if (/[A-Z]/.test(username)) {
				this.usernameError = 'Username must be lowercase only'
			} else if (!/^[a-z0-9_.]+$/.test(username)) {
				this.usernameError = 'Username can only contain lowercase letters, numbers, underscore (_), and dot (.)'
			} else {
				this.usernameError = ''
			}
		},
		validateName() {
			const name = this.form.name.trim()

			if (!name) {
				this.nameError = ''
			} else if (!/\s/.test(name)) {
				this.nameError = 'Full name must contain at least one space'
			} else if (/\t/.test(name)) {
				this.nameError = 'Full name cannot contain tab characters'
			} else if (!/^[a-zA-Z\s\-']+$/.test(name)) {
				this.nameError = 'Full name can only contain letters, spaces, hyphens (-), and apostrophes (\')'
			} else {
				this.nameError = ''
			}
		},
		validateEmail() {
			const email = this.form.email.trim()
			const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/

			if (!email) {
				this.emailError = ''
			} else if (!emailRegex.test(email)) {
				this.emailError = 'Please enter a valid email address'
			} else {
				this.emailError = ''
			}
		},
		validateAddress() {
			const address = this.form.address.trim()

			if (!address) {
				this.addressError = ''
			} else if (address.length < 20) {
				this.addressError = 'Please provide a more detailed address (at least 20 characters)'
			} else if (!address.includes(',')) {
				this.addressError = 'Please include street, city, and other details separated by commas'
			} else {
				this.addressError = ''
			}
		},
		formatDate(date) {
			if (!date) return 'N/A'
			return new Date(date).toLocaleDateString('en-US', {
				year: 'numeric',
				month: 'long',
				day: 'numeric'
			})
		},
		showNotification(message, type = 'info') {
			this.toastMessage = message
			this.toastType = type
			this.showToast = true
		},
		initiateUpdate() {
			// Validate all fields before showing confirm dialog
			this.validateUsername()
			this.validateName()
			this.validateEmail()
			this.validateAddress()

			if (!this.hasValidChanges) {
				this.showNotification('Please fix all errors before submitting.', 'error')
				return
			}

			this.showConfirmDialog = true
		},
		async confirmUpdate() {
			if (!this.currentPassword) {
				this.showNotification('Please enter your current password', 'error')
				return
			}

			this.updating = true
			try {
				// Only include fields that have been changed
				const updateData = {
					current_password: this.currentPassword
				}
				Object.keys(this.form).forEach(key => {
					if (this.form[key] !== '' && this.form[key] !== this.user[key]) {
						updateData[key] = this.form[key]
					}
				})

				const response = await axios.put('/api/profile', updateData)
				this.$store.commit('setUser', response.data)
				this.showNotification('Profile updated successfully', 'success')
				this.showConfirmDialog = false
				this.currentPassword = ''
				this.initializeForm()
			} catch (error) {
				this.showNotification(
						error.response?.data?.message || 'Failed to update profile',
						'error'
				)
			} finally {
				this.updating = false
			}
		}
	}
}
</script>

<style scoped>
.avatar-wrapper {
	width: 150px;
	height: 150px;
	margin: 0 auto;
	position: relative;
}

.avatar-img {
	width: 100%;
	height: 100%;
	object-fit: cover;
	border: 4px solid #fff;
	box-shadow: 0 8px 32px rgba(0,0,0,0.08);
	transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.avatar-overlay {
	position: absolute;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	background: rgba(0,0,0,0.4);
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	opacity: 0;
	transition: all 0.3s ease;
	color: white;
	font-size: 1.2rem;
}

.card {
	background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
	border-radius: 16px;
	transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
	border: 1px solid rgba(0,0,0,0.04);
}

.card:hover {
	transform: translateY(-2px);
	box-shadow: 0 16px 48px rgba(0,0,0,0.08);
}

.form-label {
	font-size: 0.85rem;
	letter-spacing: 1px;
	margin-bottom: 0.5rem;
	color: #6c757d;
	font-weight: 600;
}

.input-group-wrapper {
	position: relative;
}

.input {
	border: 2px solid #e9ecef;
	border-radius: 12px;
	padding: 0.875rem 1.25rem;
	font-size: 0.95rem;
	transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
	background: #ffffff;
	box-shadow: 0 2px 8px rgba(0,0,0,0.02);
}

.input:focus {
	border-color: #495057;
	box-shadow: 0 0 0 4px rgba(73, 80, 87, 0.08);
	outline: none;
	background: #ffffff;
}

.input::placeholder {
	color: #adb5bd;
	font-style: italic;
	font-weight: 400;
}

/* Validation states */
.form-control.is-valid {
	border-color: #28a745;
	background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='m2.3 6.73.03-.03L6.8 2.23l.71.71L2.34 8.21 0 5.87l.71-.71z'/%3e%3c/svg%3e");
	background-repeat: no-repeat;
	background-position: right calc(0.375em + 0.1875rem) center;
	background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
	padding-right: calc(1.5em + 0.75rem);
}
.form-control.is-invalid {
	border-color: #dc3545;
	background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='none' stroke='%23dc3545' viewBox='0 0 12 12'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
	background-repeat: no-repeat;
	background-position: right calc(0.375em + 0.1875rem) center;
	background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
	padding-right: calc(1.5em + 0.75rem);
}

.valid-feedback {
	display: block;
	width: 100%;
	margin-top: 0.25rem;
	font-size: 0.875rem;
	color: #28a745;
}

.invalid-feedback {
	display: block;
	width: 100%;
	margin-top: 0.25rem;
	font-size: 0.875rem;
	color: #dc3545;
}

.field-warning {
	position: absolute;
	top: 100%;
	left: 0;
	right: 0;
	background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
	color: #856404;
	padding: 0.5rem 0.75rem;
	border-radius: 8px;
	font-size: 0.8rem;
	font-weight: 500;
	border: 1px solid #ffeaa7;
	border-top: none;
	z-index: 10;
	animation: slideDown 0.3s ease;
	margin-top: 0.25rem;
}

@keyframes slideDown {
	from {
		opacity: 0;
		transform: translateY(-10px);
	}
	to {
		opacity: 1;
		transform: translateY(0);
	}
}

textarea.input {
	line-height: 1.6;
	resize: vertical;
	min-height: 120px;
}

.btn {
	text-transform: uppercase;
	letter-spacing: 1px;
	font-size: 0.85rem;
	font-weight: 600;
	padding: 0.875rem 2.5rem;
	border-radius: 12px;
	transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
	background: linear-gradient(135deg, #212529 0%, #495057 100%);
	border: none #212529;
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

.display-5 {
	font-weight: 300;
	letter-spacing: -0.5px;
	color: #212529;
}

.text-muted {
	font-size: 0.95rem;
	color: #6c757d !important;
}

.text-dark {
	color: #212529 !important;
}

.spinner-border-sm {
	width: 1rem;
	height: 1rem;
}

@media (max-width: 768px) {
	.avatar-wrapper {
		width: 120px;
		height: 120px;
	}

	.display-5 {
		font-size: 2rem;
	}

	.input {
		padding: 0.75rem 1rem;
	}

	.btn {
		padding: 0.75rem 2rem;
		font-size: 0.8rem;
	}
}
</style>