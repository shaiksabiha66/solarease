<?php
// services.php - Services page with dynamic content from database
// ================================================================

session_start();

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? ($_SESSION['user_name'] ?? 'User') : null;

require_once 'db.php';

// Fetch page header content
$header_query = "SELECT * FROM page_headers WHERE page_name = 'services' AND is_active = 1 LIMIT 1";
$header = $pdo->query($header_query)->fetch();

if (!$header) {
    $header = [
        'title' => 'Our Services',
        'subtitle' => 'Comprehensive solar solutions for every need.'
    ];
}

// Fetch main services (featured services with images)
$main_services_query = "SELECT * FROM main_services WHERE is_active = 1 ORDER BY display_order";
$main_services = $pdo->query($main_services_query)->fetchAll();

if (empty($main_services)) {
    $main_services = [
        [
            'title' => 'Residential Solar',
            'description' => 'Custom solar panel systems for homes of all sizes. Reduce your electricity bill by up to 90% with our high-efficiency panels and smart monitoring.',
            'image_url' => 'https://images.unsplash.com/photo-1508514177221-188b1cf16e9d?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'features' => 'Free site assessment,Custom system design,Professional installation,25-year panel warranty',
            'button_text' => 'Get Quote',
            'button_link' => 'contact.php',
            'display_order' => 1,
            'layout' => 'normal'
        ],
        [
            'title' => 'Commercial Solar',
            'description' => 'Maximize your business\'s ROI with large-scale solar installations. Benefit from tax incentives and reduce operational costs.',
            'image_url' => 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'features' => 'Energy audit & analysis,Scalable system design,Financing assistance,Performance guarantees',
            'button_text' => 'Get Quote',
            'button_link' => 'contact.php',
            'display_order' => 2,
            'layout' => 'reverse'
        ],
        [
            'title' => 'Solar Battery Storage',
            'description' => 'Store excess energy for night use or power outages. Our lithium-ion batteries provide reliable backup and energy independence.',
            'image_url' => 'https://images.unsplash.com/photo-1613665813446-82a78c468a1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'features' => 'Seamless integration,Smart energy management,10-year battery warranty,Emergency backup power',
            'button_text' => 'Get Quote',
            'button_link' => 'contact.php',
            'display_order' => 3,
            'layout' => 'normal'
        ]
    ];
}

// Fetch additional services (grid services)
$extra_services_query = "SELECT * FROM extra_services WHERE is_active = 1 ORDER BY display_order";
$extra_services = $pdo->query($extra_services_query)->fetchAll();

if (empty($extra_services)) {
    $extra_services = [
        ['icon' => 'car', 'title' => 'EV Solar Charging', 'description' => 'Solar-powered carports and EV charging stations for homes and businesses.'],
        ['icon' => 'chart-line', 'title' => 'Energy Monitoring', 'description' => 'Real-time tracking of production and consumption via mobile app.'],
        ['icon' => 'home', 'title' => 'Solar Roof Tiles', 'description' => 'Aesthetically pleasing solar shingles that blend with your roof.'],
        ['icon' => 'solar-panel', 'title' => 'Off-Grid Systems', 'description' => 'Complete energy independence for remote cabins and rural homes.'],
        ['icon' => 'hand-holding-usd', 'title' => 'Solar Leasing', 'description' => '$0-down options with fixed monthly payments and maintenance included.'],
        ['icon' => 'water', 'title' => 'Solar Water Heating', 'description' => 'Thermal systems to heat water using the sun\'s energy, cutting gas bills.'],
        ['icon' => 'building', 'title' => 'Community Solar', 'description' => 'Subscribe to a shared solar farm — perfect for renters and apartments.'],
        ['icon' => 'microchip', 'title' => 'Smart Inverters', 'description' => 'Advanced inverters with grid stabilization and backup capabilities.']
    ];
}

// Fetch CTA section
$cta_query = "SELECT * FROM cta_section WHERE page_name = 'services' AND is_active = 1 LIMIT 1";
$cta = $pdo->query($cta_query)->fetch();

