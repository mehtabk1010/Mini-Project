    </main>
    
    <!-- Luxury Footer -->
    <footer class="luxury-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-5" data-aos="fade-up">
                    <h5 class="mb-4">
                        <i class="fas fa-gem me-2"></i>FragranceLink
                    </h5>
                    <p class="text-light opacity-75 mb-4">
                        Your premium guide to perfume stores, refill stations, and 5ml decants across Mumbai.
                        Experience luxury scents when online delivery fails.
                    </p>
                    <div class="social-icons">
                        <a href="#" class="social-icon" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-icon" title="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="#" class="social-icon" title="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-6 mb-5" data-aos="fade-up" data-aos-delay="100">
                    <h5 class="mb-4">Shop</h5>
                    <ul class="footer-links">
                        <li><a href="index.php?page=decants">Decants</a></li>
                        <li><a href="index.php?page=brands">Brands</a></li>
                        <li><a href="index.php?page=refill">Refill Stations</a></li>
                        <li><a href="index.php?page=finder">Store Finder</a></li>
                        <li><a href="index.php?page=contact">Bulk Orders</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-6 mb-5" data-aos="fade-up" data-aos-delay="200">
                    <h5 class="mb-4">Information</h5>
                    <ul class="footer-links">
                        <li><a href="index.php?page=about">About Us</a></li>
                        <li><a href="index.php?page=contact">Contact</a></li>
                        <li><a href="#">FAQs</a></li>
                        <li><a href="#">Shipping Policy</a></li>
                        <li><a href="#">Return Policy</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-4 mb-5" data-aos="fade-up" data-aos-delay="300">
                    <h5 class="mb-4">Newsletter</h5>
                    <p class="text-light opacity-75 mb-3">
                        Subscribe for exclusive offers, new arrivals, and fragrance tips
                    </p>
                    <form class="newsletter-form">
                        <div class="input-group mb-3">
                            <input type="email" class="form-control" placeholder="Your email address">
                            <button class="btn luxury-btn" type="submit">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="newsletterConsent">
                            <label class="form-check-label small" for="newsletterConsent">
                                I agree to receive marketing emails
                            </label>
                        </div>
                    </form>
                    
                    <div class="mt-4">
                        <h6 class="mb-3">Payment Methods</h6>
                        <div class="payment-methods">
                            <i class="fab fa-cc-visa fa-2x me-2"></i>
                            <i class="fab fa-cc-mastercard fa-2x me-2"></i>
                            <i class="fab fa-cc-amex fa-2x me-2"></i>
                            <i class="fab fa-cc-paypal fa-2x me-2"></i>
                            <i class="fas fa-university fa-2x me-2"></i>
                            <i class="fas fa-qrcode fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <hr class="bg-light opacity-25 my-5">
            
            <div class="row">
                <div class="col-md-6" data-aos="fade-up">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> FragranceLink. All rights reserved.</p>
                    <p class="small text-light opacity-75 mt-2">
                        <i class="fas fa-map-marker-alt me-1"></i> Mumbai, India
                    </p>
                </div>
                <div class="col-md-6 text-md-end" data-aos="fade-up">
                    <a href="#" class="text-light opacity-75 me-3">Privacy Policy</a>
                    <a href="#" class="text-light opacity-75 me-3">Terms of Service</a>
                    <a href="#" class="text-light opacity-75">Cookie Policy</a>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Back to Top Button -->
    <button id="backToTop" class="btn luxury-btn back-to-top">
        <i class="fas fa-chevron-up"></i>
    </button>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animations -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="assets/js/script.js"></script>
    
    <!-- Google reCAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    
    <script>
    // Initialize AOS
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });
    
    // Back to Top Button
    const backToTop = document.getElementById('backToTop');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            backToTop.style.display = 'block';
        } else {
            backToTop.style.display = 'none';
        }
    });
    
    backToTop.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    // Newsletter Form
    document.querySelector('.newsletter-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const email = this.querySelector('input[type="email"]').value;
        const consent = this.querySelector('#newsletterConsent').checked;
        
        if (!consent) {
            alert('Please agree to receive marketing emails');
            return;
        }
        
        if (email) {
            // AJAX call to subscribe
            fetch('subscribe_newsletter.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'email=' + encodeURIComponent(email)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Thank you for subscribing!');
                    this.reset();
                } else {
                    alert('Subscription failed. Please try again.');
                }
            });
        }
    });
    
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.luxury-navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    </script>
    
    <style>
    .back-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        display: none;
        z-index: 1000;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .payment-methods i {
        color: rgba(255, 255, 255, 0.6);
        transition: color 0.3s ease;
    }
    
    .payment-methods i:hover {
        color: var(--rose-gold);
    }
    
    .newsletter-form .form-control {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(201, 168, 122, 0.2);
        color: var(--ivory);
    }
    
    .newsletter-form .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(201, 168, 122, 0.25);
        border-color: var(--rose-gold);
    }
    </style>
</body>
</html>