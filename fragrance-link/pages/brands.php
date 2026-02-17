<?php 
include 'includes/header.php';

// Get all brands
$brands = getAllBrands();
?>

<div class="row mb-5">
    <div class="col-md-12">
        <h1 class="text-center mb-4">Premium <span class="text-rose-gold">Brands</span></h1>
        <p class="text-center mb-5">Discover luxury Arabian perfume brands available in Mumbai</p>
    </div>
</div>

<!-- Featured Brands -->
<div class="row mb-5">
    <div class="col-md-12">
        <h3 class="mb-4">Featured <span class="text-rose-gold">Brands</span></h3>
        <div class="row">
            <?php 
            $featured_brands = array_filter($brands, function($brand) {
                return $brand['featured'] == true;
            });
            
            foreach($featured_brands as $brand):
            ?>
            <div class="col-md-3 mb-4" data-aos="fade-up">
                <div class="brand-card-large text-center">
                    <div class="brand-logo mb-3">
                        <?php if($brand['logo']): ?>
                        <img src="assets/images/brands/<?php echo $brand['logo']; ?>" 
                             alt="<?php echo $brand['name']; ?>" 
                             class="img-fluid" style="max-height: 80px;">
                        <?php else: ?>
                        <i class="fas fa-gem fa-3x text-rose-gold"></i>
                        <?php endif; ?>
                    </div>
                    <h5 class="mb-2"><?php echo $brand['name']; ?></h5>
                    <p class="text-muted small mb-3"><?php echo $brand['origin']; ?></p>
                    <p class="small"><?php echo substr($brand['description'], 0, 100); ?>...</p>
                    <a href="index.php?page=decants&brand=<?php echo urlencode($brand['name']); ?>" 
                       class="btn btn-sm btn-outline-rose-gold">
                        View Decants
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- All Brands -->
<div class="row mb-5">
    <div class="col-md-12">
        <h3 class="mb-4">All <span class="text-rose-gold">Brands</span></h3>
        <div class="row">
            <?php foreach($brands as $brand): ?>
            <div class="col-md-2 col-4 mb-4" data-aos="fade-up">
                <div class="brand-card-small text-center">
                    <div class="brand-icon mb-2">
                        <?php if($brand['logo']): ?>
                        <img src="assets/images/brands/<?php echo $brand['logo']; ?>" 
                             alt="<?php echo $brand['name']; ?>" 
                             class="img-fluid" style="max-height: 40px;">
                        <?php else: ?>
                        <i class="fas fa-star text-rose-gold"></i>
                        <?php endif; ?>
                    </div>
                    <h6 class="mb-0"><?php echo $brand['name']; ?></h6>
                    <small class="text-muted"><?php echo $brand['origin']; ?></small>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Brand Spotlight -->
<div class="row mb-5">
    <div class="col-md-12">
        <div class="luxury-form">
            <h3 class="text-center mb-4">Brand <span class="text-rose-gold">Spotlight</span></h3>
            
            <?php if(count($brands) > 0): 
                $spotlight_brand = $brands[array_rand($brands)];
            ?>
            <div class="row align-items-center">
                <div class="col-md-4 text-center">
                    <div class="spotlight-logo mb-4">
                        <?php if($spotlight_brand['logo']): ?>
                        <img src="assets/images/brands/<?php echo $spotlight_brand['logo']; ?>" 
                             alt="<?php echo $spotlight_brand['name']; ?>" 
                             class="img-fluid" style="max-height: 150px;">
                        <?php else: ?>
                        <i class="fas fa-crown fa-5x text-rose-gold"></i>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-8">
                    <h2 class="mb-3"><?php echo $spotlight_brand['name']; ?></h2>
                    <p class="text-muted mb-3">Origin: <?php echo $spotlight_brand['origin']; ?></p>
                    <p class="mb-4"><?php echo $spotlight_brand['description']; ?></p>
                    
                    <div class="row mb-4">
                        <div class="col-4 text-center">
                            <div class="stat-number small">50+</div>
                            <small>Fragrances</small>
                        </div>
                        <div class="col-4 text-center">
                            <div class="stat-number small">25+</div>
                            <small>Stores</small>
                        </div>
                        <div class="col-4 text-center">
                            <div class="stat-number small">4.5</div>
                            <small>Rating</small>
                        </div>
                    </div>
                    
                    <a href="index.php?page=decants&brand=<?php echo urlencode($spotlight_brand['name']); ?>" 
                       class="btn luxury-btn">
                        <i class="fas fa-vial me-2"></i>Explore <?php echo $spotlight_brand['name']; ?> Decants
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Find Stores by Brand -->
<div class="row">
    <div class="col-md-12">
        <h3 class="mb-4">Find Stores by <span class="text-rose-gold">Brand</span></h3>
        <div class="luxury-form">
            <div class="row">
                <?php foreach($brands as $brand): ?>
                <div class="col-md-3 col-6 mb-3">
                    <a href="index.php?page=finder&brand=<?php echo urlencode($brand['name']); ?>" 
                       class="brand-link">
                        <div class="d-flex align-items-center p-3">
                            <div class="brand-thumb me-3">
                                <?php if($brand['logo']): ?>
                                <img src="assets/images/brands/<?php echo $brand['logo']; ?>" 
                                     alt="<?php echo $brand['name']; ?>" 
                                     style="width: 30px; height: 30px; object-fit: contain;">
                                <?php else: ?>
                                <i class="fas fa-star text-rose-gold"></i>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h6 class="mb-0"><?php echo $brand['name']; ?></h6>
                                <small class="text-muted">Find Stores</small>
                            </div>
                            <i class="fas fa-chevron-right ms-auto text-muted"></i>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<style>
.brand-card-large {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 15px;
    padding: 2rem;
    border: 1px solid rgba(201, 168, 122, 0.1);
    transition: all 0.3s ease;
    height: 100%;
}

.brand-card-large:hover {
    border-color: rgba(201, 168, 122, 0.3);
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
}

.brand-card-small {
    padding: 1.5rem 1rem;
    border: 1px solid rgba(201, 168, 122, 0.1);
    border-radius: 10px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.brand-card-small:hover {
    background: rgba(201, 168, 122, 0.1);
    border-color: var(--rose-gold);
}

.brand-link {
    display: block;
    text-decoration: none;
    color: inherit;
    border: 1px solid rgba(201, 168, 122, 0.1);
    border-radius: 10px;
    transition: all 0.3s ease;
}

.brand-link:hover {
    background: rgba(201, 168, 122, 0.1);
    border-color: var(--rose-gold);
    transform: translateX(5px);
}

.spotlight-logo {
    padding: 2rem;
    background: rgba(201, 168, 122, 0.1);
    border-radius: 15px;
    display: inline-block;
}

.stat-number.small {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}
</style>

<?php include 'includes/footer.php'; ?>