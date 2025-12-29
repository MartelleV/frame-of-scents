<template>
	<nav class="navbar navbar-expand-lg navbar-light">
		<div class="container">
			<router-link class="navbar-brand fw-light" to="/" aria-label="Home">
				<div class="logo-container">
					<div class="logo-wrapper">
						<svg class="logo-svg" viewBox="0 0 80 50" xmlns="http://www.w3.org/2000/svg">
							<!-- Frame border -->
							<rect x="8" y="8" width="64" height="34"
								  fill="none"
								  stroke="currentColor"
								  stroke-width="0.8"
								  stroke-dasharray="2,2"
								  opacity="0.3"/>

							<!-- Perfume bottle with atomizer -->
							<path d="M32 14 L48 14 L48 20 L46 20 L46 24 L52 24 L52 38 C52 40 50 42 48 42 L32 42 C30 42 28 40 28 38 L28 24 L34 24 L34 20 L32 20 Z"
								  fill="none"
								  stroke="currentColor"
								  stroke-width="1.2"
								  stroke-linecap="round"
								  stroke-linejoin="round"/>

							<!-- Atomizer pump -->
							<path d="M46 18 L50 16 L52 18"
								  fill="none"
								  stroke="currentColor"
								  stroke-width="1"
								  stroke-linecap="round"/>

							<!-- Spray pattern -->
							<g class="spray-mist">
								<circle cx="54" cy="16" r="0.8" fill="currentColor" opacity="0.6"/>
								<circle cx="58" cy="14" r="0.6" fill="currentColor" opacity="0.4"/>
								<circle cx="60" cy="18" r="0.5" fill="currentColor" opacity="0.3"/>
								<circle cx="56" cy="20" r="0.7" fill="currentColor" opacity="0.5"/>
								<circle cx="62" cy="22" r="0.4" fill="currentColor" opacity="0.25"/>
							</g>

							<!-- Flourishes -->
							<path d="M16 25 Q20 23 24 25"
								  fill="none"
								  stroke="currentColor"
								  stroke-width="0.8"
								  opacity="0.4"/>
							<path d="M56 32 Q60 30 64 32"
								  fill="none"
								  stroke="currentColor"
								  stroke-width="0.8"
								  opacity="0.4"/>

							<!-- Corner -->
							<circle cx="16" cy="16" r="1" fill="none" stroke="currentColor" stroke-width="0.6" opacity="0.3"/>
							<circle cx="64" cy="34" r="1" fill="none" stroke="currentColor" stroke-width="0.6" opacity="0.3"/>
						</svg>
					</div>
					<span class="logo-text">Frame of Scents</span>
				</div>
			</router-link>
			<button class="navbar-toggler custom-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false">
				<span class="toggler-line"></span>
				<span class="toggler-line"></span>
				<span class="toggler-line"></span>
			</button>
			<div class="collapse navbar-collapse" id="navbarNav">
				<ul class="navbar-nav ms-auto">
					<li class="nav-item">
						<router-link class="nav-link" to="/products" aria-label="Products">Products</router-link>
					</li>
					<li class="nav-item" v-if="isLoggedIn">
						<router-link class="nav-link" to="/cart" aria-label="Cart">Cart</router-link>
					</li>
					<li class="nav-item" v-if="isLoggedIn">
						<router-link class="nav-link" to="/orders" aria-label="Orders">Orders</router-link>
					</li>
					<li class="nav-item" v-if="isLoggedIn">
						<router-link class="nav-link" to="/profile" aria-label="Profile">Profile</router-link>
					</li>
					<li class="nav-item" v-if="!isLoggedIn">
						<router-link class="nav-link" to="/login" aria-label="Login">Login</router-link>
					</li>
					<li class="nav-item" v-if="!isLoggedIn">
						<router-link class="nav-link register-btn" to="/register" aria-label="Register">Register</router-link>
					</li>
					<li class="nav-item" v-if="isLoggedIn">
						<button class="nav-link btn logout-btn" @click="handleLogout" aria-label="Logout">Logout</button>
					</li>
				</ul>
			</div>
		</div>
	</nav>
</template>

<script>
import { mapState, mapActions } from 'vuex'

export default {
	name: 'NavbarComponent',
	computed: {
		...mapState(['user']),
		isLoggedIn() {
			return !!this.user;
		}
	},
	methods: {
		...mapActions(['logout']),
		async handleLogout() {
			try {
				await this.logout();
				this.$router.push('/login');
			} catch (error) {
				console.error('Logout failed:', error);
			}
		}
	}
}
</script>

<style scoped>
.navbar {
	background: rgba(255, 255, 255, 0.95);
	backdrop-filter: blur(10px);
	border-bottom: 1px solid rgba(0,0,0,0.05);
	padding: 1rem 0;
	transition: all 0.3s ease;
}

.navbar-brand {
	font-size: 1.5rem;
	letter-spacing: 2px;
	color: #2c3e50;
	transition: all 0.3s ease;
	text-decoration: none;
}

.navbar-brand:hover {
	color: #34495e;
	transform: translateY(-1px);
}

/* Logo container with hover effect */
.logo-container {
	position: relative;
	display: inline-flex;
	align-items: center;
	height: 50px;
	overflow: hidden;
}

.logo-wrapper {
	position: relative;
}

