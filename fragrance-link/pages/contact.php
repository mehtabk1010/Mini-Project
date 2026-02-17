<?php include 'includes/header.php'; ?>

<div class="row mb-5">
    <div class="col-md-12">
        <h1 class="text-center mb-4">Contact <span class="text-rose-gold">Us</span></h1>
        <p class="text-center mb-5">Get in touch with our team for any queries or support</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="luxury-form">
            <h4 class="mb-4">Send us a Message</h4>
            
            <form method="POST" action="index.php?page=query-submit" id="contactForm">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Your Name *</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email Address *</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Subject *</label>
                    <input type="text" class="form-control" name="subject" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Message *</label>
                    <textarea class="form-control" name="message" rows="5" required></textarea>
                </div>
                
                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="newsletter" name="newsletter" checked>
                        <label class="form-check-label" for="newsletter">
                            Subscribe to our newsletter for updates
                        </label>
                    </div>
                </div>
                
                <div class="g-recaptcha mb-3" data-sitekey="YOUR_RECAPTCHA_SITE_KEY"></div>
                
                <button type="submit" class="btn luxury-btn">
                    <i class="fas fa-paper-plane me-2"></i>Send Message
                </button>
            </form>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="luxury-form mb-4">
            <h4 class="mb-4">Contact Information</h4>
            
            <div class="contact-info mb-4">
                <div class="d-flex align-items-start mb-4">
                    <div class="contact-icon me-3">
                        <i class="fas fa-map-marker-alt fa-lg text-rose-gold"></i>
                    </div>
                    <div>
                        <h6>Our Office</h6>
                        <p class="small text-muted mb-0">
                            FragranceLink HQ<br>
                            Level 3, Business Tower<br>
                            Bandra Kurla Complex<br>
                            Mumbai - 400051
                        </p>
                    </div>
                </div>
                
                <div class="d-flex align-items-start mb-4">
                    <div class="contact-icon me-3">
                        <i class="fas fa-phone fa-lg text-rose-gold"></i>
                    </div>
                    <div>
                        <h6>Phone Number</h6>
                        <p class="small text-muted mb-0">
                            +91 98765 43210<br>
                            +91 98765 43211
                        </p>
                    </div>
                </div>
                
                <div class="d-flex align-items-start mb-4">
                    <div class="contact-icon me-3">
                        <i class="fas fa-envelope fa-lg text-rose-gold"></i>
                    </div>
                    <div>
                        <h6>Email Address</h6>
                        <p class="small text-muted mb-0">
                            hello@fragrancelink.com<br>
                            support@fragrancelink.com
                        </p>
                    </div>
                </div>
                
                <div class="d-flex align-items-start">
                    <div class="contact-icon me-3">
                        <i class="fas fa-clock fa-lg text-rose-gold"></i>
                    </div>
                    <div>
                        <h6>Business Hours</h6>
                        <p class="small text-muted mb-0">
                            Monday - Friday: 9 AM - 7 PM<br>
                            Saturday: 10 AM - 5 PM<br>
                            Sunday: Closed
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="luxury-form">
            <h4 class="mb-4">Quick Links</h4>
            
            <div class="list-group">
                <a href="index.php?page=faq" class="list-group-item list-group-item-action border-0 bg-transparent text-ivory">
                    <i class="fas fa-question-circle me-2 text-rose-gold"></i>
                    Frequently Asked Questions
                </a>
                <a href="#" class="list-group-item list-group-item-action border-0 bg-transparent text-ivory">
                    <i class="fas fa-shipping-fast me-2 text-rose-gold"></i>
                    Shipping & Delivery
                </a>
                <a href="#" class="list-group-item list-group-item-action border-0 bg-transparent text-ivory">
                    <i class="fas fa-exchange-alt me-2 text-rose-gold"></i>
                    Returns & Refunds
                </a>
                <a href="#" class="list-group-item list-group-item-action border-0 bg-transparent text-ivory">
                    <i class="fas fa-lock me-2 text-rose-gold"></i>
                    Privacy Policy
                </a>
                <a href="#" class="list-group-item list-group-item-action border-0 bg-transparent text-ivory">
                    <i class="fas fa-file-contract me-2 text-rose-gold"></i>
                    Terms of Service
                </a>
            </div>
        </div>
    </div>
</div>

