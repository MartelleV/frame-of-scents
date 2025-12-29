<template>
    <div class="auth-container py-3 py-md-5" role="main" aria-label="Login page">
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
                            <h1 class="text-center mb-3 mb-md-4 fw-light">Welcome Back</h1>
                            <form @submit.prevent="onLogin" novalidate>
                                <!-- Username Field -->
                                <div class="mb-3 mb-md-4">
                                    <label for="username" class="form-label small text-uppercase">Username</label>
                                    <input
                                            v-model="username"
                                            type="text"
                                            class="form-control form-control-lg"
                                            :class="{ 'is-invalid': usernameError, 'is-valid': username && !usernameError }"
                                            id="username"
                                            aria-label="Username input"
                                            v-focus
                                            @blur="validateUsername"
                                            @input="validateUsername"
                                            placeholder="Enter your username"
                                    >
                                    <div v-if="usernameError" class="invalid-feedback">
                                        {{ usernameError }}
                                    </div>
                                    <div v-else-if="username && !usernameError" class="valid-feedback">
                                        Username entered!
                                    </div>
                                </div>

                                <!-- Password Field -->
                                <div class="mb-3 mb-md-4">
                                    <label for="password" class="form-label small text-uppercase">Password</label>
                                    <div class="password-input-wrapper">
                                        <input
                                                v-model="password"
                                                :type="showPassword ? 'text' : 'password'"
                                                class="form-control form-control-lg"
                                                :class="{ 'is-invalid': passwordError, 'is-valid': password && !passwordError, 'has-validation': passwordError || (password && !passwordError) }"
                                                id="password"
                                                aria-label="Password input"
                                                @blur="validatePassword"
                                                @input="validatePassword"
                                                placeholder="Enter your password"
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
                                        Password entered!
                                    </div>
                                </div>

                                <button
                                        type="submit"
                                        class="btn btn-dark w-100 text-uppercase py-2 py-md-3"
                                        :disabled="!isFormValid || isSubmitting"
                                        aria-label="Login button"
                                >
                                    <span v-if="isSubmitting">
                                        <i class="fas fa-spinner fa-spin me-2"></i>
                                        Signing In...
                                    </span>
                                    <span v-else>
                                        Login
                                    </span>
                                </button>

                                <p class="text-center mt-3 mt-md-4 mb-0">
                                    <router-link to="/register" class="text-muted text-decoration-none" aria-label="Navigate to register page">
                                        Don't have an account? Sign up.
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
import { mapActions } from 'vuex'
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
            showPassword: false,
            isSubmitting: false,
            showToast: false,
            toastMessage: '',
            toastType: 'info',
            // Error states
            usernameError: '',
            passwordError: ''
        }
    },
    directives: {
        focus
    },
    computed: {
        isFormValid() {
            return this.username &&
                this.password &&
                !this.usernameError &&
                !this.passwordError
        }
    },
    methods: {
        ...mapActions(['login']),

        async onLogin() {
            // Validate all fields before submission
            this.validateUsername()
            this.validatePassword()

            if (!this.isFormValid) {
                this.showNotification('Please fix all validation errors before submitting.', 'error')
                return
            }

            this.isSubmitting = true

            try {
                await this.login({
                    username: this.username,
                    password: this.password
                })

                this.showNotification('Glad to have you back, ' + this.username + '!', 'success')

                // Small delay to show success message before redirect
                setTimeout(() => {
                    this.$router.push('/profile')
                }, 1500)

            } catch (error) {
                let errorMessage = 'Login failed. Please try again.'

                if (error.response && error.response.data && error.response.data.message) {
                    errorMessage = error.response.data.message
                } else if (error.response && error.response.status === 401) {
                    errorMessage = 'Invalid username or password. Please check your credentials.'
                } else if (error.response && error.response.status >= 500) {
                    errorMessage = 'Server error. Please try again later.'
                }

                this.showNotification(errorMessage, 'error')
            } finally {
                this.isSubmitting = false
            }
        },

        validateUsername() {
            const username = this.username.trim()

            if (!username) {
                this.usernameError = 'Username is required'
            } else {
                this.usernameError = ''
            }
        },

        validatePassword() {
            const password = this.password

            if (!password) {
                this.passwordError = 'Password is required'
            } else {
                this.passwordError = ''
            }
        },

        showNotification(message, type = 'info') {
            this.toastMessage = message
            this.toastType = type
            this.showToast = true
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

    .form-control.has-validation {
        padding-right: calc(2.2em + 0.5rem);
    }

    .btn-password-toggle.with-validation {
        right: 35px;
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

    .form-control.has-validation {
        padding-right: calc(2.4em + 0.6rem);
    }

    .card-body {
        padding: 2rem !important;
    }
}

@media (min-width: 768px) {
    .form-control {
        padding: 0.8rem 1rem;
    }

    .form-control.has-validation {
        padding-right: calc(2.5em + 0.75rem);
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
        max-width: 450px;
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