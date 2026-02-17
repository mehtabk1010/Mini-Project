<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Check if user is admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != true) {
    header('Location: ../index.php?page=login');
    exit();
}

// Get dashboard stats
$stats = [
    'total_users' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'],
    'total_orders' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'],
    'total_decants' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM decants"))['count'],
    'total_stores' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM stores"))['count'],
    'revenue' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_amount) as sum FROM orders WHERE status = 'delivered'"))['sum'] ?? 0,
    'pending_orders' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status = 'pending'"))['count'],
    'low_stock' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM decants WHERE stock < 10"))['count'],
    'new_queries' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM contact_queries WHERE status = 'new'"))['count']
];

// Recent orders
$recent_orders = [];
$orders_result = mysqli_query($conn, "SELECT o.*, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY created_at DESC LIMIT 10");
while($order = mysqli_fetch_assoc($orders_result)) {
    $recent_orders[] = $order;
}

// Recent users
$recent_users = [];
$users_result = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC LIMIT 10");
while($user = mysqli_fetch_assoc($users_result)) {
    $recent_users[] = $user;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | FragranceLink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --admin-primary: #2A2A2A;
            --admin-secondary: #1A1A1A;
            --admin-accent: #0C1B33;
            --admin-success: #28a745;
            --admin-danger: #dc3545;
            --admin-warning: #ffc107;
            --admin-info: #17a2b8;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--admin-secondary);
            color: #fff;
            min-height: 100vh;
        }
        
        .sidebar {
            background: var(--admin-primary);
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            z-index: 1000;
            transition: all 0.3s;
        }
        
        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid #444;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
        }
        
        .sidebar-menu li {
            border-bottom: 1px solid #444;
        }
        
        .sidebar-menu a {
            color: #fff;
            text-decoration: none;
            padding: 15px 20px;
            display: block;
            transition: all 0.3s;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: var(--admin-accent);
            color: #fff;
        }
        
        .sidebar-menu i {
            width: 20px;
            margin-right: 10px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        
        .navbar-admin {
            background: var(--admin-primary);
            padding: 15px 20px;
            border-bottom: 1px solid #444;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: var(--admin-primary);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid var(--admin-success);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card.danger { border-left-color: var(--admin-danger); }
        .stat-card.warning { border-left-color: var(--admin-warning); }
        .stat-card.info { border-left-color: var(--admin-info); }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #aaa;
            font-size: 0.9rem;
        }
        
        .stat-icon {
            font-size: 2.5rem;
            opacity: 0.3;
            position: absolute;
            right: 20px;
            top: 20px;
        }
        
        .table-container {
            background: var(--admin-primary);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .table-admin {
            color: #fff;
        }
        
        .table-admin th {
            border-bottom: 2px solid #444;
            padding: 12px;
        }
        
        .table-admin td {
            padding: 12px;
            border-bottom: 1px solid #444;
        }
        
        .badge-status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .badge-pending { background: #ffc107; color: #000; }
        .badge-processing { background: #17a2b8; color: #fff; }
        .badge-shipped { background: #6f42c1; color: #fff; }
        .badge-delivered { background: #28a745; color: #fff; }
        .badge-cancelled { background: #dc3545; color: #fff; }
        
        .chart-container {
            background: var(--admin-primary);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .toggle-sidebar {
            display: none;
        }
        
        @media (max-width: 992px) {
            .sidebar {
                margin-left: -250px;
            }
            
            .sidebar.active {
                margin-left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .toggle-sidebar {
                display: block;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h4><i class="fas fa-gem me-2"></i>FragranceLink Admin</h4>
            <small class="text-muted">Premium Dashboard</small>
        </div>
        
        <ul class="sidebar-menu">
            <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
            <li><a href="products.php"><i class="fas fa-vial"></i> Decants</a></li>
            <li><a href="stores.php"><i class="fas fa-store"></i> Stores</a></li>
            <li><a href="brands.php"><i class="fas fa-tags"></i> Brands</a></li>
            <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="queries.php"><i class="fas fa-envelope"></i> Contact Queries</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="../index.php?page=logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Navbar -->
        <nav class="navbar-admin">
            <div class="d-flex justify-content-between align-items-center w-100">
                <div>
                    <button class="btn btn-dark toggle-sidebar" id="toggleSidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    <span class="ms-3">Welcome, <?php echo $_SESSION['full_name']; ?></span>
                </div>
                <div>
                    <span class="me-3"><?php echo date('F j, Y'); ?></span>
                    <a href="../index.php" class="btn btn-sm btn-outline-light" target="_blank">
                        <i class="fas fa-external-link-alt me-1"></i> View Site
                    </a>
                </div>
            </div>
        </nav>
        
        <!-- Stats -->
        <div class="row">
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_users']; ?></div>
                    <div class="stat-label">Total Users</div>
                    <i class="fas fa-users stat-icon"></i>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $stats['total_orders']; ?></div>
                    <div class="stat-label">Total Orders</div>
                    <i class="fas fa-shopping-cart stat-icon"></i>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card warning">
                    <div class="stat-number">₹<?php echo number_format($stats['revenue'], 2); ?></div>
                    <div class="stat-label">Total Revenue</div>
                    <i class="fas fa-rupee-sign stat-icon"></i>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card danger">
                    <div class="stat-number"><?php echo $stats['pending_orders']; ?></div>
                    <div class="stat-label">Pending Orders</div>
                    <i class="fas fa-clock stat-icon"></i>
                </div>
            </div>
        </div>
        
        <!-- Charts -->
        <div class="row">
            <div class="col-md-8">
                <div class="chart-container">
                    <h5>Revenue Overview</h5>
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
            <div class="col-md-4">
                <div class="chart-container">
                    <h5>Order Status</h5>
                    <canvas id="orderStatusChart"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Recent Orders -->
        <div class="table-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5>Recent Orders</h5>
                <a href="orders.php" class="btn btn-sm btn-outline-light">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-admin">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent_orders as $order): ?>
                        <tr>
                            <td><?php echo $order['order_number']; ?></td>
                            <td><?php echo $order['email']; ?></td>
                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                            <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td>
                                <span class="badge-status badge-<?php echo $order['status']; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="order_details.php?id=<?php echo $order['id']; ?>" 
                                   class="btn btn-sm btn-outline-light">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Recent Users & Low Stock -->
        <div class="row">
            <div class="col-md-6">
                <div class="table-container">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5>Recent Users</h5>
                        <a href="users.php" class="btn btn-sm btn-outline-light">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-admin">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Joined</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_users as $user): ?>
                                <tr>
                                    <td><?php echo $user['full_name']; ?></td>
                                    <td><?php echo $user['email']; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $user['is_admin'] ? 'success' : 'info'; ?>">
                                            <?php echo $user['is_admin'] ? 'Admin' : 'User'; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="table-container">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5>Low Stock Alert</h5>
                        <a href="products.php" class="btn btn-sm btn-outline-light">Manage</a>
                    </div>
                    <?php
                    $low_stock_result = mysqli_query($conn, "SELECT * FROM decants WHERE stock < 10 ORDER BY stock ASC LIMIT 5");
                    if(mysqli_num_rows($low_stock_result) > 0):
                    ?>
                    <div class="table-responsive">
                        <table class="table table-admin">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Brand</th>
                                    <th>Stock</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($product = mysqli_fetch_assoc($low_stock_result)): ?>
                                <tr>
                                    <td><?php echo $product['name']; ?></td>
                                    <td><?php echo $product['brand']; ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $product['stock'] < 5 ? 'danger' : 'warning'; ?>">
                                            <?php echo $product['stock']; ?> left
                                        </span>
                                    </td>
                                    <td>
                                        <a href="edit_product.php?id=<?php echo $product['id']; ?>" 
                                           class="btn btn-sm btn-outline-light">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i> All products have sufficient stock.
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Toggle sidebar
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
        
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Revenue (₹)',
                    data: [120000, 190000, 150000, 180000, 220000, 250000],
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#fff'
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: '#444'
                        },
                        ticks: {
                            color: '#aaa'
                        }
                    },
                    y: {
                        grid: {
                            color: '#444'
                        },
                        ticks: {
                            color: '#aaa',
                            callback: function(value) {
                                return '₹' + (value/1000) + 'k';
                            }
                        }
                    }
                }
            }
        });
        
        // Order Status Chart
        const statusCtx = document.getElementById('orderStatusChart').getContext('2d');
        const orderStatusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Delivered', 'Pending', 'Processing', 'Shipped', 'Cancelled'],
                datasets: [{
                    data: [45, 20, 15, 10, 5],
                    backgroundColor: [
                        '#28a745',
                        '#ffc107',
                        '#17a2b8',
                        '#6f42c1',
                        '#dc3545'
                    ],
                    borderWidth: 2,
                    borderColor: '#2A2A2A'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#fff',
                            padding: 20
                        }
                    }
                }
            }
        });
        
        // Auto-refresh every 60 seconds
        setInterval(() => {
            // You can implement AJAX refresh here
            console.log('Refreshing dashboard...');
        }, 60000);
    </script>
</body>
</html>