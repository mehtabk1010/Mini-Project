<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section text-center">
    <div class="container" data-aos="fade-up">
        <h1 class="hero-title">Discover Luxury Fragrances in <span class="text-rose-gold">Mumbai</span></h1>
        <p class="hero-subtitle">
            Your exclusive gateway to premium Arabian perfumes, store locator, refill stations, 
            and 5ml decants. Experience luxury scents when online delivery fails.
        </p>
        <div class="mt-5">
            <a href="index.php?page=finder" class="btn luxury-btn me-3">
                <i class="fas fa-map-marker-alt me-2"></i>Find Stores
            </a>
            <a href="index.php?page=decants" class="btn luxury-btn">
                <i class="fas fa-vial me-2"></i>Shop Decants
            </a>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card" data-aos="fade-up">
                <div class="stat-number">50+</div>
                <p class="text-muted">Verified Stores</p>
            </div>
            <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-number">35+</div>
                <p class="text-muted">Refill Stations</p>
            </div>
            <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-number">120+</div>
                <p class="text-muted">Luxury Brands</p>
            </div>
            <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-number">5K+</div>
                <p class="text-muted">Happy Customers</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Decants -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5" data-aos="fade-up">Featured <span class="text-rose-gold">Decants</span></h2>
        <div class="decants-grid">
            <?php
            $featured_decants = getFeaturedDecants(4);
            foreach ($featured_decants as $decant):
            ?>
            <div class="decant-card" data-aos="fade-up">
                <img src="assets/images/decants/<?php echo $decant['image']; ?>" 
                     alt="<?php echo $decant['name']; ?>" 
                     class="decant-image">
                <div class="decant-info">
                    <div class="decant-brand"><?php echo $decant['brand']; ?></div>
                    <h5 class="decant-name"><?php echo $decant['name']; ?></h5>
                    <div class="rating mb-2">
                        <?php for($i=1; $i<=5; $i++): ?>
                            <i class="fas fa-star <?php echo $i <= $decant['rating'] ? 'text-warning' : 'text-secondary'; ?>"></i>
                        <?php endfor; ?>
                        <small class="ms-2">(<?php echo $decant['rating']; ?>)</small>
                    </div>
                    <div class="decant-price">₹<?php echo $decant['price']; ?></div>
                    <form action="index.php?page=cart" method="POST" class="mt-3">
                        <input type="hidden" name="decant_id" value="<?php echo $decant['id']; ?>">
                        <input type="hidden" name="action" value="add">
                        <button type="submit" class="btn luxury-btn w-100">
                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="index.php?page=decants" class="btn luxury-btn btn-lg">
                View All Decants <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Mumbai Coverage -->
<section class="py-5" style="background: rgba(74, 30, 90, 0.1);">
    <div class="container">
        <h2 class="text-center mb-5" data-aos="fade-up">Covering <span class="text-rose-gold">All Mumbai</span></h2>
        <div class="row">
            <?php
            $areas = getStoreAreas();
            $chunked_areas = array_chunk($areas, ceil(count($areas)/3));
            foreach($chunked_areas as $area_chunk):
            ?>
            <div class="col-md-4" data-aos="fade-up">
                <ul class="list-unstyled">
                    <?php foreach($area_chunk as $area): ?>
                    <li class="mb-3">
                        <a href="index.php?page=finder&area=<?php echo urlencode($area); ?>" 
                           class="text-decoration-none text-ivory d-flex align-items-center">
                            <i class="fas fa-map-pin text-rose-gold me-3"></i>
                            <span><?php echo $area; ?></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>