<?php
// index.php - Home page with dynamic content from database
// =========================================================

session_start();

// Check if user is logged in (optional - for showing login status)
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? ($_SESSION['user_name'] ?? 'User') : null;

require_once 'db.php';

// Fetch hero section content
$hero_query = "SELECT * FROM hero_section WHERE is_active = 1 LIMIT 1";
$stmt = $pdo->query("SELECT * FROM hero_section");
$hero = []; // default empty

$stmt = $pdo->query("SELECT * FROM hero_section LIMIT 1");
$hero = $stmt->fetch(PDO::FETCH_ASSOC);
?>
if (!$hero) {
    $hero = [
        'title' => 'SolarEase',
        'tagline' => 'Powering a sustainable future — clean energy for every home and business.',
        'description' => 'Forest-inspired harmony meets innovative solar solutions. Reduce your carbon footprint while embracing renewable reliability. Join thousands who choose SolarEase.',
        'hero_image' => 'https://picsum.photos/id/13/600/400'
    ];
}

// Fetch service sections (8 cards)
$services_query = "SELECT * FROM service_sections WHERE is_active = 1 ORDER BY display_order LIMIT 8";
$services = $pdo->query($services_query)->fetchAll();

// If no services in database, use defaults
if (empty($services)) {
    $services = [
        ['title' => 'Residential Solar', 'description' => 'Custom roof installations that reduce bills by up to 70%. Sleek panels blend with your home\'s aesthetic, backed by forest-green durability.', 'image_url' => 'https://picsum.photos/id/170/400/260', 'display_order' => 1],
        ['title' => 'Commercial Solar Farms', 'description' => 'Large-scale energy solutions for agribusiness and industrial parks. Maximize ROI with our agrivoltaic designs that protect soil health.', 'image_url' => 'https://picsum.photos/id/16/400/260', 'display_order' => 2],
        ['title' => 'Smart Storage Systems', 'description' => 'Lithium-ferrum batteries with 15-year lifespan. Keep your home powered during outages — green energy around the clock.', 'image_url' => 'https://picsum.photos/id/26/400/260', 'display_order' => 3],
        ['title' => 'EV Charging Hub', 'description' => 'Solar-powered EV stations for residential complexes. Enjoy carbon-neutral driving with integrated solar carports.', 'image_url' => 'https://picsum.photos/id/107/400/260', 'display_order' => 4],
        ['title' => 'Reforestation & Solar', 'description' => 'Each installation plants 12 native trees. Our projects protect biodiversity while providing clean electricity.', 'image_url' => 'https://picsum.photos/id/104/400/260', 'display_order' => 5],
        ['title' => 'Neighborhood Microgrids', 'description' => 'Shared solar infrastructure for villages and suburbs. Cut collective costs and gain energy independence.', 'image_url' => 'https://picsum.photos/id/29/400/260', 'display_order' => 6],
        ['title' => 'Thermal Solar Solutions', 'description' => 'High-efficiency water heating for residential and hospitality sectors. Reduce gas usage by 65%.', 'image_url' => 'https://picsum.photos/id/99/400/260', 'display_order' => 7],
        ['title' => 'Eco-Roof Integration', 'description' => 'Combine vegetation + photovoltaics for thermal regulation and stunning aesthetics. Perfect for urban forestry goals.', 'image_url' => 'https://picsum.photos/id/12/400/260', 'display_order' => 8]
    ];
}

// Fetch sustainability statement
$statement_query = "SELECT * FROM sustainability_statement WHERE is_active = 1 LIMIT 1";
$statement = $pdo->query($statement_query)->fetch();

if (!$statement) {
    $statement = [
        'content' => 'SolarEase blends deep forest ethics with advanced photovoltaic engineering. Every kilowatt generated reflects our commitment to land stewardship, carbon reduction, and community prosperity. Join the movement toward a regenerative future.'
    ];
}

