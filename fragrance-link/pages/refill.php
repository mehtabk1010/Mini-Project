<?php 
include 'includes/header.php';

// Get refill stations only
$sql = "SELECT * FROM stores WHERE type IN ('refill_station', 'both') AND verified = TRUE ORDER BY area";
$result = mysqli_query($conn, $sql);
$refill_stations = [];
while($row = mysqli_fetch_assoc($result)) {
    $refill_stations[] = $row;
}
?>

<div class="row mb-5">
    <div class="col-md-12">
        <h1 class="text-center mb-4">Premium <span class="text-rose-gold">Refill Stations</span></h1>
        <p class="text-center mb-5">Refill your luxury perfume bottles and save money while being eco-friendly</p>
    </div>
</div>

<!-- Benefits Section -->
<div class="row mb-5">
    <div class="col-md-12">
        <div class="luxury-form">
            <div class="row">
                <div class="col-md-4 text-center" data-aos="fade-up">
                    <div class="mb-3">
                        <i class="fas fa-rupee-sign fa-3x text-rose-gold"></i>
                    </div>
                    <h5>Save 30-50%</h5>
                    <p class="text-muted">Refill costs significantly less than buying new bottles</p>
                </div>
                <div class="col-md-4 text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="mb-3">
                        <i class="fas fa-leaf fa-3x text-rose-gold"></i>
                    </div>
                    <h5>Eco-Friendly</h5>
                    <p class="text-muted">Reduce plastic waste by reusing your premium bottles</p>
                </div>
                <div class="col-md-4 text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="mb-3">
                        <i class="fas fa-history fa-3x text-rose-gold"></i>
                    </div>
                    <h5>Track Refills</h5>
                    <p class="text-muted">Monitor your refills and savings over time</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- How It Works -->
<div class="row mb-5">
    <div class="col-md-12">
        <div class="luxury-form">
            <h4 class="text-center mb-4"><i class="fas fa-cogs me-2"></i>How Refill Works</h4>
            <div class="row">
                <div class="col-md-3 mb-4" data-aos="fade-up">
                    <div class="text-center p-3">
                        <div class="step-number mb-3">1</div>
                        <h6>Bring Your Bottle</h6>
                        <p class="small text-muted">Bring your empty perfume bottle to any verified refill station</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-center p-3">
                        <div class="step-number mb-3">2</div>
                        <h6>Choose Fragrance</h6>
                        <p class="small text-muted">Select from premium Arabian fragrances available</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-center p-3">
                        <div class="step-number mb-3">3</div>
                        <h6>Professional Refill</h6>
                        <p class="small text-muted">Expert staff refills your bottle with precision</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-center p-3">
                        <div class="step-number mb-3">4</div>
                        <h6>Save & Enjoy</h6>
                        <p class="small text-muted">Save money and enjoy your favorite scent again</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Refill Stations -->
<div class="row mb-4">
    <div class="col-md-12">
        <h3 class="mb-4">Refill Stations in <span class="text-rose-gold">Mumbai</span></h3>
    </div>
</div>

