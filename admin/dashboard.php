<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:admin_login.php');
}

// Get statistics with optimized queries
$statistics = [];

// Total pendings
$select_pendings = $conn->prepare("SELECT SUM(total_price) as total FROM `orders` WHERE payment_status = ?");
$select_pendings->execute(['pending']);
$statistics['total_pendings'] = $select_pendings->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Total completes
$select_completes = $conn->prepare("SELECT SUM(total_price) as total FROM `orders` WHERE payment_status = ?");
$select_completes->execute(['completed']);
$statistics['total_completes'] = $select_completes->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Count orders
$select_orders = $conn->prepare("SELECT COUNT(*) as count FROM `orders`");
$select_orders->execute();
$statistics['orders_count'] = $select_orders->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

// Count products
$select_products = $conn->prepare("SELECT COUNT(*) as count FROM `products`");
$select_products->execute();
$statistics['products_count'] = $select_products->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

// Count users
$select_users = $conn->prepare("SELECT COUNT(*) as count FROM `users`");
$select_users->execute();
$statistics['users_count'] = $select_users->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

// Count admins
$select_admins = $conn->prepare("SELECT COUNT(*) as count FROM `admins`");
$select_admins->execute();
$statistics['admins_count'] = $select_admins->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

// Count messages
$select_messages = $conn->prepare("SELECT COUNT(*) as count FROM `messages`");
$select_messages->execute();
$statistics['messages_count'] = $select_messages->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

// Get recent orders
$recent_orders = $conn->prepare("SELECT * FROM `orders` ORDER BY placed_on DESC LIMIT 5");
$recent_orders->execute();
$recent_orders = $recent_orders->fetchAll(PDO::FETCH_ASSOC);