.logo-wrapper::before {
	content: '';
	position: absolute;
	top: -2px;
	left: -2px;
	right: -2px;
	bottom: -2px;
	border: 1px solid #2c3e50;
	border-radius: 8px;
	opacity: 0.6;
	transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.logo-svg {
	width: 200px;
	height: 50px;
	color: #2c3e50;
	transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
	opacity: 1;
	transform-origin: center;
}

.spray-mist {
	animation: mistFloat 3s ease-in-out infinite;
}

@keyframes mistFloat {
	0%, 100% { transform: translateY(0); opacity: 0.6; }
	50% { transform: translateY(-2px); opacity: 0.8; }
}

.logo-text {
	position: absolute;
	left: 50%;
	top: 50%;
	transform: translate(-50%, -50%) scale(0.8);
	opacity: 0;
	transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
	white-space: nowrap;
	font-size: 1.5rem;
	letter-spacing: 2px;
	color: #2c3e50;
	font-weight: 300;
}

.logo-text::after {
	content: '';
	position: absolute;
	bottom: -4px;
	left: 50%;
	width: 0;
	height: 1px;
	background: linear-gradient(90deg, transparent, #2c3e50, transparent);
	transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
	transform: translateX(-50%);
}

.navbar-brand:hover .logo-wrapper::before {
	opacity: 0;
	transform: scale(1.2);
	border-radius: 50px;
}

.navbar-brand:hover .logo-svg {
	opacity: 0;
	transform: scale(0.6) rotate(5deg);
}

.navbar-brand:hover .logo-text {
	opacity: 1;
	transform: translate(-50%, -50%) scale(1);
}

.navbar-brand:hover .logo-text::after {
	width: 100%;
}

/* Custom mobile toggle */
.custom-toggler {
	border: none;
	background: none;
	padding: 0.5rem;
	display: flex;
	flex-direction: column;
	gap: 4px;
	transition: all 0.3s ease;
}

.toggler-line {
	width: 25px;
	height: 2px;
	background: #2c3e50;
	transition: all 0.3s ease;
	transform-origin: center;
}

.custom-toggler:hover .toggler-line {
	background: #34495e;
}

.custom-toggler[aria-expanded="true"] .toggler-line:nth-child(1) {
	transform: rotate(45deg) translate(6px, 6px);
}

.custom-toggler[aria-expanded="true"] .toggler-line:nth-child(2) {
	opacity: 0;
}

.custom-toggler[aria-expanded="true"] .toggler-line:nth-child(3) {
	transform: rotate(-45deg) translate(6px, -6px);
}

.nav-link {
	text-transform: uppercase;
	letter-spacing: 1px;
	font-size: 0.85rem;
	padding: 0.5rem 1rem !important;
	margin: 0 0.25rem;
	border-radius: 25px;
	transition: all 0.3s ease;
	color: #2c3e50 !important;
	position: relative;
	overflow: hidden;
}

.nav-link::before {
	content: '';
	position: absolute;
	top: 0;
	left: -100%;
	width: 100%;
	height: 100%;
	background: linear-gradient(90deg, transparent, rgba(52, 73, 94, 0.1), transparent);
	transition: left 0.5s ease;
}

.nav-link:hover {
	color: #34495e !important;
	background: rgba(52, 73, 94, 0.08);
	transform: translateY(-1px);
}

.nav-link:hover::before {
	left: 100%;
}

.nav-link.router-link-active:not(.register-btn) {
	background: rgba(52, 73, 94, 0.15);
	color: #2c3e50 !important;
	font-weight: 500;
}

.register-btn {
	background: linear-gradient(135deg, #2e2e3b, #131313) !important;
	color: white !important;
	font-weight: 500;
	box-shadow: 0 2px 10px rgba(52, 152, 219, 0.3);
}

.register-btn:hover {
	background: linear-gradient(135deg, #2e2e3b, #131313) !important;
	color: white !important;
	transform: translateY(-2px);
	box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
}

.logout-btn {
	border: none;
	background: none;
	color: #e74c3c !important;
	font-weight: 500;
}

.logout-btn:hover {
	background: rgba(231, 76, 60, 0.1);
	color: #c0392b !important;
}

/* Mobile dropdown styling */
@media (max-width: 991.98px) {
	/* Disable hover effect */
	.navbar-brand:hover .logo-wrapper::before,
	.navbar-brand:hover .logo-svg,
	.navbar-brand:hover .logo-text,
	.navbar-brand:hover .logo-text::after {
		all: unset;
	}

	/* Hide text by default */
	.logo-text {
		display: none;
	}

	.navbar-collapse {
		margin-top: 1rem;
		background: rgba(255, 255, 255, 0.98);
		border-radius: 15px;
		padding: 1rem;
		box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
		backdrop-filter: blur(15px);
		border: 1px solid rgba(0, 0, 0, 0.05);
	}

	.navbar-nav {
		gap: 0.5rem;
	}

	.nav-link {
		text-align: center;
		margin: 0.25rem 0;
		padding: 0.75rem 1rem !important;
	}

	.register-btn {
		margin-top: 0.5rem;
	}
}

/* Hover effects for desktop */
@media (min-width: 992px) {
	.navbar-nav {
		align-items: center;
	}
}
</style>