<?php if(count($refill_stations) > 0): ?>
    <?php 
    // Group by area
    $stations_by_area = [];
    foreach($refill_stations as $station) {
        $area = $station['area'];
        if (!isset($stations_by_area[$area])) {
            $stations_by_area[$area] = [];
        }
        $stations_by_area[$area][] = $station;
    }
    ?>
    
    <?php foreach($stations_by_area as $area => $stations): ?>
    <div class="row mb-5">
        <div class="col-md-12">
            <h4 class="mb-3" style="color: var(--rose-gold);">
                <i class="fas fa-map-marker-alt me-2"></i><?php echo $area; ?>
            </h4>
            
            <div class="row">
                <?php foreach($stations as $station): ?>
                <div class="col-md-6 mb-4" data-aos="fade-up">
                    <div class="store-card">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="mb-1"><?php echo $station['name']; ?></h5>
                                <p class="mb-0 text-muted">
                                    <i class="fas fa-location-dot me-1"></i><?php echo $station['address']; ?>
                                </p>
                            </div>
                            <span class="badge bg-success">
                                <i class="fas fa-recycle me-1"></i>Refill Available
                            </span>
                        </div>
                        
                        <div class="row mb-3">
                            <?php if($station['phone']): ?>
                            <div class="col-6">
                                <p class="mb-1">
                                    <i class="fas fa-phone me-2 text-rose-gold"></i>
                                    <small><?php echo $station['phone']; ?></small>
                                </p>
                            </div>
                            <?php endif; ?>
                            
                            <?php if($station['opening_hours']): ?>
                            <div class="col-6">
                                <p class="mb-1">
                                    <i class="fas fa-clock me-2 text-rose-gold"></i>
                                    <small><?php echo $station['opening_hours']; ?></small>
                                </p>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-3">
                            <strong class="text-rose-gold">Refill Brands:</strong>
                            <div class="d-flex flex-wrap gap-1 mt-2">
                                <?php
                                $brands = explode(',', $station['brands_available']);
                                foreach($brands as $brand):
                                ?>
                                <span class="badge bg-dark"><?php echo trim($brand); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="rating">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <i class="fas fa-star <?php echo $i <= $station['rating'] ? 'text-warning' : 'text-secondary'; ?>"></i>
                                <?php endfor; ?>
                                <small class="ms-2">(<?php echo $station['rating']; ?>)</small>
                            </div>
                            <div>
                                <a href="https://maps.google.com/?q=<?php echo urlencode($station['address'] . ', ' . $station['area'] . ', Mumbai'); ?>" 
                                   target="_blank" class="btn btn-outline-rose-gold btn-sm me-2">
                                    <i class="fas fa-directions"></i>
                                </a>
                                <button class="btn luxury-btn btn-sm save-station" 
                                        data-station-id="<?php echo $station['id']; ?>">
                                    <i class="fas fa-bookmark"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="col-12 text-center py-5">
        <i class="fas fa-tint-slash fa-4x text-muted mb-4"></i>
        <h4>No refill stations available</h4>
        <p class="text-muted">Check back soon for new refill stations</p>
    </div>
<?php endif; ?>

<!-- Refill Calculator -->
<div class="row mb-5">
    <div class="col-md-12">
        <div class="luxury-form">
            <h4 class="text-center mb-4"><i class="fas fa-calculator me-2"></i>Refill Savings Calculator</h4>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Original Bottle Price (₹)</label>
                        <input type="number" class="form-control" id="bottlePrice" value="2000" min="0">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Refill Price (₹)</label>
                        <input type="number" class="form-control" id="refillPrice" value="1200" min="0">
                    </div>
                </div>
            </div>
            <div class="text-center">
                <button class="btn luxury-btn" id="calculateSavings">
                    Calculate Savings
                </button>
            </div>
            <div id="savingsResult" class="mt-4 text-center" style="display: none;">
                <h4 class="text-rose-gold">Your Savings: <span id="savingsAmount">0</span></h4>
                <p class="text-muted">You save <span id="savingsPercent">0</span>% by refilling instead of buying new</p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Save station functionality
    document.querySelectorAll('.save-station').forEach(btn => {
        btn.addEventListener('click', function() {
            const stationId = this.dataset.stationId;
            <?php if(isLoggedIn()): ?>
                // AJAX call to save station
                fetch('save_station.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'station_id=' + stationId
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        this.innerHTML = '<i class="fas fa-check"></i>';
                        this.classList.remove('luxury-btn');
                        this.classList.add('btn-success');
                    }
                });
            <?php else: ?>
                window.location.href = 'index.php?page=login';
            <?php endif; ?>
        });
    });
    
    // Savings calculator
    document.getElementById('calculateSavings').addEventListener('click', function() {
        const bottlePrice = parseFloat(document.getElementById('bottlePrice').value);
        const refillPrice = parseFloat(document.getElementById('refillPrice').value);
        
        if(bottlePrice > 0 && refillPrice > 0) {
            const savings = bottlePrice - refillPrice;
            const savingsPercent = ((savings / bottlePrice) * 100).toFixed(1);
            
            document.getElementById('savingsAmount').textContent = '₹' + savings;
            document.getElementById('savingsPercent').textContent = savingsPercent;
            document.getElementById('savingsResult').style.display = 'block';
        }
    });
});
</script>

<style>
.step-number {
    width: 50px;
    height: 50px;
    line-height: 50px;
    border-radius: 50%;
    background: var(--rose-gold);
    color: var(--midnight);
    font-weight: bold;
    margin: 0 auto;
}

.save-station {
    transition: all 0.3s ease;
}
</style>

<?php include 'includes/footer.php'; ?>