<?php
// schemes.php - Government Schemes page with dynamic content
// ===========================================================

session_start();

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? ($_SESSION['user_name'] ?? 'User') : null;

require_once 'db.php';

// Fetch page header content
$header_query = "SELECT * FROM page_headers WHERE page_name = 'schemes' AND is_active = 1 LIMIT 1";
$header = $pdo->query($header_query)->fetch();

if (!$header) {
    $header = [
        'title' => 'Government Schemes',
        'subtitle' => 'Get subsidy up to 40% for rooftop solar. Explore financial incentives and make solar affordable for your home or business.'
    ];
}

// Fetch all schemes
$schemes_query = "SELECT * FROM government_schemes WHERE is_active = 1 ORDER BY display_order";
$schemes = $pdo->query($schemes_query)->fetchAll();

// If no schemes in database, use defaults
if (empty($schemes)) {
    $schemes = [
        ['icon' => 'home', 'title' => 'Rooftop Solar Subsidy', 'subsidy_text' => 'Up to 40% Subsidy', 'description' => 'Government-backed subsidy for residential rooftop solar installations. Available for systems up to 10 kW capacity.', 'benefits' => 'Reduced upfront cost, net metering benefits, 25-year panel warranty support.', 'button_text' => 'Check Eligibility', 'button_link' => 'contact.php'],
        ['icon' => 'building', 'title' => 'Commercial Solar Incentive', 'subsidy_text' => '30% Accelerated Depreciation', 'description' => 'Tax benefits and capital subsidies for businesses, industries, and commercial establishments installing solar power.', 'benefits' => '30% depreciation benefit, low-interest green loans, carbon credits.', 'button_text' => 'Learn More', 'button_link' => 'contact.php'],
        ['icon' => 'charging-station', 'title' => 'Solar EV Charging Scheme', 'subsidy_text' => 'Subsidy on EV + Solar', 'description' => 'Combine solar rooftop with EV charging infrastructure. Special rebates for residential and public charging stations.', 'benefits' => 'Additional 20% subsidy on solar EV chargers, priority grid connectivity.', 'button_text' => 'Get Details', 'button_link' => 'contact.php'],
        ['icon' => 'leaf', 'title' => 'Green Energy Certificate Program', 'subsidy_text' => 'Tradable Certificates', 'description' => 'Earn Renewable Energy Certificates (RECs) for every unit of solar power generated. Sell certificates for additional revenue.', 'benefits' => 'Additional income stream, corporate ESG compliance, green branding.', 'button_text' => 'Register Interest', 'button_link' => 'contact.php'],
        ['icon' => 'tint', 'title' => 'Solar Water Heating Rebate', 'subsidy_text' => 'Up to 25% Rebate', 'description' => 'Financial incentive for installing solar thermal water heating systems in residential and hospitality sectors.', 'benefits' => 'Reduced LPG/electricity bills, fast payback period, eco-friendly solution.', 'button_text' => 'Claim Rebate', 'button_link' => 'contact.php'],
        ['icon' => 'university', 'title' => 'Agricultural Solar Pump Scheme', 'subsidy_text' => '60% Subsidy for Farmers', 'description' => 'Solar-powered irrigation pumps for farmers. Reduce dependency on diesel and grid electricity.', 'benefits' => 'Free solar pump for eligible farmers, long-term savings, reliable water supply.', 'button_text' => 'Apply Now', 'button_link' => 'contact.php'],
        ['icon' => 'city', 'title' => 'Community Solar Garden Scheme', 'subsidy_text' => 'Shared Solar Subscription', 'description' => 'For renters and apartments — subscribe to a shared solar farm and get credits on electricity bills.', 'benefits' => 'No rooftop needed, flexible subscription, government-backed virtual net metering.', 'button_text' => 'Find Solar Gardens', 'button_link' => 'contact.php'],
        ['icon' => 'battery-full', 'title' => 'Battery Storage Incentive', 'subsidy_text' => '20% on Storage Systems', 'description' => 'Subsidy for adding battery storage to existing solar systems. Encourages energy resilience and peak load shifting.', 'benefits' => 'Backup power during outages, time-of-use savings, grid stability support.', 'button_text' => 'Get Quote', 'button_link' => 'contact.php']
    ];
}

// Fetch eligibility criteria
$eligibility_query = "SELECT * FROM eligibility_criteria WHERE is_active = 1 ORDER BY display_order";
$eligibility_items = $pdo->query($eligibility_query)->fetchAll();

if (empty($eligibility_items)) {
    $eligibility_items = [
        ['criteria' => 'Indian residents & citizens'],
        ['criteria' => 'Valid electricity connection'],
        ['criteria' => 'Rooftop ownership or NOC'],
        ['criteria' => 'Installed by empaneled vendors'],
        ['criteria' => 'System size up to 10 kW for residential'],
        ['criteria' => 'No pending electricity dues']
    ];
}

