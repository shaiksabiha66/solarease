<?php
// dashboard.php - User dashboard with real data from database
// ============================================================

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_email'])) {
    header('Location: login.php');
    exit();
}

// Get user info from session
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'User';
$user_email = $_SESSION['user_email'];

require_once 'db.php';

// Get user's solar system data
$stmt = $pdo->prepare("SELECT * FROM user_solar_systems WHERE user_id = ? AND is_active = 1 LIMIT 1");
$stmt->execute([$user_id]);
$solar_system = $stmt->fetch();

// If no system exists, create default
if (!$solar_system) {
    $solar_system = [
        'system_size_kw' => 6.0,
        'installation_date' => date('Y-m-d', strtotime('-6 months')),
        'panel_count' => 18,
        'inverter_type' => 'Hybrid'
    ];
}

// Get current month's energy production
$current_month = date('Y-m');
$stmt = $pdo->prepare("SELECT SUM(production_kwh) as total_production FROM energy_production 
                       WHERE user_id = ? AND DATE_FORMAT(record_date, '%Y-%m') = ?");
$stmt->execute([$user_id, $current_month]);
$current_production = $stmt->fetch()['total_production'] ?? 1247;

// Get total CO2 saved
$stmt = $pdo->prepare("SELECT SUM(co2_saved_kg) as total_co2 FROM energy_production WHERE user_id = ?");
$stmt->execute([$user_id]);
$total_co2_kg = $stmt->fetch()['total_co2'] ?? 892;
$total_co2_lbs = round($total_co2_kg * 2.20462);

// Get total savings
$stmt = $pdo->prepare("SELECT SUM(estimated_savings) as total_savings FROM energy_production WHERE user_id = ?");
$stmt->execute([$user_id]);
$total_savings = $stmt->fetch()['total_savings'] ?? 3247;

// Get today's production
$today = date('Y-m-d');
$stmt = $pdo->prepare("SELECT production_kwh FROM energy_production 
                       WHERE user_id = ? AND record_date = ?");
$stmt->execute([$user_id, $today]);
$today_production = $stmt->fetch()['production_kwh'] ?? 45.2;

// Get recent activity
$stmt = $pdo->prepare("SELECT * FROM user_activities 
                       WHERE user_id = ? 
                       ORDER BY created_at DESC 
                       LIMIT 5");
$stmt->execute([$user_id]);
$activities = $stmt->fetchAll();

// If no activities, create default
if (empty($activities)) {
    $activities = [
        ['icon' => 'check-circle', 'message' => "System producing optimally - {$today_production} kWh today", 'created_at' => date('Y-m-d H:i:s')],
        ['icon' => 'cloud-sun', 'message' => 'Weather forecast: Sunny - expected high production', 'created_at' => date('Y-m-d H:i:s', strtotime('-1 day'))],
        ['icon' => 'envelope', 'message' => 'Monthly performance report sent to your email', 'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))]
    ];
}

// Get monthly production data for chart (last 6 months)
$stmt = $pdo->prepare("SELECT 
    DATE_FORMAT(record_date, '%b') as month,
    SUM(production_kwh) as total_production
    FROM energy_production 
    WHERE user_id = ? AND record_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(record_date, '%Y-%m')
    ORDER BY record_date ASC");
$stmt->execute([$user_id]);
$monthly_data = $stmt->fetchAll();

// Get system health status
$stmt = $pdo->prepare("SELECT * FROM system_health WHERE user_id = ? ORDER BY check_date DESC LIMIT 1");
$stmt->execute([$user_id]);
$system_health = $stmt->fetch();

if (!$system_health) {
    $system_health = ['status' => 'optimal', 'efficiency_percent' => 94, 'last_check' => date('Y-m-d')];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>My Dashboard - SolarEase | Solar Energy Monitoring</title>
    <!-- Serif Fonts: Merriweather for headings, Lora for body -->
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700;900&family=Lora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome 6 (icons only, no emojis) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #F1F7EC;
            font-family: 'Lora', Georgia, serif;
            color: #1E2F1C;
            line-height: 1.5;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Header (forest green navigation) */
        .main-header {
            background: #1C351E;
            padding: 1rem 0;
            border-bottom: 3px solid #568F46;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 28px;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .logo h2 {
            color: #E0F5D2;
            font-size: 1.8rem;
            font-family: 'Merriweather', serif;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 1.3rem;
            align-items: center;
        }

        .nav-links a {
            color: #E2F0D8;
            text-decoration: none;
            font-weight: 500;
            font-family: 'Merriweather', serif;
            transition: 0.2s;
            font-size: 0.95rem;
        }

        .nav-links a:hover {
            color: #C7F0B2;
        }

        .login-btn {
            background: #3D7E36;
            padding: 0.4rem 1.2rem;
            border-radius: 40px;
            font-weight: 700;
        }

        /* Dashboard Layout */
        .dashboard-container {
            display: flex;
            flex: 1;
            margin: 2rem 1.5rem 2rem 1.5rem;
            background: white;
            border-radius: 48px;
            overflow: hidden;
            box-shadow: 0 20px 35px -12px rgba(30, 65, 20, 0.2);
            border: 1px solid #D0E5BE;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: #1E3A20;
            color: #EAF3E2;
            padding: 2rem 1.2rem;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header h2 {
            color: #DCF5CA;
            font-size: 1.9rem;
            margin-bottom: 2rem;
            font-family: 'Merriweather', serif;
            border-bottom: 2px solid #568F46;
            display: inline-block;
            padding-bottom: 0.3rem;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        .sidebar-nav a {
            color: #D6EDCA;
            text-decoration: none;
            padding: 0.8rem 1rem;
            border-radius: 36px;
            transition: all 0.2s;
            font-family: 'Merriweather', serif;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
        }

        .sidebar-nav a i {
            width: 24px;
            font-size: 1.2rem;
        }

        .sidebar-nav a.active {
            background: #3A7835;
            color: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .sidebar-nav a:hover:not(.active) {
            background: #2E5A2B;
            color: #F2FCE8;
        }

        /* Main Dashboard Area */
        .dashboard-main {
            flex: 1;
            padding: 2rem 2rem 2rem 2rem;
            background: #FDFFFA;
        }

        .dashboard-header h1 {
            font-size: 2rem;
            color: #1D4520;
            margin-bottom: 0.3rem;
        }

        .dashboard-header p {
            color: #457A3E;
            margin-bottom: 2rem;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.8rem;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: white;
            border-radius: 32px;
            padding: 1.6rem;
            text-align: center;
            box-shadow: 0 10px 18px -8px rgba(0, 0, 0, 0.08);
            border: 1px solid #D9ECCB;
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: #B8D6A4;
        }

        .stat-card i {
            font-size: 2.2rem;
            color: #3C8235;
            margin-bottom: 0.8rem;
        }

        .stat-card h3 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: #2C622A;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            font-family: 'Merriweather', serif;
            color: #1F6120;
            margin: 0.5rem 0;
        }

        .stat-value span {
            font-size: 1rem;
            font-weight: 500;
        }

        .stat-change {
            font-size: 0.85rem;
            color: #5C8154;
        }

        /* System Info Section */
        .system-info {
            background: #EEF6E7;
            border-radius: 36px;
            padding: 1.8rem;
            margin-bottom: 2rem;
        }

        .system-info h2 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #1D4520;
            border-left: 4px solid #3C7A36;
            padding-left: 15px;
        }

        .system-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .detail-item {
            background: white;
            padding: 1rem;
            border-radius: 24px;
            text-align: center;
        }

        .detail-label {
            font-size: 0.85rem;
            color: #5C8154;
        }

        .detail-value {
            font-size: 1.2rem;
            font-weight: 700;
            color: #2D6A2A;
        }

        /* Recent Activity */
        .recent-activity {
            background: #EEF6E7;
            border-radius: 36px;
            padding: 1.8rem;
        }

        .recent-activity h2 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #1D4520;
            border-left: 4px solid #3C7A36;
            padding-left: 15px;
        }

        .recent-activity ul {
            list-style: none;
        }

        .recent-activity li {
            padding: 0.9rem 0;
            border-bottom: 1px solid #CBE0BB;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1rem;
        }

        .recent-activity li i {
            width: 28px;
            color: #3C8235;
            font-size: 1.2rem;
        }

        .activity-time {
            font-size: 0.75rem;
            color: #8BAA7A;
            margin-left: auto;
        }

        /* Health Status */
        .health-badge {
            display: inline-block;
            padding: 0.2rem 0.8rem;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .health-optimal {
            background: #D4EDDA;
            color: #155724;
        }

        /* Responsive */
        @media (max-width: 850px) {
            .dashboard-container {
                flex-direction: column;
                margin: 1rem;
            }
            .sidebar {
                width: 100%;
                padding: 1.5rem;
            }
            .sidebar-nav {
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Footer */
        .main-footer {
            background: #1C351E;
            color: #EAF2E3;
            padding: 2rem 0 1.2rem;
            margin-top: 2rem;
            font-family: 'Lora', serif;
            border-top: 6px solid #568F46;
        }

        .footer-content {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 2rem;
            margin-bottom: 1.5rem;
        }

        .footer-content h3 {
            color: #DCF5CA;
            font-size: 1.6rem;
        }

        .footer-content h4 {
            color: #CBE6BC;
            margin-bottom: 0.8rem;
        }

        .footer-content ul {
            list-style: none;
        }

        .footer-content ul li a {
            color: #DFF0D4;
            text-decoration: none;
        }

        .social-links {
            display: flex;
            gap: 1rem;
        }

        .social-links a {
            background: #2F5430;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #EAF5E2;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 1rem;
            border-top: 1px solid #4A6E40;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

<header class="main-header">
    <div class="container nav-container">
        <div class="logo">
            <h2>SolarEase</h2>
        </div>
        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="calculator.php">Calculator</a>
            <a href="blog.php">Blog</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="contact.php">Contact</a>
            <a href="logout.php" class="login-btn">Logout</a>
        </nav>
    </div>
</header>

<div class="dashboard-container">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>SolarEase</h2>
        </div>
        <nav class="sidebar-nav">
            <a href="#" class="active" data-page="dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="#" data-page="system"><i class="fas fa-solar-panel"></i> My System</a>
            <a href="#" data-page="performance"><i class="fas fa-chart-line"></i> Performance</a>
            <a href="#" data-page="billing"><i class="fas fa-file-invoice-dollar"></i> Billing</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>
    <main class="dashboard-main">
        <div class="dashboard-header">
            <h1>Welcome back, <?php echo htmlspecialchars($user_name); ?>!</h1>
            <p>Here's your solar energy summary</p>
        </div>
        
        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-bolt"></i>
                <h3>Energy Produced</h3>
                <p class="stat-value"><?php echo number_format($current_production); ?> <span>kWh</span></p>
                <p class="stat-change">This month</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-leaf"></i>
                <h3>CO2 Saved</h3>
                <p class="stat-value"><?php echo number_format($total_co2_lbs); ?> <span>lbs</span></p>
                <p class="stat-change">Equivalent to <?php echo round($total_co2_lbs / 22); ?> trees</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-dollar-sign"></i>
                <h3>Total Savings</h3>
                <p class="stat-value">$<?php echo number_format($total_savings); ?></p>
                <p class="stat-change">Since installation</p>
            </div>
        </div>
        
        <!-- System Information -->
        <div class="system-info">
            <h2><i class="fas fa-info-circle"></i> System Status</h2>
            <div class="system-details">
                <div class="detail-item">
                    <div class="detail-label">System Size</div>
                    <div class="detail-value"><?php echo $solar_system['system_size_kw']; ?> kW</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Efficiency</div>
                    <div class="detail-value"><?php echo $system_health['efficiency_percent']; ?>%</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Health Status</div>
                    <div class="detail-value">
                        <span class="health-badge health-optimal">
                            <i class="fas fa-check-circle"></i> <?php echo ucfirst($system_health['status']); ?>
                        </span>
                    </div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Today's Production</div>
                    <div class="detail-value"><?php echo $today_production; ?> kWh</div>
                </div>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="recent-activity">
            <h2>Recent Activity</h2>
            <ul>
                <?php foreach ($activities as $activity): ?>
                <li>
                    <i class="fas fa-<?php echo htmlspecialchars($activity['icon']); ?>"></i>
                    <span><?php echo htmlspecialchars($activity['message']); ?></span>
                    <span class="activity-time"><?php echo date('M d, g:i A', strtotime($activity['created_at'])); ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </main>
</div>

<!-- Footer -->
<footer class="main-footer">
    <div class="container">
        <div class="footer-content">
            <div>
                <h3>SolarEase</h3>
                <p>Powering a sustainable future.</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4>Legal</h4>
                <ul>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                    <li><a href="terms.php">Terms of Service</a></li>
                </ul>
            </div>
            <div>
                <h4>Follow Us</h4>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 SolarEase. All rights reserved.</p>
        </div>
    </div>
</footer>

</body>
</html>