// Get monthly revenue data
$monthly_data = $conn->prepare("
    SELECT 
        MONTH(placed_on) as month,
        SUM(total_price) as revenue,
        COUNT(*) as orders
    FROM `orders` 
    WHERE payment_status = 'completed' 
    AND YEAR(placed_on) = YEAR(CURDATE())
    GROUP BY MONTH(placed_on)
    ORDER BY month
");
$monthly_data->execute();
$monthly_stats = $monthly_data->fetchAll(PDO::FETCH_ASSOC);

// Prepare monthly data for chart
$months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
$monthly_revenue = array_fill(0, 12, 0);
$monthly_orders = array_fill(0, 12, 0);

foreach ($monthly_stats as $stat) {
    $monthly_revenue[$stat['month'] - 1] = (float)$stat['revenue'];
    $monthly_orders[$stat['month'] - 1] = (int)$stat['orders'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Dashboard - Analytics Hub</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.css">
   
   <link rel="stylesheet" href="../css/admin_style2.css">
   
   <style>
        .dashboard-container {
            max-width: 1600px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 25px;
            margin-top: 20px;
        }
        
        @media (min-width: 992px) {
            .dashboard-grid {
                grid-template-columns: 1fr 350px;
            }
        }
        
        /* Welcome Card */
        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            position: relative;
            overflow: hidden;
        }
        
        .welcome-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        
        .welcome-card::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }
        
        .welcome-content {
            position: relative;
            z-index: 2;
        }
        
        .welcome-content h2 {
            font-size: 2.8rem;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .welcome-content p {
            font-size: 1.6rem;
            opacity: 0.9;
            margin-bottom: 20px;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
            border-left: 5px solid;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }
        
        .stat-card.pending {
            border-left-color: #ff9500;
        }
        
        .stat-card.completed {
            border-left-color: #34c759;
        }
        
        .stat-card.orders {
            border-left-color: #007aff;
        }
        
        .stat-card.products {
            border-left-color: #5856d6;
        }
        
        .stat-card.users {
            border-left-color: #ff2d55;
        }
        
        .stat-card.admins {
            border-left-color: #8e8e93;
        }
        
        .stat-card.messages {
            border-left-color: #5ac8fa;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 15px;
        }
        
        .stat-card.pending .stat-icon {
            background: rgba(255, 149, 0, 0.1);
            color: #ff9500;
        }
        
        .stat-card.completed .stat-icon {
            background: rgba(52, 199, 89, 0.1);
            color: #34c759;
        }
        
        .stat-card.orders .stat-icon {
            background: rgba(0, 122, 255, 0.1);
            color: #007aff;
        }
        
        .stat-card.products .stat-icon {
            background: rgba(88, 86, 214, 0.1);
            color: #5856d6;
        }
        
        .stat-card.users .stat-icon {
            background: rgba(255, 45, 85, 0.1);
            color: #ff2d55;
        }
        
        .stat-card.admins .stat-icon {
            background: rgba(142, 142, 147, 0.1);
            color: #8e8e93;
        }
        
        .stat-card.messages .stat-icon {
            background: rgba(90, 200, 250, 0.1);
            color: #5ac8fa;
        }
        
        .stat-value {
            font-size: 2.4rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 1.4rem;
            color: #666;
            margin-bottom: 15px;
            font-weight: 500;
        }
        
        .stat-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 1.4rem;
            color: #007aff;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .stat-link:hover {
            color: #0056b3;
        }
        
        /* Chart Container */
        .chart-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }
        
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .chart-header h3 {
            font-size: 1.8rem;
            font-weight: 600;
            color: #333;
        }
        
        /* Recent Activity */
        .activity-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            height: 100%;
        }
        
        .activity-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .activity-header h3 {
            font-size: 1.8rem;
            font-weight: 600;
            color: #333;
        }
        
        .activity-list {
            list-style: none;
        }
        
        .activity-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        
        .activity-icon.order {
            background: rgba(0, 122, 255, 0.1);
            color: #007aff;
        }
        
        .activity-content {
            flex: 1;
        }
        
        .activity-title {
            font-size: 1.4rem;
            font-weight: 500;
            color: #333;
            margin-bottom: 4px;
        }
        
        .activity-time {
            font-size: 1.2rem;
            color: #999;
        }
        
        /* Quick Actions */
        .quick-actions {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-top: 25px;
        }
        
        .quick-actions h3 {
            font-size: 1.8rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
        }
        
        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 15px;
        }
        
        .action-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .action-item:hover {
            background: #007aff;
            border-color: #007aff;
            transform: translateY(-3px);
        }
        
        .action-item:hover .action-icon,
        .action-item:hover .action-label {
            color: white;
        }
        
        .action-icon {
            font-size: 24px;
            color: #007aff;
            margin-bottom: 10px;
            transition: color 0.3s ease;
        }
        
        .action-label {
            font-size: 1.3rem;
            font-weight: 500;
            color: #333;
            transition: color 0.3s ease;
        }
        
        /* Dashboard Stats Summary */
        .stats-summary {
            background: linear-gradient(135deg, #1a2980 0%, #26d0ce 100%);
            color: white;
            border-radius: 12px;
            padding: 30px;
            margin-top: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .stats-summary h3 {
            font-size: 2rem;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        
        .summary-item {
            text-align: center;
            padding: 15px;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            backdrop-filter: blur(10px);
        }
        
        .summary-value {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .summary-label {
            font-size: 1.3rem;
            opacity: 0.9;
        }
        
        /* Currency Display */
        .currency-symbol {
            font-size: 1.8rem;
            font-weight: 600;
        }
        
        .amount {
            font-size: inherit;
            font-weight: inherit;
        }
        
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 15px;
            }
            
            .welcome-content h2 {
                font-size: 2.2rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .action-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .summary-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .welcome-card,
        .stat-card,
        .chart-container,
        .activity-container,
        .quick-actions,
        .stats-summary {
            animation: fadeIn 0.6s ease-out;
        }
        
        /* Stagger animation for stat cards */
        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }
        .stat-card:nth-child(5) { animation-delay: 0.5s; }
        .stat-card:nth-child(6) { animation-delay: 0.6s; }
        .stat-card:nth-child(7) { animation-delay: 0.7s; }
   </style>

</head>
<body>

<?php include '../components/admin_header.php'; ?>

<div class="dashboard-container">
    
    <!-- Welcome Section -->
    <div class="welcome-card">
        <div class="welcome-content">
            <h2>Welcome back, <?= htmlspecialchars($fetch_profile['name']); ?>! 👋</h2>
            <p>Here's what's happening with your store today. Manage your e-commerce efficiently.</p>
            <a href="update_profile.php" class="btn" style="background: white; color: #667eea; padding: 12px 24px;">
                <i class="fas fa-user-cog"></i> Update Profile
            </a>
        </div>
    </div>
    
    <!-- Statistics Grid -->
    <div class="stats-grid">
        <!-- Pending Orders -->
        <div class="stat-card pending">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-value">
                <span class="currency-symbol">Rs.</span>
                <span class="amount"><?= number_format($statistics['total_pendings'], 2); ?></span>
                <span style="font-size: 1.4rem; color: #999;">/-</span>
            </div>
            <div class="stat-label">Pending Revenue</div>
            <a href="placed_orders.php" class="stat-link">
                <i class="fas fa-external-link-alt"></i> View Details
            </a>
        </div>
        
        <!-- Completed Orders -->
        <div class="stat-card completed">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-value">
                <span class="currency-symbol">Rs.</span>
                <span class="amount"><?= number_format($statistics['total_completes'], 2); ?></span>
                <span style="font-size: 1.4rem; color: #999;">/-</span>
            </div>
            <div class="stat-label">Completed Revenue</div>
            <a href="placed_orders.php" class="stat-link">
                <i class="fas fa-external-link-alt"></i> View Details
            </a>
        </div>
        
        <!-- Total Orders -->
        <div class="stat-card orders">
            <div class="stat-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-value"><?= $statistics['orders_count']; ?></div>
            <div class="stat-label">Total Orders</div>
            <a href="placed_orders.php" class="stat-link">
                <i class="fas fa-external-link-alt"></i> Manage Orders
            </a>
        </div>
        
        <!-- Products -->
        <div class="stat-card products">
            <div class="stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-value"><?= $statistics['products_count']; ?></div>
            <div class="stat-label">Products Listed</div>
            <a href="products.php" class="stat-link">
                <i class="fas fa-external-link-alt"></i> Manage Products
            </a>
        </div>
        
        <!-- Users -->
        <div class="stat-card users">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-value"><?= $statistics['users_count']; ?></div>
            <div class="stat-label">Registered Users</div>
            <a href="users_accounts.php" class="stat-link">
                <i class="fas fa-external-link-alt"></i> View Users
            </a>
        </div>
        
        <!-- Admins -->
        <div class="stat-card admins">
            <div class="stat-icon">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="stat-value"><?= $statistics['admins_count']; ?></div>
            <div class="stat-label">Admin Accounts</div>
            <a href="admin_accounts.php" class="stat-link">
                <i class="fas fa-external-link-alt"></i> Manage Admins
            </a>
        </div>
        
        <!-- Messages -->
        <div class="stat-card messages">
            <div class="stat-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="stat-value"><?= $statistics['messages_count']; ?></div>
            <div class="stat-label">New Messages</div>
            <a href="messages.php" class="stat-link">
                <i class="fas fa-external-link-alt"></i> View Messages
            </a>
        </div>
    </div>
    
    <!-- Main Content Grid -->
    <div class="dashboard-grid">
        <!-- Left Column: Charts -->
        <div class="main-content">
            <!-- Revenue Chart -->
            <div class="chart-container">
                <div class="chart-header">
                    <h3>Monthly Revenue Analytics</h3>
                    <span style="font-size: 1.4rem; color: #666;">Year <?= date('Y'); ?></span>
                </div>
                <div style="height: 300px; position: relative;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
            
            <!-- Recent Orders -->
            <div class="chart-container">
                <div class="chart-header">
                    <h3>Recent Orders</h3>
                    <a href="placed_orders.php" class="stat-link">View All</a>
                </div>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8f9fa; border-radius: 8px;">
                                <th style="padding: 12px; text-align: left; font-weight: 600; color: #333;">Order ID</th>
                                <th style="padding: 12px; text-align: left; font-weight: 600; color: #333;">Customer</th>
                                <th style="padding: 12px; text-align: left; font-weight: 600; color: #333;">Amount</th>
                                <th style="padding: 12px; text-align: left; font-weight: 600; color: #333;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recent_orders)): ?>
                                <?php foreach ($recent_orders as $order): ?>
                                    <tr style="border-bottom: 1px solid #f0f0f0;">
                                        <td style="padding: 12px;">#<?= $order['id']; ?></td>
                                        <td style="padding: 12px;"><?= htmlspecialchars($order['name']); ?></td>
                                        <td style="padding: 12px;">
                                            <span style="font-weight: 600;">Rs.</span>
                                            <span style="font-weight: 600;"><?= number_format($order['total_price'], 2); ?></span>
                                            <span style="color: #999; font-size: 1.2rem;">/-</span>
                                        </td>
                                        <td style="padding: 12px;">
                                            <span style="padding: 4px 12px; border-radius: 20px; font-size: 1.2rem; font-weight: 500; 
                                                <?= $order['payment_status'] == 'completed' ? 'background: #d4edda; color: #155724;' : 
                                                   ($order['payment_status'] == 'pending' ? 'background: #fff3cd; color: #856404;' : 
                                                    'background: #f8d7da; color: #721c24;') ?>">
                                                <?= ucfirst($order['payment_status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="padding: 20px; text-align: center; color: #666;">No recent orders found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Right Column: Activity & Quick Actions -->
        <div class="sidebar-content">
            <!-- Activity Feed -->
            <div class="activity-container">
                <div class="activity-header">
                    <h3>Recent Activity</h3>
                    <i class="fas fa-history" style="color: #007aff;"></i>
                </div>
                <ul class="activity-list">
                    <?php if (!empty($recent_orders)): ?>
                        <?php foreach (array_slice($recent_orders, 0, 5) as $order): ?>
                            <li class="activity-item">
                                <div class="activity-icon order">
                                    <i class="fas fa-shopping-bag"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">
                                        New order #<?= $order['id']; ?> by <?= htmlspecialchars($order['name']); ?>
                                    </div>
                                    <div class="activity-time">
                                        <?= date('M d, Y', strtotime($order['placed_on'])); ?>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="activity-item">
                            <div class="activity-icon order">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-title">
                                    No recent activity
                                </div>
                                <div class="activity-time">
                                    Start getting orders!
                                </div>
                            </div>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
            
            <!-- Quick Actions -->
            <div class="quick-actions">
                <h3>Quick Actions</h3>
                <div class="action-grid">
                    <a href="products.php" class="action-item">
                        <div class="action-icon">
                            <i class="fas fa-plus-circle"></i>
                        </div>
                        <div class="action-label">Add Product</div>
                    </a>
                    <a href="placed_orders.php" class="action-item">
                        <div class="action-icon">
                            <i class="fas fa-truck"></i>
                        </div>
                        <div class="action-label">Manage Orders</div>
                    </a>
                    <a href="users_accounts.php" class="action-item">
                        <div class="action-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="action-label">View Users</div>
                    </a>
                    <a href="messages.php" class="action-item">
                        <div class="action-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div class="action-label">Messages</div>
                    </a>
                </div>
            </div>
            
            <!-- Stats Summary -->
            <div class="stats-summary">
                <h3>Performance Summary</h3>
                <div class="summary-grid">
                    <div class="summary-item">
                        <div class="summary-value"><?= $statistics['orders_count']; ?></div>
                        <div class="summary-label">Total Orders</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-value">
                            <span style="font-size: 1.8rem;">Rs.</span>
                            <span><?= number_format($statistics['total_completes'] + $statistics['total_pendings'], 2); ?></span>
                        </div>
                        <div class="summary-label">Total Revenue</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-value"><?= $statistics['users_count']; ?></div>
                        <div class="summary-label">Customers</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-value"><?= $statistics['messages_count']; ?></div>
                        <div class="summary-label">Support Tickets</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script src="../js/admin_script.js"></script>

<script>
// Revenue Chart
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('revenueChart').getContext('2d');
    
    const revenueChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($months); ?>,
            datasets: [
                {
                    label: 'Revenue (Rs.)',
                    data: <?= json_encode($monthly_revenue); ?>,
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Orders',
                    data: <?= json_encode($monthly_orders); ?>,
                    borderColor: '#34c759',
                    backgroundColor: 'rgba(52, 199, 89, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    hidden: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label.includes('Revenue')) {
                                return label + ': Rs.' + context.parsed.y.toFixed(2);
                            }
                            return label + ': ' + context.parsed.y;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        drawBorder: false
                    },
                    ticks: {
                        callback: function(value) {
                            return 'Rs.' + value;
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
    
    // Add theme toggle functionality
    const themeToggle = document.createElement('div');
    themeToggle.className = 'theme-toggle';
    themeToggle.innerHTML = `
        <button class="theme-toggle-btn" id="themeToggle">
            <i class="fas fa-moon"></i>
        </button>
    `;
    document.body.appendChild(themeToggle);
    
    const themeBtn = document.getElementById('themeToggle');
    const themeIcon = themeBtn.querySelector('i');
    
    // Check saved theme
    const savedTheme = localStorage.getItem('adminTheme') || 'dark';
    if (savedTheme === 'light') {
        document.body.classList.add('light-theme');
        themeIcon.className = 'fas fa-sun';
    } else {
        themeIcon.className = 'fas fa-moon';
    }
    
    // Toggle theme
    themeBtn.addEventListener('click', function() {
        document.body.classList.toggle('light-theme');
        
        if (document.body.classList.contains('light-theme')) {
            localStorage.setItem('adminTheme', 'light');
            themeIcon.className = 'fas fa-sun';
        } else {
            localStorage.setItem('adminTheme', 'dark');
            themeIcon.className = 'fas fa-moon';
        }
    });
    
    // Animate stat cards on scroll
    const statCards = document.querySelectorAll('.stat-card');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, {
        threshold: 0.1
    });
    
    statCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });
});
</script>

</body>
</html>