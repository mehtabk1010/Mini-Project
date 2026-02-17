<?php 
include 'includes/header.php';

$area = isset($_GET['area']) ? sanitize($_GET['area']) : null;
$stores = getStoresByArea($area);
?>

<div class="row mb-5">
    <div class="col-md-12">
        <h1 class="text-center mb-4">Premium <span class="text-rose-gold">Store Finder</span></h1>
        <p class="text-center mb-5">Find verified perfume stores and refill stations across Mumbai</p>
    </div>
</div>

<!-- Search Bar -->
<div class="row mb-5">
    <div class="col-md-8 mx-auto">
        <div class="luxury-form">
            <div class="input-group">
                <span class="input-group-text bg-transparent border-end-0">
                    <i class="fas fa-search text-rose-gold"></i>
                </span>
                <input type="text" class="form-control border-start-0" id="storeSearch" 
                       placeholder="Search by store name, area, or brand...">
                <button class="btn luxury-btn" type="button" id="searchBtn">
                    Search
                </button>
            </div>
            
            <!-- Quick Filters -->
            <div class="mt-4">
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-outline-rose-gold filter-btn" data-type="all">All Stores</button>
                    <button class="btn btn-outline-rose-gold filter-btn" data-type="perfume_store">Perfume Stores</button>
                    <button class="btn btn-outline-rose-gold filter-btn" data-type="refill_station">Refill Stations</button>
                    <button class="btn btn-outline-rose-gold filter-btn" data-type="both">Both</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mumbai Map Overview -->
<div class="row mb-5">
    <div class="col-md-12">
        <div class="luxury-form">
            <h4 class="text-center mb-4"><i class="fas fa-map-marked-alt me-2"></i>Mumbai Store Coverage</h4>
            <div class="row">
                <?php
                $areas = getStoreAreas();
                foreach($areas as $store_area):
                    $store_count = count(array_filter($stores, function($store) use ($store_area) {
                        return $store['area'] == $store_area;
                    }));
                ?>
                <div class="col-md-3 col-6 mb-3">
                    <a href="index.php?page=finder&area=<?php echo urlencode($store_area); ?>" 
                       class="text-decoration-none">
                        <div class="store-area-card text-center p-3">
                            <div class="store-count"><?php echo $store_count; ?></div>
                            <div class="store-area-name"><?php echo $store_area; ?></div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Stores List -->
<div class="row">
    <?php if(count($stores) > 0): ?>
        <?php foreach($stores as $store): ?>
        <div class="col-md-6 mb-4" data-aos="fade-up">
            <div class="store-card" 
                 data-name="<?php echo strtolower($store['name']); ?>"
                 data-type="<?php echo $store['type']; ?>"
                 data-area="<?php echo strtolower($store['area']); ?>">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h4 class="mb-1"><?php echo $store['name']; ?></h4>
                        <div class="d-flex align-items-center mb-2">
                            <span class="store-type <?php echo 'store-' . $store['type']; ?> me-2">
                                <?php echo str_replace('_', ' ', $store['type']); ?>
                            </span>
                            <span class="text-muted">
                                <i class="fas fa-map-marker-alt me-1"></i><?php echo $store['area']; ?>
                            </span>
                        </div>
                    </div>
                    <?php if($store['verified']): ?>
                    <span class="badge bg-success">
                        <i class="fas fa-check-circle me-1"></i>Verified
                    </span>
                    <?php endif; ?>
                </div>
                
                <div class="mb-3">
                    <p class="mb-2"><i class="fas fa-address-card me-2 text-rose-gold"></i><?php echo $store['address']; ?></p>
                    <?php if($store['phone']): ?>
                    <p class="mb-2"><i class="fas fa-phone me-2 text-rose-gold"></i><?php echo $store['phone']; ?></p>
                    <?php endif; ?>
                    <?php if($store['opening_hours']): ?>
                    <p class="mb-2"><i class="fas fa-clock me-2 text-rose-gold"></i><?php echo $store['opening_hours']; ?></p>
                    <?php endif; ?>
                </div>
                
                <div class="mb-3">
                    <strong class="text-rose-gold">Available Brands:</strong>
                    <div class="d-flex flex-wrap gap-1 mt-2">
                        <?php
                        $brands = explode(',', $store['brands_available']);
                        foreach($brands as $brand):
                        ?>
                        <span class="badge bg-dark"><?php echo trim($brand); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center">
                    <div class="rating">
                        <?php for($i=1; $i<=5; $i++): ?>
                            <i class="fas fa-star <?php echo $i <= $store['rating'] ? 'text-warning' : 'text-secondary'; ?>"></i>
                        <?php endfor; ?>
                        <small class="ms-2">(<?php echo $store['rating']; ?>)</small>
                    </div>
                    <div>
                        <a href="https://maps.google.com/?q=<?php echo urlencode($store['address'] . ', ' . $store['area'] . ', Mumbai'); ?>" 
                           target="_blank" class="btn btn-outline-rose-gold btn-sm">
                            <i class="fas fa-directions me-1"></i>Directions
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12 text-center py-5">
            <i class="fas fa-store fa-4x text-muted mb-4"></i>
            <h4>No stores found in this area</h4>
            <p class="text-muted">Try searching in another area</p>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const storeCards = document.querySelectorAll('.store-card');
    const searchInput = document.getElementById('storeSearch');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const searchBtn = document.getElementById('searchBtn');
    
    function filterStores() {
        const searchTerm = searchInput.value.toLowerCase();
        const activeFilter = document.querySelector('.filter-btn.active')?.dataset.type || 'all';
        
        storeCards.forEach(card => {
            const name = card.dataset.name;
            const type = card.dataset.type;
            const area = card.dataset.area;
            
            let show = true;
            
            // Search filter
            if (searchTerm && !name.includes(searchTerm) && !area.includes(searchTerm)) {
                show = false;
            }
            
            // Type filter
            if (show && activeFilter !== 'all' && type !== activeFilter) {
                show = false;
            }
            
            card.parentElement.style.display = show ? 'block' : 'none';
        });
    }
    
    // Search functionality
    searchInput.addEventListener('input', filterStores);
    searchBtn.addEventListener('click', filterStores);
    
    // Filter buttons
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            filterStores();
        });
    });
    
    // Press Enter to search
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            filterStores();
        }
    });
});
</script>

<style>
.btn-outline-rose-gold {
    border-color: var(--rose-gold);
    color: var(--rose-gold);
}

.btn-outline-rose-gold:hover,
.btn-outline-rose-gold.active {
    background-color: var(--rose-gold);
    color: var(--midnight);
}

.store-area-card {
    background: rgba(255, 255, 255, 0.03);
    border-radius: 10px;
    border: 1px solid rgba(201, 168, 122, 0.1);
    transition: all 0.3s ease;
}

.store-area-card:hover {
    background: rgba(201, 168, 122, 0.1);
    border-color: var(--rose-gold);
    transform: translateY(-5px);
}

.store-count {
    font-size: 2rem;
    font-weight: bold;
    color: var(--rose-gold);
}

.store-area-name {
    color: var(--ivory);
    font-size: 0.9rem;
}
</style>

<?php include 'includes/footer.php'; ?>