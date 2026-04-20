<?php
// calculator.php - Solar Savings Calculator with PHP and Database Integration
// ============================================================================

session_start();

// Check if user is logged in (optional - for saving calculations)
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? ($_SESSION['user_name'] ?? 'User') : null;
$user_id = $is_logged_in ? $_SESSION['user_id'] : null;

// Default calculation values
$monthly_bill = 150;
$sunlight_hours = 6;
$system_size = 6;
$monthly_savings = 0;
$yearly_savings = 0;
$total_savings = 0;
$roi = 0;
$annual_production = 0;
$system_cost = 0;

// Handle calculation from POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $monthly_bill = floatval($_POST['electricity_bill'] ?? 150);
    $sunlight_hours = floatval($_POST['sunlight_hours'] ?? 6);
    $system_size = floatval($_POST['system_size'] ?? 6);
    
    // Perform calculation
    $annual_production = $system_size * $sunlight_hours * 365 * 0.85;
    
    // Estimate cost per kWh
    $monthly_kwh_usage = 900; // reference average
    if ($monthly_bill > 0) {
        $monthly_kwh_usage = max(300, $monthly_bill / 0.13);
    }
    $cost_per_kwh = $monthly_bill > 0 ? $monthly_bill / $monthly_kwh_usage : 0.13;
    
    $yearly_savings = $annual_production * $cost_per_kwh;
    $monthly_savings = $yearly_savings / 12;
    $total_savings = $yearly_savings * 20;
    $system_cost = $system_size * 2800; // $2.8 per watt
    $roi = $system_cost > 0 ? ($yearly_savings / $system_cost) * 100 : 0;
    
    // Save calculation to database if user is logged in
    if ($is_logged_in && $user_id) {
        require_once 'db.php';
        
        $stmt = $pdo->prepare("INSERT INTO solar_calculations 
            (user_id, monthly_bill, sunlight_hours, system_size_kw, annual_production_kwh, 
             yearly_savings, monthly_savings, total_savings_20yr, roi_percent, system_cost, 
             calculated_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        
        $stmt->execute([
            $user_id, $monthly_bill, $sunlight_hours, $system_size,
            $annual_production, $yearly_savings, $monthly_savings, 
            $total_savings, $roi, $system_cost
        ]);
    }
} else {
    // Default calculation on page load
    $annual_production = $system_size * $sunlight_hours * 365 * 0.85;
    $monthly_kwh_usage = 900;
    $cost_per_kwh = $monthly_bill / $monthly_kwh_usage;
    $yearly_savings = $annual_production * $cost_per_kwh;
    $monthly_savings = $yearly_savings / 12;
    $total_savings = $yearly_savings * 20;
    $system_cost = $system_size * 2800;
    $roi = $system_cost > 0 ? ($yearly_savings / $system_cost) * 100 : 0;
}

// Fetch solar tips from database
require_once 'db.php';
$tips_query = "SELECT id, tip_text FROM solar_tips WHERE is_active = 1 ORDER BY RAND() LIMIT 1";
$tips_result = $pdo->query($tips_query);
$random_tip = $tips_result->fetch();

// If no tips in database, use default
if (!$random_tip) {
    $random_tip = ['tip_text' => 'Solar panels can reduce your carbon footprint by up to 3-4 tons of CO2 annually!'];
}

// Get average savings statistics
$avg_stats_query = "SELECT 
    AVG(yearly_savings) as avg_yearly_savings,
    AVG(roi_percent) as avg_roi,
    COUNT(*) as total_calculations
    FROM solar_calculations";
$avg_stats = $pdo->query($avg_stats_query)->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Solar Savings Calculator - SolarEase | Estimate Your Green Savings</title>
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
            background: #F5F9EF;
            font-family: 'Lora', Georgia, serif;
            color: #1E2F1C;
            line-height: 1.5;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 28px;
        }

        /* Typography - Serif First */
        h1, h2, h3, h4, .serif-heavy {
            font-family: 'Merriweather', Georgia, serif;
            font-weight: 700;
            letter-spacing: -0.2px;
        }

        h1 {
            font-size: 2.8rem;
            font-weight: 900;
            color: #1D4520;
            margin-bottom: 0.75rem;
        }

        h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: #1E4A1F;
        }

        h3 {
            font-size: 1.5rem;
            color: #2C622A;
            margin-bottom: 1rem;
        }

        p {
            font-size: 1rem;
            color: #2C4028;
        }

        /* Header styling (forest green navigation) */
        .main-header {
            background: #1C351E;
            padding: 1rem 0;
            border-bottom: 3px solid #568F46;
            position: sticky;
            top: 0;
            z-index: 100;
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
            transform: translateY(-1px);
        }

        .login-btn {
            background: #3D7E36;
            padding: 0.4rem 1.2rem;
            border-radius: 40px;
            font-weight: 700;
        }

        .login-btn:hover {
            background: #569F46;
        }

        .user-greeting {
            color: #C7F0B2;
            font-size: 0.9rem;
            margin-left: 0.5rem;
        }

        /* Page Header */
        .page-header {
            background: linear-gradient(115deg, #E8F2DE 0%, #D0E3C0 100%);
            padding: 3rem 0 2.5rem;
            text-align: center;
            border-bottom: 1px solid #C2DBB0;
        }

        .page-header p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
            color: #2B5327;
        }

        /* Calculator Section */
        .calculator-section {
            padding: 4rem 0 4rem;
        }

        .calculator-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 2.5rem;
            background: white;
            border-radius: 48px;
            padding: 2rem 2rem 2.5rem;
            box-shadow: 0 20px 35px -14px rgba(30, 70, 20, 0.2);
            border: 1px solid #CFE3BE;
        }

        .calculator-form {
            flex: 1.2;
            background: #F9FDF5;
            border-radius: 36px;
            padding: 1.8rem;
        }

        .calculator-results {
            flex: 1;
            background: #EEF6E7;
            border-radius: 36px;
            padding: 1.8rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-group {
            margin-bottom: 1.6rem;
        }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-family: 'Merriweather', serif;
            margin-bottom: 0.5rem;
            color: #2C5827;
        }

        input, select {
            width: 100%;
            padding: 0.8rem 1rem;
            font-family: 'Lora', serif;
            font-size: 1rem;
            border: 1.5px solid #D0E5BE;
            border-radius: 48px;
            background: white;
            transition: 0.2s;
        }

        input:focus, select:focus {
            border-color: #46823B;
            outline: none;
            box-shadow: 0 0 0 3px rgba(70, 130, 59, 0.2);
        }

        input[type="range"] {
            padding: 0;
            accent-color: #2D6A2A;
        }

        #systemSizeValue {
            display: inline-block;
            margin-top: 0.5rem;
            font-weight: 600;
            background: #E3F0D9;
            padding: 0.2rem 1rem;
            border-radius: 40px;
            font-size: 0.9rem;
        }

        .btn-primary {
            background: #2D6A2A;
            color: white;
            border: none;
            padding: 0.9rem 1.8rem;
            font-size: 1rem;
            font-family: 'Merriweather', serif;
            font-weight: 700;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.2s;
            width: 100%;
        }

        .btn-primary:hover {
            background: #1F5620;
            transform: translateY(-2px);
            box-shadow: 0 8px 14px -6px #2C6E2A;
        }

        .result-card {
            background: white;
            border-radius: 32px;
            padding: 1.5rem;
            margin-top: 0.5rem;
        }

        .result-card p {
            margin: 1rem 0;
            font-size: 1.1rem;
            border-bottom: 1px dashed #C8DFB6;
            padding-bottom: 0.5rem;
        }

        .result-card strong {
            color: #2A7025;
            font-size: 1.3rem;
            font-family: 'Merriweather', serif;
        }

        /* Extra green information sections */
        .green-tips {
            background: #EAF2E2;
            border-radius: 48px;
            padding: 2rem;
            margin-top: 2rem;
            text-align: center;
        }

        .green-tips h3 {
            margin-bottom: 0.5rem;
        }

        .stats-banner {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            justify-content: center;
            margin-top: 2rem;
        }

        .stat-item {
            background: white;
            padding: 1rem 1.5rem;
            border-radius: 60px;
            text-align: center;
            flex: 1;
            min-width: 150px;
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 800;
            color: #2D6A2A;
            font-family: 'Merriweather', serif;
        }

        .saved-calc-note {
            background: #FFF8E1;
            border-radius: 24px;
            padding: 1rem;
            margin-top: 1rem;
            font-size: 0.85rem;
            text-align: center;
        }

        /* Footer (forest green) */
        .main-footer {
            background: #1C351E;
            color: #EAF2E3;
            padding: 3rem 0 1.2rem;
            margin-top: 2rem;
            font-family: 'Lora', serif;
            border-top: 6px solid #568F46;
        }

        .footer-content {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-content h3 {
            color: #DCF5CA;
            font-size: 1.9rem;
            margin-bottom: 0.3rem;
        }

        .footer-content h4 {
            color: #CBE6BC;
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }

        .footer-content ul {
            list-style: none;
        }

        .footer-content ul li {
            margin-bottom: 0.65rem;
        }

        .footer-content ul li a {
            color: #DFF0D4;
            text-decoration: none;
            transition: 0.2s;
            border-bottom: 1px dotted transparent;
        }

        .footer-content ul li a:hover {
            color: white;
            border-bottom: 1px dotted #B8DA9C;
        }

        .social-links {
            display: flex;
            gap: 1.2rem;
            margin-top: 0.6rem;
        }

        .social-links a {
            background: #2F5430;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #EAF5E2;
            font-size: 1.2rem;
            transition: all 0.2s;
        }

        .social-links a:hover {
            background: #568F46;
            transform: scale(1.08);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 1.8rem;
            border-top: 1px solid #4A6E40;
            font-size: 0.85rem;
        }

        @media (max-width: 850px) {
            .calculator-wrapper { flex-direction: column; }
            .nav-container { flex-direction: column; text-align: center; }
            .nav-links { justify-content: center; }
            h1 { font-size: 2rem; }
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
            <?php if ($is_logged_in): ?>
                <a href="dashboard.php" class="login-btn">Dashboard</a>
                <span class="user-greeting">Hi, <?php echo htmlspecialchars($user_name); ?></span>
            <?php else: ?>
                <a href="login.php" class="login-btn">Login</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main>
    <section class="page-header">
        <div class="container">
            <h1>Solar Savings Calculator</h1>
            <p>Estimate your potential savings with solar energy.</p>
        </div>
    </section>

    <section class="calculator-section">
        <div class="container">
            <div class="calculator-wrapper">
                <div class="calculator-form">
                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" id="calculatorForm">
                        <div class="form-group">
                            <label><i class="fas fa-dollar-sign"></i> Average Monthly Electricity Bill ($)</label>
                            <input type="number" name="electricity_bill" id="electricityBill" placeholder="e.g., 150" value="<?php echo $monthly_bill; ?>" step="10" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-sun"></i> Sunlight Hours per Day</label>
                            <select name="sunlight_hours" id="sunlightHours">
                                <option value="3" <?php echo $sunlight_hours == 3 ? 'selected' : ''; ?>>Low (3 hours)</option>
                                <option value="4.5" <?php echo $sunlight_hours == 4.5 ? 'selected' : ''; ?>>Average (4.5 hours)</option>
                                <option value="6" <?php echo $sunlight_hours == 6 ? 'selected' : ''; ?>>Good (6 hours)</option>
                                <option value="7.5" <?php echo $sunlight_hours == 7.5 ? 'selected' : ''; ?>>Excellent (7.5 hours)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-home"></i> System Size (kW)</label>
                            <input type="range" name="system_size" id="systemSize" min="3" max="15" step="1" value="<?php echo $system_size; ?>">
                            <span id="systemSizeValue"><?php echo $system_size; ?> kW</span>
                        </div>
                        <button type="submit" class="btn btn-primary">Calculate Savings</button>
                    </form>
                </div>
                <div class="calculator-results" id="results">
                    <h3>Your Estimated Savings</h3>
                    <div class="result-card">
                        <p>Monthly Savings: <strong id="monthlySavings">$<?php echo number_format($monthly_savings, 0); ?></strong></p>
                        <p>Yearly Savings: <strong id="yearlySavings">$<?php echo number_format($yearly_savings, 0); ?></strong></p>
                        <p>20-Year Savings: <strong id="totalSavings">$<?php echo number_format($total_savings, 0); ?></strong></p>
                        <p>ROI: <strong id="roi"><?php echo number_format($roi, 1); ?>%</strong></p>
                        <p>System Cost Estimate: <strong>$<?php echo number_format($system_cost, 0); ?></strong></p>
                    </div>
                    <?php if ($is_logged_in): ?>
                        <div class="saved-calc-note">
                            <i class="fas fa-save"></i> This calculation has been saved to your account.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Statistics Banner -->
            <?php if ($avg_stats && $avg_stats['total_calculations'] > 0): ?>
            <div class="stats-banner">
                <div class="stat-item">
                    <div class="stat-number"><?php echo round($avg_stats['avg_yearly_savings']); ?></div>
                    <div>Avg Yearly Savings</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo round($avg_stats['avg_roi'], 1); ?>%</div>
                    <div>Avg ROI</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $avg_stats['total_calculations']; ?></div>
                    <div>Calculations Done</div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Green Tips -->
            <div class="green-tips">
                <h3><i class="fas fa-leaf"></i> <?php echo htmlspecialchars($random_tip['tip_text']); ?></h3>
                <p>Our calculator provides realistic estimates based on average solar production. Actual savings depend on local utility rates and incentives. SolarEase offers free professional assessment.</p>
            </div>
        </div>
    </section>
</main>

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

<!-- JavaScript for real-time updates -->
<script>
    (function() {
        const billInput = document.getElementById('electricityBill');
        const sunlightSelect = document.getElementById('sunlightHours');
        const systemSizeSlider = document.getElementById('systemSize');
        const sizeSpan = document.getElementById('systemSizeValue');
        const form = document.getElementById('calculatorForm');
        
        const monthlySpan = document.getElementById('monthlySavings');
        const yearlySpan = document.getElementById('yearlySavings');
        const totalSpan = document.getElementById('totalSavings');
        const roiSpan = document.getElementById('roi');
        
        function updateSizeLabel() {
            if (systemSizeSlider) {
                sizeSpan.innerText = systemSizeSlider.value + ' kW';
            }
        }
        
        function calculateRealTime() {
            let bill = parseFloat(billInput.value);
            if (isNaN(bill) || bill < 0) bill = 0;
            const sunHours = parseFloat(sunlightSelect.value);
            const systemKW = parseFloat(systemSizeSlider.value);
            
            const annualProductionKwh = systemKW * sunHours * 365 * 0.85;
            let monthlyKwhUsage = 900;
            if (bill > 0) {
                monthlyKwhUsage = Math.max(300, (bill / 0.13));
            }
            const costPerKwh = bill > 0 ? bill / monthlyKwhUsage : 0.13;
            const annualSavings = annualProductionKwh * costPerKwh;
            const monthlySavings = annualSavings / 12;
            const twentyYearSavings = annualSavings * 20;
            const systemCost = systemKW * 2800;
            const roi = systemCost > 0 ? (annualSavings / systemCost) * 100 : 0;
            
            monthlySpan.innerText = '$' + Math.round(monthlySavings);
            yearlySpan.innerText = '$' + Math.round(annualSavings);
            totalSpan.innerText = '$' + Math.round(twentyYearSavings);
            roiSpan.innerText = roi.toFixed(1) + '%';
        }
        
        if (systemSizeSlider) {
            systemSizeSlider.addEventListener('input', function() {
                updateSizeLabel();
                calculateRealTime();
            });
        }
        if (billInput) billInput.addEventListener('input', calculateRealTime);
        if (sunlightSelect) sunlightSelect.addEventListener('change', calculateRealTime);
        
        updateSizeLabel();
        
        // Also update on form submit to ensure server gets latest values
        if (form) {
            form.addEventListener('submit', function() {
                // Ensure slider value is sent
                if (systemSizeSlider) {
                    let hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'system_size';
                    hiddenInput.value = systemSizeSlider.value;
                    form.appendChild(hiddenInput);
                }
            });
        }
    })();
</script>
</body>
</html>