// Fetch CTA section
$cta_query = "SELECT * FROM cta_section WHERE page_name = 'schemes' AND is_active = 1 LIMIT 1";
$cta = $pdo->query($cta_query)->fetch();

if (!$cta) {
    $cta = [
        'title' => 'Need help applying for subsidies?',
        'subtitle' => 'Our experts will guide you through the entire application process and maximize your savings.',
        'button_text' => 'Schedule Free Consultation',
        'button_link' => 'contact.php'
    ];
}

// Fetch navigation menu items
$nav_query = "SELECT * FROM navigation_menu WHERE is_active = 1 ORDER BY display_order";
$nav_items = $pdo->query($nav_query)->fetchAll();

// Fetch footer links
$footer_links_query = "SELECT * FROM footer_links WHERE is_active = 1 ORDER BY category, display_order";
$footer_links = $pdo->query($footer_links_query)->fetchAll();
$footer_links_by_category = [];
foreach ($footer_links as $link) {
    $footer_links_by_category[$link['category']][] = $link;
}

// Fetch social links
$social_links_query = "SELECT * FROM social_links WHERE is_active = 1 ORDER BY display_order";
$social_links = $pdo->query($social_links_query)->fetchAll();

// Fetch company info
$company_query = "SELECT * FROM company_info WHERE is_active = 1 LIMIT 1";
$company = $pdo->query($company_query)->fetch();

