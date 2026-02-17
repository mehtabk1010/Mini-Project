<?php 
include 'includes/header.php';

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    if (!isLoggedIn()) {
        $_SESSION['error'] = "Please login to add items to cart";
        redirect("index.php?page=login");
    }
    
    $decant_id = sanitize($_POST['decant_id']);
    $user_id = $_SESSION['user_id'];
    
    // Check if item already in cart
    $check_sql = "SELECT * FROM cart WHERE user_id = $user_id AND decant_id = $decant_id";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        $update_sql = "UPDATE cart SET quantity = quantity + 1 WHERE user_id = $user_id AND decant_id = $decant_id";
    } else {
        $update_sql = "INSERT INTO cart (user_id, decant_id, quantity) VALUES ($user_id, $decant_id, 1)";
    }
    
    if (mysqli_query($conn, $update_sql)) {
        $_SESSION['success'] = "Added to cart successfully!";
    } else {
        $_SESSION['error'] = "Failed to add to cart";
    }
}

// Get all decants
$sql = "SELECT * FROM decants WHERE stock > 0 ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
$decants = [];
while($row = mysqli_fetch_assoc($result)) {
    $decants[] = $row;
}
?>

<div class="row mb-5">
    <div class="col-md-12">
        <h1 class="text-center mb-4">Premium <span class="text-rose-gold">Decants Collection</span></h1>
        <p class="text-center mb-5">Try luxury Arabian fragrances before committing to full bottles</p>
    </div>
</div>

<!-- Filters -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="luxury-form">
            <div class="row">
                <div class="col-md-4">
                    <label class="form-label">Brand</label>
                    <select class="form-select" id="brandFilter">
                        <option value="">All Brands</option>
                        <?php
                        $brands = getAllBrands();
                        foreach($brands as $brand):
                        ?>
                        <option value="<?php echo $brand['name']; ?>"><?php echo $brand['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Price Range</label>
                    <select class="form-select" id="priceFilter">
                        <option value="">All Prices</option>
                        <option value="0-500">Under ₹500</option>
                        <option value="500-1000">₹500 - ₹1000</option>
                        <option value="1000-1500">₹1000 - ₹1500</option>
                        <option value="1500-2000">₹1500+</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Sort By</label>
                    <select class="form-select" id="sortFilter">
                        <option value="newest">Newest First</option>
                        <option value="price_low">Price: Low to High</option>
                        <option value="price_high">Price: High to Low</option>
                        <option value="rating">Highest Rated</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Decants Grid -->
<div class="decants-grid">
    <?php if(count($decants) > 0): ?>
        <?php foreach($decants as $decant): ?>
        <div class="decant-card" data-aos="fade-up" 
             data-brand="<?php echo $decant['brand']; ?>"
             data-price="<?php echo $decant['price']; ?>"
             data-rating="<?php echo $decant['rating']; ?>">
            <img src="assets/images/decants/<?php echo $decant['image']; ?>" 
                 alt="<?php echo $decant['name']; ?>" 
                 class="decant-image">
            <div class="decant-info">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="decant-brand"><?php echo $decant['brand']; ?></div>
                    <?php if($decant['stock'] < 10): ?>
                    <span class="badge bg-danger">Low Stock</span>
                    <?php endif; ?>
                </div>
                <h5 class="decant-name"><?php echo $decant['name']; ?></h5>
                <p class="text-muted small mb-3"><?php echo substr($decant['description'], 0, 80); ?>...</p>
                
                <div class="mb-3">
                    <strong class="text-rose-gold">Notes:</strong>
                    <small class="text-muted"><?php echo $decant['fragrance_notes']; ?></small>
                </div>
                
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="decant-price">₹<?php echo $decant['price']; ?></div>
                        <div class="rating">
                            <?php for($i=1; $i<=5; $i++): ?>
                                <i class="fas fa-star <?php echo $i <= $decant['rating'] ? 'text-warning' : 'text-secondary'; ?>"></i>
                            <?php endfor; ?>
                            <small class="ms-2">(<?php echo $decant['rating']; ?>)</small>
                        </div>
                    </div>
                    <div>
                        <form action="" method="POST">
                            <input type="hidden" name="decant_id" value="<?php echo $decant['id']; ?>">
                            <input type="hidden" name="action" value="add">
                            <button type="submit" class="btn luxury-btn" 
                                    <?php echo !isLoggedIn() ? 'disabled title="Login to add to cart"' : ''; ?>>
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12 text-center py-5">
            <i class="fas fa-vial fa-4x text-muted mb-4"></i>
            <h4>No decants available at the moment</h4>
            <p class="text-muted">Check back soon for new arrivals!</p>
        </div>
    <?php endif; ?>
</div>

<script>
// Filter functionality
document.addEventListener('DOMContentLoaded', function() {
    const brandFilter = document.getElementById('brandFilter');
    const priceFilter = document.getElementById('priceFilter');
    const sortFilter = document.getElementById('sortFilter');
    const decantCards = document.querySelectorAll('.decant-card');
    
    function applyFilters() {
        const brandValue = brandFilter.value;
        const priceValue = priceFilter.value;
        const sortValue = sortFilter.value;
        
        let visibleCards = [];
        
        decantCards.forEach(card => {
            const brand = card.dataset.brand;
            const price = parseFloat(card.dataset.price);
            const rating = parseFloat(card.dataset.rating);
            let show = true;
            
            // Brand filter
            if (brandValue && brand !== brandValue) {
                show = false;
            }
            
            // Price filter
            if (priceValue && show) {
                const [min, max] = priceValue.split('-').map(Number);
                if (max) {
                    if (price < min || price > max) show = false;
                } else {
                    if (price < min) show = false;
                }
            }
            
            if (show) {
                card.style.display = 'block';
                visibleCards.push({
                    element: card,
                    price: price,
                    rating: rating
                });
            } else {
                card.style.display = 'none';
            }
        });
        
        // Sort visible cards
        sortCards(visibleCards, sortValue);
    }
    
    function sortCards(cards, sortBy) {
        const container = document.querySelector('.decants-grid');
        
        cards.sort((a, b) => {
            switch(sortBy) {
                case 'price_low':
                    return a.price - b.price;
                case 'price_high':
                    return b.price - a.price;
                case 'rating':
                    return b.rating - a.rating;
                default:
                    return 0;
            }
        });
        
        // Reorder in DOM
        cards.forEach(card => {
            container.appendChild(card.element);
        });
    }
    
    // Add event listeners
    brandFilter.addEventListener('change', applyFilters);
    priceFilter.addEventListener('change', applyFilters);
    sortFilter.addEventListener('change', applyFilters);
});
</script>

<?php include 'includes/footer.php'; ?>