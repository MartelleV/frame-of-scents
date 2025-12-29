<template>
    <div class="home-container py-5" role="main" aria-label="Homepage">
        <div class="container">
            <div class="text-center mb-5" aria-labelledby="home-heading">
                <h1 id="home-heading" class="display-3 fw-light mb-4">Welcome to Frame of Scents</h1>
                <p class="lead text-muted mb-5">Discover our exquisite collection of luxury fragrances.</p>
                <div class="row justify-content-center">
                    <div class="col-md-4">
                        <router-link to="/products" class="btn btn-outline-dark btn-lg px-5 py-3" aria-label="Explore collection">
                            Explore Collection
                        </router-link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'Home'
}
</script>

<style scoped>
.home-container {
	height: 100vh;
	display: flex;
	align-items: center;
	background-image: url("../assets/background.jpg");

	background-size: cover;
	background-repeat: no-repeat;
}

.btn-outline-dark {
    border-width: 2px;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.btn-outline-dark:hover {
    background-color: #000;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
</style>