if (!$company) {
    $company = [
        'company_name' => 'SolarEase',
        'tagline' => 'Powering a sustainable future.',
        'email' => 'hello@solarease.com',
        'phone' => '+1 (555) 123-4567'
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Government Schemes - SolarEase | Solar Subsidies & Incentives</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700;900&family=Lora:wght@400;500;600;700&display=swap" rel="stylesheet">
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

        h1, h2, h3, h4 {
            font-family: 'Merriweather', Georgia, serif;
            font-weight: 700;
            letter-spacing: -0.2px;
        }

        h1 {
            font-size: 3rem;
            font-weight: 900;
            color: #1D4520;
            margin-bottom: 0.75rem;
        }

        h2 {
            font-size: 2rem;
            margin-bottom: 1.2rem;
            color: #1E4A1F;
            border-left: 5px solid #3C7A36;
            padding-left: 20px;
        }

        h3 {
            font-size: 1.5rem;
            color: #2C622A;
            margin: 0.75rem 0 0.5rem;
        }

        p {
            font-size: 1.05rem;
            color: #2C4028;
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        /* Header Navigation */
        .main-header {
            background: #1C351E;
            padding: 1rem 0;
            border-bottom: 3px solid #568F46;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 28px;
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
            font-size: 1.25rem;
            max-width: 700px;
            margin: 0 auto;
            color: #2B5327;
        }

        /* Schemes Grid */
        .schemes-section {
            padding: 4rem 0;
        }

        .schemes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .scheme-card {
            background: white;
            border-radius: 32px;
            overflow: hidden;
            transition: all 0.25s;
            box-shadow: 0 10px 20px -8px rgba(0, 0, 0, 0.08);
            border: 1px solid #D9ECCB;
        }

        .scheme-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 22px 28px -12px rgba(50, 85, 30, 0.2);
        }

        .scheme-header {
            background: #EEF6E7;
            padding: 1.5rem;
            border-bottom: 1px solid #D0E5BE;
        }

        .scheme-header i {
            font-size: 2.2rem;
            color: #3C8235;
            margin-bottom: 0.5rem;
        }

        .scheme-header h3 {
            margin-bottom: 0.3rem;
        }

        .scheme-body {
            padding: 1.5rem;
        }

        .scheme-body p {
            margin-bottom: 1rem;
        }

        .subsidy-badge {
            display: inline-block;
            background: #2D6A2A;
            color: white;
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-size: 0.85rem;
            font-weight: 700;
            margin-top: 0.5rem;
        }

        .scheme-footer {
            padding: 1rem 1.5rem 1.5rem;
        }

        .btn-outline {
            background: transparent;
            color: #2D6A2A;
            border: 2px solid #2D6A2A;
            padding: 0.6rem 1.2rem;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 700;
            display: inline-block;
            transition: 0.2s;
        }

        .btn-outline:hover {
            background: #EFF8E9;
            transform: translateY(-2px);
        }

        /* Eligibility Section */
        .eligibility-section {
            background: #EAF2E2;
            border-radius: 48px;
            padding: 2.5rem;
            margin-top: 2rem;
        }

        .eligibility-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.8rem;
            margin-top: 1.5rem;
        }

        .eligibility-item {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .eligibility-item i {
            font-size: 1.8rem;
            color: #3C8235;
        }

        /* CTA */
        .cta-schemes {
            background: white;
            text-align: center;
            padding: 2.5rem;
            border-radius: 48px;
            margin: 2rem 0;
            border: 1px solid #D0E5BE;
        }

        .btn-primary {
            background: #2D6A2A;
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-family: 'Merriweather', serif;
            font-weight: 700;
            display: inline-block;
            transition: 0.2s;
        }

        .btn-primary:hover {
            background: #1B5219;
            transform: translateY(-2px);
        }

        /* Footer */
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
            font-size: 1.8rem;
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
        }

        .footer-content ul li a:hover {
            color: white;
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
            transition: 0.2s;
        }

        .social-links a:hover {
            background: #568F46;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 1.8rem;
            border-top: 1px solid #4A6E40;
            font-size: 0.85rem;
        }

        @media (max-width: 800px) {
            h1 { font-size: 2.2rem; }
            .nav-container { flex-direction: column; text-align: center; }
            .schemes-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<header class="main-header">
    <div class="nav-container">
        <div class="logo">
            <h2>SolarEase</h2>
        </div>
        <nav class="nav-links">
            <?php foreach ($nav_items as $item): ?>
                <a href="<?php echo htmlspecialchars($item['url']); ?>"><?php echo htmlspecialchars($item['title']); ?></a>
            <?php endforeach; ?>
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
            <h1><?php echo htmlspecialchars($header['title']); ?></h1>
            <p><?php echo htmlspecialchars($header['subtitle']); ?></p>
        </div>
    </section>

    <div class="container schemes-section">
        <div class="schemes-grid">
            <?php foreach ($schemes as $scheme): ?>
            <div class="scheme-card">
                <div class="scheme-header">
                    <i class="fas fa-<?php echo htmlspecialchars($scheme['icon']); ?>"></i>
                    <h3><?php echo htmlspecialchars($scheme['title']); ?></h3>
                    <span class="subsidy-badge"><?php echo htmlspecialchars($scheme['subsidy_text']); ?></span>
                </div>
                <div class="scheme-body">
                    <p><?php echo htmlspecialchars($scheme['description']); ?></p>
                    <p><strong>Benefits:</strong> <?php echo htmlspecialchars($scheme['benefits']); ?></p>
                </div>
                <div class="scheme-footer">
                    <a href="<?php echo htmlspecialchars($scheme['button_link']); ?>" class="btn-outline"><?php echo htmlspecialchars($scheme['button_text']); ?></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Eligibility Information -->
        <div class="eligibility-section">
            <h2>Eligibility Criteria</h2>
            <div class="eligibility-grid">
                <?php foreach ($eligibility_items as $item): ?>
                <div class="eligibility-item">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo htmlspecialchars($item['criteria']); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- CTA -->
        <div class="cta-schemes">
            <h3><?php echo htmlspecialchars($cta['title']); ?></h3>
            <p><?php echo htmlspecialchars($cta['subtitle']); ?></p>
            <a href="<?php echo htmlspecialchars($cta['button_link']); ?>" class="btn-primary" style="margin-top: 1rem; display: inline-block;"><?php echo htmlspecialchars($cta['button_text']); ?></a>
        </div>
    </div>
</main>

<footer class="main-footer">
    <div class="container">
        <div class="footer-content">
            <div>
                <h3><?php echo htmlspecialchars($company['company_name']); ?></h3>
                <p><?php echo htmlspecialchars($company['tagline']); ?></p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul>
                    <?php if (isset($footer_links_by_category['quick_links'])): ?>
                        <?php foreach ($footer_links_by_category['quick_links'] as $link): ?>
                            <li><a href="<?php echo htmlspecialchars($link['url']); ?>"><?php echo htmlspecialchars($link['title']); ?></a></li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
            <div>
                <h4>Legal</h4>
                <ul>
                    <?php if (isset($footer_links_by_category['legal'])): ?>
                        <?php foreach ($footer_links_by_category['legal'] as $link): ?>
                            <li><a href="<?php echo htmlspecialchars($link['url']); ?>"><?php echo htmlspecialchars($link['title']); ?></a></li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
            <div>
                <h4>Follow Us</h4>
                <div class="social-links">
                    <?php foreach ($social_links as $social): ?>
                        <a href="<?php echo htmlspecialchars($social['url']); ?>"><i class="<?php echo htmlspecialchars($social['icon_class']); ?>"></i></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($company['company_name']); ?>. All rights reserved.</p>
        </div>
    </div>
</footer>

</body>
</html>