<!-- FAQ Section -->
<div class="row mt-5">
    <div class="col-md-12">
        <div class="luxury-form">
            <h4 class="text-center mb-4">Frequently Asked <span class="text-rose-gold">Questions</span></h4>
            
            <div class="accordion" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            How do you verify stores?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Our team personally visits each store, checks available brands, verifies refill services, and updates information regularly. We only list stores that meet our quality standards.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            Are the decants original?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes, all decants are sourced from original, sealed bottles purchased from authorized distributors. We guarantee the authenticity of every product.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                            How long does delivery take?
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Delivery typically takes 2-3 business days within Mumbai. We process orders within 24 hours and provide tracking information.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                            Can I return or exchange decants?
                        </button>
                    </h2>
                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Due to hygiene reasons, we cannot accept returns on opened decants. However, if you receive a damaged or incorrect product, we'll replace it immediately.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                            How often is store information updated?
                        </button>
                    </h2>
                    <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            We update store information quarterly and whenever we receive user feedback about changes. You can also report outdated information through our contact form.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Google Maps -->
<div class="row mt-5">
    <div class="col-md-12">
        <div class="luxury-form">
            <h4 class="text-center mb-4">Find Our <span class="text-rose-gold">Office</span></h4>
            <div id="map" style="height: 400px; border-radius: 10px; overflow: hidden;"></div>
        </div>
    </div>
</div>

<script>
// Google Maps Integration
function initMap() {
    const location = { lat: 19.0760, lng: 72.8777 }; // Mumbai coordinates
    const map = new google.maps.Map(document.getElementById("map"), {
        zoom: 15,
        center: location,
        styles: [
            {
                "featureType": "all",
                "elementType": "geometry",
                "stylers": [{"color": "#0A0F1E"}]
            },
            {
                "featureType": "all",
                "elementType": "labels.text.fill",
                "stylers": [{"color": "#F5F0E6"}]
            }
        ]
    });
    
    const marker = new google.maps.Marker({
        position: location,
        map: map,
        title: "FragranceLink Office",
        icon: {
            url: "https://maps.google.com/mapfiles/ms/icons/red-dot.png"
        }
    });
    
    const infoWindow = new google.maps.InfoWindow({
        content: `
            <div style="color: #0A0F1E">
                <h5 style="color: #C9A87A; margin: 0 0 10px 0;">FragranceLink HQ</h5>
                <p style="margin: 0; color: #333">Bandra Kurla Complex<br>Mumbai - 400051</p>
                <p style="margin: 10px 0 0 0; color: #666"><i class="fas fa-phone"></i> +91 98765 43210</p>
            </div>
        `
    });
    
    marker.addListener("click", () => {
        infoWindow.open(map, marker);
    });
}

// Form validation
document.getElementById('contactForm').addEventListener('submit', function(e) {
    const name = this.querySelector('[name="name"]').value;
    const email = this.querySelector('[name="email"]').value;
    const subject = this.querySelector('[name="subject"]').value;
    const message = this.querySelector('[name="message"]').value;
    
    if (!name || !email || !subject || !message) {
        e.preventDefault();
        alert('Please fill in all required fields');
        return false;
    }
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        e.preventDefault();
        alert('Please enter a valid email address');
        return false;
    }
});

// Load Google Maps API
function loadGoogleMaps() {
    const script = document.createElement('script');
    script.src = `https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&callback=initMap`;
    script.async = true;
    script.defer = true;
    document.head.appendChild(script);
}

document.addEventListener('DOMContentLoaded', loadGoogleMaps);
</script>

<style>
.contact-icon {
    width: 40px;
    height: 40px;
    background: rgba(201, 168, 122, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.list-group-item {
    transition: all 0.3s ease;
}

.list-group-item:hover {
    background: rgba(201, 168, 122, 0.1);
    padding-left: 20px;
}

.accordion-item {
    background: transparent;
    border: 1px solid rgba(201, 168, 122, 0.2);
    margin-bottom: 10px;
    border-radius: 10px !important;
}

.accordion-button {
    background: rgba(201, 168, 122, 0.1);
    color: var(--ivory);
    border-radius: 10px !important;
}

.accordion-button:not(.collapsed) {
    background: rgba(201, 168, 122, 0.2);
    color: var(--rose-gold);
}

.accordion-button:focus {
    box-shadow: none;
    border-color: var(--rose-gold);
}

.accordion-body {
    background: rgba(0, 0, 0, 0.2);
    border-radius: 0 0 10px 10px;
}
</style>

<?php include 'includes/footer.php'; ?>