if (!$cta) {
    $cta = [
        'title' => 'Ready to Go Solar?',
        'subtitle' => 'Contact our experts for a free consultation and personalized quote.',
        'button_text' => 'Schedule Free Assessment',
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
    <title>Services - SolarEase | Comprehensive Solar Solutions</title>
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
            margin-bottom: 1rem;
            color: #1E4A1F;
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
            max-width: 650px;
            margin: 0 auto;
            color: #2B5327;
        }

        /* Services List */
        .services-list {
            padding: 4rem 0 3rem;
        }

        .service-item {
            display: flex;
            flex-wrap: wrap;
            gap: 2.5rem;
            margin-bottom: 4rem;
            background: white;
            border-radius: 48px;
            padding: 2rem;
            box-shadow: 0 10px 25px -10px rgba(30, 70, 15, 0.1);
            border: 1px solid #D9ECCB;
            transition: transform 0.2s;
        }

        .service-item:hover {
            transform: translateY(-4px);
        }

        .service-item img {
            width: 100%;
            max-width: 320px;
            border-radius: 36px;
            object-fit: cover;
            box-shadow: 0 8px 18px rgba(0,0,0,0.1);
        }

        .service-info {
            flex: 1;
        }

        .service-info h2 {
            border-left: 5px solid #3C7A36;
            padding-left: 20px;
        }

        .service-info ul {
            list-style: none;
            margin: 1.2rem 0;
        }

        .service-info li {
            margin: 0.6rem 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .service-info li:before {
            content: "\f00c";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            color: #3C8235;
            width: 20px;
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
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #1B5219;
            transform: translateY(-2px);
        }

        .reverse {
            flex-direction: row-reverse;
        }

        /* Additional Services Grid */
        .extra-services {
            padding: 3rem 0 4rem;
        }

        .section-title {
            text-align: center;
            margin-bottom: 2rem;
        }

        .section-title h2 {
            display: inline-block;
            border-left: none;
            border-bottom: 3px solid #568F46;
            padding-bottom: 0.5rem;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 1.5rem;
        }

        .service-card {
            background: white;
            border-radius: 32px;
            padding: 1.8rem;
            text-align: center;
            transition: 0.25s;
            border: 1px solid #DAECCD;
        }

        .service-card:hover {
            transform: translateY(-5px);
            border-color: #B8D6A4;
        }

        .service-card i {
            font-size: 2.5rem;
            color: #3C8235;
            margin-bottom: 1rem;
        }

        .service-card h3 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }

        /* CTA Section */
        .cta-services {
            background: #EAF2E2;
            text-align: center;
            padding: 3rem;
            border-radius: 64px;
            margin: 1rem 0 2rem;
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
            .service-item { flex-direction: column; text-align: center; }
            .service-item img { max-width: 100%; }
            .reverse { flex-direction: column; }
            .service-info h2 { border-left: none; text-align: center; }
            .service-info li { justify-content: center; }
            .nav-container { flex-direction: column; }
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

    <section class="services-list">
        <div class="container">
            <?php foreach ($main_services as $service): ?>
            <div class="service-item <?php echo $service['layout'] == 'reverse' ? 'reverse' : ''; ?>">
                <img src="<?php echo htmlspecialchars($service['image_url']); ?>" alt="<?php echo htmlspecialchars($service['title']); ?>">
                <div class="service-info">
                    <h2><?php echo htmlspecialchars($service['title']); ?></h2>
                    <p><?php echo nl2br(htmlspecialchars($service['description'])); ?></p>
                    <ul>
                        <?php 
                        $features = explode(',', $service['features']);
                        foreach ($features as $feature): 
                        ?>
                        <li><?php echo htmlspecialchars(trim($feature)); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="<?php echo htmlspecialchars($service['button_link']); ?>" class="btn-primary"><?php echo htmlspecialchars($service['button_text']); ?></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Additional Service Offerings -->
    <div class="container extra-services">
        <div class="section-title">
            <h2>More Solar Solutions</h2>
        </div>
        <div class="services-grid">
            <?php foreach ($extra_services as $service): ?>
            <div class="service-card">
                <i class="fas fa-<?php echo htmlspecialchars($service['icon']); ?>"></i>
                <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                <p><?php echo htmlspecialchars($service['description']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="container">
        <div class="cta-services">
            <h2><?php echo htmlspecialchars($cta['title']); ?></h2>
            <p><?php echo htmlspecialchars($cta['subtitle']); ?></p>
            <a href="<?php echo htmlspecialchars($cta['button_link']); ?>" class="btn-primary" style="margin-top: 0.8rem; display: inline-block;"><?php echo htmlspecialchars($cta['button_text']); ?></a>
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