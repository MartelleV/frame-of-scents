<template>
	<footer class="footer py-5 mt-auto" aria-label="Footer">
		<div class="container">
			<div class="row g-4">
				<div class="col-md-6 col-lg-3 col-xl-3">
					<div class="brand-section">
						<h5 class="brand-name mb-3" role="heading" aria-level="5">Frame of Scents</h5>
						<p class="brand-description">
							Discover the art of luxury fragrance. Our curated collection brings you the finest scents from around the world.
						</p>
					</div>
				</div>

				<div class="col-md-6 col-lg-3 col-xl-3">
					<div class="footer-section">
						<h6 class="footer-heading" role="heading" aria-level="6">Shop</h6>
						<ul class="footer-links">
							<li>
								<router-link to="/products">All Products</router-link>
							</li>
						</ul>
					</div>
				</div>

				<div class="col-md-6 col-lg-3 col-xl-3">
					<div class="footer-section">
						<h6 class="footer-heading" role="heading" aria-level="6">Contact Me</h6>
						<ul class="footer-contact">
							<li>
								<i class="fas fa-envelope me-2"></i>
								<a href="mailto:vuphanhoangan2005@gmail.com" aria-label="Email">vuphanhoangan2005@gmail.com</a>
							</li>
							<li>
								<i class="fas fa-phone me-2"></i>
								<a href="tel:+84912317599" aria-label="Phone">+84 912 317 599</a>
							</li>
							<li aria-label="Location">
								<i class="fas fa-map-marker-alt me-2"></i>
								Hanoi, Vietnam
							</li>
						</ul>
					</div>
				</div>

				<div class="col-md-6 col-lg-3 col-xl-3">
					<div class="footer-section">
						<h6 class="footer-heading" role="heading" aria-level="6">Follow Me</h6>
						<div class="social-links">
							<a href="https://github.com/MartelleV" target="_blank" class="social-link" aria-label="GitHub profile">
								<i class="fab fa-github"></i>
							</a>
							<a href="https://linkedin.com/in/phan-hoang-an-vu-475b1b312" target="_blank" class="social-link" aria-label="LinkedIn profile">
								<i class="fab fa-linkedin"></i>
							</a>
							<a href="https://facebook.com/zayneverlyn" target="_blank" class="social-link" aria-label="Facebook profile">
								<i class="fab fa-facebook"></i>
							</a>
						</div>
					</div>
				</div>
			</div>

			<div class="footer-bottom">
				<div class="copyright">
					© {{ new Date().getFullYear() }} Frame of Scents - developed by MartelleV. All rights reserved.
				</div>
			</div>
		</div>
	</footer>
</template>

<script>
export default {
	name: 'FooterComponent'
}
</script>

<style scoped>
.footer {
	background: #f8f9fa;
	border-top: 1px solid rgba(0,0,0,0.05);
	font-size: 0.95rem;
}

.brand-name {
	font-weight: 300;
	letter-spacing: 1px;
	margin-bottom: 1rem;
}

.brand-description {
	color: #6c757d;
	line-height: 1.6;
}

.footer-heading {
	font-size: 0.85rem;
	letter-spacing: 2px;
	text-transform: uppercase;
	margin-bottom: 1.5rem;
	color: #212529;
}

.footer-links, .footer-contact {
	list-style: none;
	padding: 0;
	margin: 0;
}

.footer-links li, .footer-contact li {
	margin-bottom: 0.75rem;
}

.footer-links a, .footer-contact a {
	color: #6c757d;
	text-decoration: none;
	transition: color 0.3s ease;
}

.footer-links a:hover, .footer-contact a:hover {
	color: #212529;
}

.footer-contact li {
	display: flex;
	align-items: center;
	color: #6c757d;
}

.footer-contact i {
	width: 20px;
	color: #212529;
}

.social-links {
	display: flex;
	gap: 1.5rem;
}

.social-link {
	display: flex;
	align-items: center;
	justify-content: center;
	width: 40px;
	height: 40px;
	border-radius: 50%;
	background: #fff;
	color: #212529;
	transition: all 0.3s ease;
	box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.social-link:hover {
	transform: translateY(-3px);
	box-shadow: 0 4px 6px rgba(0,0,0,0.1);
	background: #212529;
	color: #fff;
}

.social-link i {
	font-size: 1.2rem;
}

.footer-bottom {
	margin-top: 3rem;
	padding-top: 2rem;
	border-top: 1px solid rgba(0,0,0,0.05);
	text-align: center;
}

.copyright {
	color: #6c757d;
	font-size: 0.9rem;
}

@media (min-width: 990px) and (max-width: 1200px) {
    .footer-section {
        text-align: center;
    }

    .footer-contact li {
        justify-content: center;
    }

    .brand-section {
        text-align: center;
    }

    .social-links {
        justify-content: center;
        gap: 1rem;
    }
}
</style>
