<template>
    <div class="auth-container py-3 py-md-5" role="main" aria-label="Register Page">
        <toast-notification
                :show="showToast"
                :message="toastMessage"
                :type="toastType"
                @close="showToast = false"
        />
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-3 p-sm-4 p-md-5">
                            <h1 class="text-center fw-light mb-3 mb-md-4">Create Account</h1>
                            <form @submit.prevent="register" novalidate>
                                <!-- Username Field -->
                                <div class="mb-3 mb-md-4">
                                    <label for="username" class="form-label small text-uppercase">Username</label>
                                    <!-- v-focus to auto focus on this username input field -->
                                    <input
                                            v-model="username"
                                            type="text"
                                            class="form-control"
                                            :class="{ 'is-invalid': usernameError, 'is-valid': username && !usernameError }"
                                            id="username"
                                            v-focus
                                            @blur="validateUsername"
                                            @input="validateUsername"
                                            placeholder="e.g. king_james or king.james"
                                            aria-label="Username input"
                                    >
                                    <div v-if="usernameError" class="invalid-feedback">
                                        {{ usernameError }}
                                    </div>
                                    <div v-else-if="username && !usernameError" class="valid-feedback">
                                        Username looks good!
                                    </div>
                                </div>

                                <!-- Full Name Field -->
                                <div class="mb-3 mb-md-4">
                                    <label for="name" class="form-label small text-uppercase">Full Name</label>
                                    <input
                                            v-model="name"
                                            type="text"
                                            class="form-control"
                                            :class="{ 'is-invalid': nameError, 'is-valid': name && !nameError }"
                                            id="name"
                                            @blur="validateName"
                                            @input="validateName"
                                            placeholder="e.g. LeBron James"
                                            aria-label="Full name input"
                                    >
                                    <div v-if="nameError" class="invalid-feedback">
                                        {{ nameError }}
                                    </div>
                                    <div v-else-if="name && !nameError" class="valid-feedback">
                                        Name looks good!
                                    </div>
                                </div>

                                <!-- Email Field -->
                                <div class="mb-3 mb-md-4">
                                    <label for="email" class="form-label small text-uppercase">Email</label>
                                    <input
                                            v-model="email"
                                            type="email"
                                            class="form-control"
                                            :class="{ 'is-invalid': emailError, 'is-valid': email && !emailError }"
                                            id="email"
                                            @blur="validateEmail"
                                            @input="validateEmail"
                                            placeholder="king.james@goat.com"
                                            aria-label="Email input"
                                    >
                                    <div v-if="emailError" class="invalid-feedback">
                                        {{ emailError }}
                                    </div>
                                    <div v-else-if="email && !emailError" class="valid-feedback">
                                        Email looks valid!
                                    </div>
                                </div>

                                <!-- Password Field -->
                                <div class="mb-3 mb-md-4">
                                    <label for="password" class="form-label small text-uppercase">Password</label>
                                    <div class="password-input-wrapper">
                                        <input
                                                v-model="password"
                                                :type="showPassword ? 'text' : 'password'"
                                                class="form-control pe-5"
                                                :class="{ 'is-invalid': passwordError, 'is-valid': password && !passwordError, 'has-validation': passwordError || (password && !passwordError) }"
                                                id="password"
                                                maxlength="20"
                                                @blur="validatePassword"
                                                @input="validatePassword"
                                                @paste="limitPasteLength"
                                                placeholder="Enter a strong password..."
                                                aria-label="Password input"
                                        >
                                        <button
                                                type="button"
                                                class="btn-password-toggle"
                                                :class="{ 'with-validation': passwordError || (password && !passwordError) }"
                                                @click="showPassword = !showPassword"
                                                tabindex="-1"
                                                aria-label="Toggle password visibility"
                                        >
                                            <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                                        </button>
                                    </div>
                                    <div v-if="passwordError" class="invalid-feedback">
                                        {{ passwordError }}
                                    </div>
                                    <div v-else-if="password && !passwordError" class="valid-feedback">
                                        Strong password!
                                    </div>
                                    <div class="password-requirements mt-2">
                                        <small class="text-muted">
                                            Password must be 10–20 characters long and include uppercase, lowercase, number, and special symbol (@ / - # $)
                                        </small>
                                    </div>
                                </div>

                                <!-- Address Field -->
                                <div class="mb-3 mb-md-4">
                                    <label for="address" class="form-label small text-uppercase">Address</label>
                                    <textarea
                                            v-model="address"
                                            class="form-control"
                                            :class="{ 'is-invalid': addressError, 'is-valid': address && !addressError }"
                                            id="address"
                                            @input="validateAddress"
                                            @blur="validateAddress"
                                            rows="3"
                                            placeholder="e.g. 12A Los Angeles, California, USA"
                                            aria-label="Address input"
                                    ></textarea>
                                    <div v-if="addressError" class="invalid-feedback">
                                        {{ addressError }}
                                    </div>
                                    <div v-else-if="address && !addressError" class="valid-feedback">
                                        Address looks complete!
                                    </div>
                                </div>

                                <button
                                        type="submit"
                                        class="btn btn-dark w-100 text-uppercase py-2 py-md-3"
                                        :disabled="!isFormValid || isSubmitting"
                                        aria-label="Create Account"
                                >
                                    <span v-if="isSubmitting">
                                        <i class="fas fa-spinner fa-spin me-2"></i>
                                        Creating Account...
                                    </span>
                                    <span v-else>
                                        Create Account
                                    </span>
                                </button>

                                <p class="text-center mt-3 mt-md-4 mb-0">
                                    <router-link to="/login" class="text-muted text-decoration-none" aria-label="Navigate to Login">
                                        Already have an account? Sign in!
                                    </router-link>
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios'
import focus from '../directives/focus'
import ToastNotification from '../components/ToastNotification.vue'

export default {
    components: {
        ToastNotification
    },
    data() {
        return {
            username: '',
            password: '',
            name: '',
            email: '',
            address: '',
            showToast: false,
            showPassword: false,
            isSubmitting: false,
            toastMessage: '',
            toastType: 'info',
            // Error
            usernameError: '',
            passwordError: '',
            nameError: '',
            emailError: '',
            addressError: ''
        }
    },
    directives: {
        focus
    },
    computed: {
        isFormValid() {
            return this.username &&
                this.password &&
                this.name &&
                this.email &&
                this.address &&
                !this.usernameError &&
                !this.passwordError &&
                !this.nameError &&
                !this.emailError &&
                !this.addressError
        }
    },
    methods: {
        async register() {
            // Validate all fields before submission
            this.validateUsername()
            this.validatePassword()
            this.validateName()
            this.validateEmail()
            this.validateAddress()

            if (!this.isFormValid) {
                this.showToastMessage('Please fix all errors before submitting.', 'error')
                return
            }

            this.isSubmitting = true

            try {
                await axios.post('/api/users', {
                    username: this.username,
                    password: this.password,
                    name: this.name,
                    email: this.email,
                    address: this.address
                })

                this.showToastMessage('Account created successfully! Redirecting to login...', 'success')

                // Delay redirect to show success message
                setTimeout(() => {
                    this.$router.push('/login')
                }, 2000)

            } catch (error) {
                let errorMessage = 'Registration failed. Please try again.'

                if (error.response && error.response.data && error.response.data.message) {
                    errorMessage = error.response.data.message
                } else if (error.response && error.response.status === 409) {
                    errorMessage = 'Username or email already exists. Please choose different ones.'
                } else if (error.response && error.response.status >= 500) {
                    errorMessage = 'Server error. Please try again later.'
                }

                this.showToastMessage(errorMessage, 'error')
            } finally {
                this.isSubmitting = false
            }
        },

        validateUsername() {
            const username = this.username.trim()

            if (!username) {
                this.usernameError = 'Username is required'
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

        validatePassword() {
            const password = this.password

            if (!password) {
                this.passwordError = 'Password is required'
            } else if (password.length < 10 || password.length > 20) {
                this.passwordError = 'Password must be between 10 and 20 characters long'
            } else if (!/[@\/\-#$]/.test(password)) {
                this.passwordError = 'Password must contain at least one special symbol (@, /, -, #, $)'
            } else if (!/[A-Z]/.test(password)) {
                this.passwordError = 'Password must contain at least one uppercase letter'
            } else if (!/[a-z]/.test(password)) {
                this.passwordError = 'Password must contain at least one lowercase letter'
            } else if (!/[0-9]/.test(password)) {
                this.passwordError = 'Password must contain at least one number'
            } else if (/\s/.test(password)) {
                this.passwordError = 'Password cannot contain spaces or tabs'
            } else {
                this.passwordError = ''
            }
        },

        validateName() {
            const name = this.name.trim()

            if (!name) {
                this.nameError = 'Full name is required'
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
            const email = this.email.trim()
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/

            if (!email) {
                this.emailError = 'Email address is required'
            } else if (!emailRegex.test(email)) {
                this.emailError = 'Please enter a valid email address'
            } else {
                this.emailError = ''
            }
        },

        validateAddress() {
            const address = this.address.trim()

            if (!address) {
                this.addressError = 'Address is required'
            } else if (address.length < 20) {
                this.addressError = 'Please provide a more detailed address (at least 20 characters)'
            } else if (!address.includes(',')) {
                this.addressError = 'Please include street, city, and other details separated by commas'
            } else {
                this.addressError = ''
            }
        },

        showToastMessage(message, type = 'info') {
            this.toastMessage = message
            this.toastType = type
            this.showToast = true
        },

        // Block pasted values with more than 20 characters in the password field
        limitPasteLength(event) {
            const pastedText = (event.clipboardData || window.clipboardData).getData('text')
            if (pastedText.length + this.password.length > 20) {
                event.preventDefault()
            }
        }
    }
}
</script>

<style scoped>
.auth-container {
    min-height: 80vh;
    display: flex;
    align-items: center;
    background: linear-gradient(135deg, #fafbfc 0%, #f8f9fa 100%);
}

.card {
    background: #fff;
    transition: all 0.3s ease;
    border-radius: 12px;
    overflow: hidden;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
}

.form-label {
    font-size: 0.9rem;
    letter-spacing: 1.5px;
    margin-bottom: 0.5rem;
    color: #495057;
    text-transform: uppercase;
    font-weight: 600;
}

.form-control {
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 0.75rem 1rem;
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

/* Validation states with spacing for password toggle */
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
/* Password input wrapper for positioning */
.password-input-wrapper {
    position: relative;
}
/* Password toggle button positioning */
.btn-password-toggle {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #6c757d;
    padding: 0.25rem;
    cursor: pointer;
    transition: color 0.3s ease;
    z-index: 3;
}
/* When validation icons are present, move password toggle further left */
.btn-password-toggle.with-validation {
    right: 40px;
}
.btn-password-toggle:hover {
    color: #495057;
}
/* Adjust padding for password field when it has validation states */
.form-control.has-validation {
    padding-right: calc(2.5em + 0.75rem);
}

textarea.form-control {
    min-height: 100px;
    line-height: 1.6;
    resize: none;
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

.password-requirements {
    font-size: 0.8rem;
}

.btn {
    text-transform: uppercase;
    letter-spacing: 2px;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s ease;
    background: linear-gradient(135deg, #212529 0%, #495057 100%);
    border-radius: 8px;
    border: none;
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

a {
    transition: all 0.3s ease;
}

a:hover {
    color: #212529 !important;
    text-decoration: underline !important;
}

/* Mobile responsiveness */
@media (max-width: 575.98px) {
    .auth-container {
        min-height: 100vh;
        padding: 1rem 0;
    }

    .card-body {
        padding: 1.5rem !important;
    }

    .form-label {
        font-size: 0.8rem;
        letter-spacing: 1px;
    }

    .form-control {
        font-size: 0.9rem;
        padding: 0.6rem 0.8rem;
    }

    h1 {
        font-size: 1.5rem;
    }

    .btn {
        font-size: 0.8rem;
        letter-spacing: 1px;
    }
}

@media (min-width: 576px) and (max-width: 767.98px) {
    .form-control {
        padding: 0.7rem 0.9rem;
    }

    .card-body {
        padding: 2rem !important;
    }
}

@media (min-width: 768px) {
    .form-control {
        padding: 0.8rem 1rem;
    }

    textarea.form-control {
        min-height: 120px;
    }
}

@media (min-width: 992px) {
    .auth-container {
        min-height: 85vh;
    }

    .card-body {
        padding: 3rem !important;
    }
}

@media (min-width: 1200px) {
    .card {
        max-width: 500px;
        margin: 0 auto;
    }
}

/* Print styles */
@media print {
    .auth-container {
        background: white !important;
        min-height: auto;
    }

    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }

    .btn {
        background: #333 !important;
        color: white !important;
    }
}
</style>