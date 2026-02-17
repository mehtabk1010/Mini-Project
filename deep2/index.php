<?php
// index.php
include 'header.php';
?>

    <section class="hero">
        <div class="container">
            <h2>Discover Your Signature Scent</h2>
            <p>Experience luxury fragrances through our premium decant service, refill stations, and nationwide store network. Find, try, and fall in love with the perfect fragrance.</p>
            <a href="decants.php" class="btn btn-primary" style="margin-right: 15px;">Shop Decants</a>
            <a href="stores.php" class="btn btn-secondary">Find Stores</a>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2>Our Premium Services</h2>
                <p>We bridge the gap between fragrance lovers and their perfect scents</p>
            </div>
            
            <div class="feature-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-vial"></i>
                    </div>
                    <h3>Decant Purchases</h3>
                    <p>Try luxury fragrances without committing to full bottles. Our professionally decanted samples ensure authenticity.</p>
                    <a href="decants.php" class="btn btn-primary">Browse Decants</a>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-fill-drip"></i>
                    </div>
                    <h3>Refill Service</h3>
                    <p>Refill your favorite fragrance bottles at our partner stores. Eco-friendly and cost-effective.</p>
                    <a href="refill.php" class="btn btn-primary">Learn More</a>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-store"></i>
                    </div>
                    <h3>Store Finder</h3>
                    <p>Locate fragrance stores, refill stations, and boutiques near you with our interactive map.</p>
                    <a href="stores.php" class="btn btn-primary">Find Stores</a>
                </div>
            </div>
        </div>
    </section>

    <section class="featured-decants" style="background-color: #f8f9fa; padding: 80px 0;">
        <div class="container">
            <div class="section-title">
                <h2>Featured Decants</h2>
                <p>Most popular fragrance samples</p>
            </div>
            
            <div class="decants-container">
                <?php
                $stmt = $pdo->query("SELECT * FROM decants ORDER BY RAND() LIMIT 4");
                while($decant = $stmt->fetch()):
                ?>
                <div class="decant-card">
                    <img src="images/<?php echo $decant['image_url']; ?>" alt="<?php echo $decant['name']; ?>" class="decant-img">
                    <div class="decant-info">
                        <h3><?php echo $decant['name']; ?></h3>
                        <p class="brand"><?php echo $decant['brand']; ?></p>
                        <p><?php echo substr($decant['description'], 0, 100); ?>...</p>
                        <p class="price">$<?php echo $decant['price']; ?></p>
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <button class="add-to-cart" onclick="addToCart(<?php echo $decant['id']; ?>, '<?php echo $decant['name']; ?>', <?php echo $decant['price']; ?>)">
                                Add to Cart
                            </button>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary" style="display: block; text-align: center;">Login to Purchase</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>