// Fetch company statistics for footer or display
$stats_query = "SELECT stat_key, stat_value, stat_label FROM company_stats WHERE is_active = 1 LIMIT 3";
$stats = $pdo->query($stats_query)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>SolarEase | Forest Green Harmony - Clean Energy Solutions</title>
  <!-- Google Fonts: Serif family (Merriweather + Lora for elegant contrast) -->
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700;900&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
  <!-- Font Awesome 6 (free icons, no emojis used) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    /* ----- RESET & GLOBAL ----- */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: #F5F7F0;   /* soft natural backdrop */
      font-family: 'Lora', 'Merriweather', Georgia, serif;
      color: #1A2F1F;
      line-height: 1.5;
    }

    /* main container utility */
    .container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 28px;
    }

    /* ----- TYPOGRAPHY (serif rich) ----- */
    h1, h2, h3, h4, .serif-heading {
      font-family: 'Merriweather', Georgia, serif;
      font-weight: 700;
      letter-spacing: -0.2px;
    }

    h2 {
      font-size: 2.2rem;
      margin-bottom: 1rem;
      border-left: 5px solid #2C5F2D;
      padding-left: 20px;
      color: #1E3A1F;
    }

    h3 {
      font-size: 1.7rem;
      color: #2C5F2D;
      margin-bottom: 0.5rem;
    }

    h4 {
      font-size: 1.3rem;
      margin-bottom: 1rem;
      color: #2A4B2A;
      font-weight: 700;
    }

    p {
      font-size: 1.05rem;
      color: #2A3B2A;
      line-height: 1.6;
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

    /* ----- HERO SECTION (intro) ----- */
    .hero {
      background: linear-gradient(135deg, #EFF5E6 0%, #DAE8D5 100%);
      padding: 4rem 0 3.5rem 0;
      border-bottom: 1px solid #BED3B0;
    }

    .hero-content {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 3rem;
      justify-content: space-between;
    }

    .hero-text {
      flex: 1.2;
    }

    .hero-text h1 {
      font-size: 3.2rem;
      font-weight: 900;
      color: #1F4520;
      margin-bottom: 0.8rem;
    }

    .hero-text .tagline {
      font-size: 1.25rem;
      color: #365A30;
      border-left: 3px solid #427D2E;
      padding-left: 18px;
      margin: 1rem 0 1.4rem 0;
      font-style: normal;
    }

    .hero-image {
      flex: 0.8;
      border-radius: 28px;
      overflow: hidden;
      box-shadow: 0 20px 30px -12px rgba(0, 32, 0, 0.2);
    }

    .hero-image img {
      width: 100%;
      height: auto;
      display: block;
      object-fit: cover;
      transition: transform 0.3s;
    }

    /* Stats Bar */
    .stats-bar {
      background: #1E3620;
      padding: 2rem 0;
      color: white;
    }

    .stats-grid-home {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-around;
      gap: 2rem;
      text-align: center;
    }

    .stat-item-home {
      flex: 1;
      min-width: 150px;
    }

    .stat-number-home {
      font-size: 2.5rem;
      font-weight: 800;
      font-family: 'Merriweather', serif;
      color: #DCF5CA;
    }

    .stat-label-home {
      font-size: 0.9rem;
      color: #CBE6BC;
    }

    /* ----- SECTIONS GRID (8 sections with images) ----- */
    .sections-grid {
      padding: 4rem 0 3rem 0;
    }

    .grid-eight {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 2.2rem;
      margin-top: 2rem;
    }

    .card {
      background: #FFFFFFEE;
      backdrop-filter: blur(0px);
      border-radius: 32px;
      overflow: hidden;
      box-shadow: 0 12px 24px -12px rgba(34, 68, 34, 0.2);
      transition: transform 0.2s, box-shadow 0.2s;
      border: 1px solid #CFE3C2;
    }

    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 24px 32px -14px rgba(40, 70, 30, 0.25);
    }

    .card-img {
      width: 100%;
      height: 210px;
      background-color: #DDEED5;
      overflow: hidden;
    }

    .card-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s;
      display: block;
    }

    .card:hover .card-img img {
      transform: scale(1.03);
    }

    .card-content {
      padding: 1.5rem 1.4rem 1.8rem;
    }

    .card-content h3 {
      font-size: 1.5rem;
      margin-bottom: 0.65rem;
      color: #2C622C;
    }

    .card-content p {
      font-size: 0.98rem;
      line-height: 1.45;
      color: #2E402A;
    }

    /* ----- additional callout section (green vibe) ----- */
    .sustainable-note {
      background: #EAF4E2;
      padding: 2.8rem 2rem;
      margin: 2rem 0 2rem;
      border-radius: 48px;
      text-align: center;
      border: 1px solid #BED3AE;
    }

    .sustainable-note p {
      font-size: 1.25rem;
      max-width: 760px;
      margin: 0 auto;
      font-weight: 500;
    }

    /* CTA Section */
    .cta-section {
      background: linear-gradient(135deg, #2C5F2D 0%, #1E3A1F 100%);
      padding: 3rem 2rem;
      border-radius: 48px;
      text-align: center;
      margin: 2rem 0;
    }

    .cta-section h3 {
      color: white;
      margin-bottom: 1rem;
    }

    .cta-section p {
      color: #D4E8CA;
      margin-bottom: 1.5rem;
    }

    .cta-button {
      background: #DCF5CA;
      color: #1E3A1F;
      padding: 0.8rem 2rem;
      border-radius: 50px;
      font-weight: 700;
      font-family: 'Merriweather', serif;
      display: inline-block;
      transition: 0.2s;
    }

    .cta-button:hover {
      background: white;
      transform: translateY(-2px);
    }

    /* ----- FOOTER ----- */
    .main-footer {
      background: #1E3620;
      color: #EAF2E3;
      padding: 3rem 0 1.2rem;
      margin-top: 3rem;
      font-family: 'Lora', serif;
      border-top: 8px solid #457B3E;
    }

    .footer-content {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 2rem;
      margin-bottom: 2rem;
    }

    .footer-content h3 {
      color: #D9F0CA;
      font-size: 1.9rem;
      margin-bottom: 0.3rem;
    }

    .footer-content h4 {
      color: #CBE6BC;
      margin-bottom: 1rem;
      font-size: 1.2rem;
      letter-spacing: 0.5px;
    }

    .footer-content p {
      color: #D4E8CA;
    }

    .footer-content ul {
      list-style: none;
    }

    .footer-content ul li {
      margin-bottom: 0.65rem;
    }

    .footer-content ul li a {
      color: #DFF0D4;
      transition: 0.2s;
      border-bottom: 1px dotted transparent;
      text-decoration: none;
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
      color: white;
    }

    .footer-bottom {
      text-align: center;
      padding-top: 1.8rem;
      border-top: 1px solid #4A6E40;
      font-size: 0.85rem;
      color: #CBE2C0;
    }

    /* responsive touches */
    @media (max-width: 800px) {
      .hero-content {
        flex-direction: column;
      }
      .hero-text h1 {
        font-size: 2.5rem;
      }
      h2 {
        font-size: 1.8rem;
      }
      .grid-eight {
        grid-template-columns: 1fr;
      }
      .footer-content {
        flex-direction: column;
        gap: 1.8rem;
      }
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

<!-- Hero intro section -->
<section class="hero">
  <div class="container">
    <div class="hero-content">
      <div class="hero-text">
        <h1><?php echo htmlspecialchars($hero['title']); ?></h1>
        <div class="tagline"><?php echo htmlspecialchars($hero['tagline']); ?></div>
        <p><?php echo htmlspecialchars($hero['description']); ?></p>
      </div>
      <div class="hero-image">
        <img src="<?php echo htmlspecialchars($hero['hero_image']); ?>" alt="Solar panels in natural meadow">
      </div>
    </div>
  </div>
</section>

<!-- Stats Bar -->
<?php if (!empty($stats)): ?>
<section class="stats-bar">
  <div class="container">
    <div class="stats-grid-home">
      <?php foreach ($stats as $stat): ?>
      <div class="stat-item-home">
        <div class="stat-number-home"><?php echo htmlspecialchars($stat['stat_value']); ?></div>
        <div class="stat-label-home"><?php echo htmlspecialchars($stat['stat_label']); ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- EIGHT SECTIONS WITH IMAGES -->
<div class="container sections-grid">
  <h2>Our solar pillars & green innovation</h2>
  <div class="grid-eight">
    <?php foreach ($services as $service): ?>
    <div class="card">
      <div class="card-img">
        <img src="<?php echo htmlspecialchars($service['image_url']); ?>" alt="<?php echo htmlspecialchars($service['title']); ?>">
      </div>
      <div class="card-content">
        <h3><?php echo htmlspecialchars($service['title']); ?></h3>
        <p><?php echo htmlspecialchars($service['description']); ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Sustainability Statement -->
<div class="container">
  <div class="sustainable-note">
    <p><?php echo htmlspecialchars($statement['content']); ?></p>
  </div>
</div>

<!-- CTA Section -->
<div class="container">
  <div class="cta-section">
    <h3>Ready to make the switch?</h3>
    <p>Get a free solar assessment and see how much you can save.</p>
    <a href="calculator.php" class="cta-button">Calculate Your Savings <i class="fas fa-arrow-right"></i></a>
  </div>
</div>

<!-- FOOTER -->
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