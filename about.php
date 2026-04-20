<?php
// about.php - About page with dynamic content from database
// ===========================================================

session_start();

// Check if user is logged in (optional - for showing login status)
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? ($_SESSION['user_name'] ?? 'User') : null;

// Fetch dynamic content from database
require_once 'db.php';

// Fetch company statistics
$stats_query = "SELECT stat_key, stat_value, stat_label FROM company_stats WHERE is_active = 1";
$stats_result = $pdo->query($stats_query);
$company_stats = $stats_result->fetchAll();

// Fetch core values
$values_query = "SELECT id, icon, title, description, display_order FROM core_values WHERE is_active = 1 ORDER BY display_order";
$values_result = $pdo->query($values_query);
$core_values = $values_result->fetchAll();

// Fetch team members
$team_query = "SELECT id, name, position, bio, photo_url, display_order FROM team_members WHERE is_active = 1 ORDER BY display_order";
$team_result = $pdo->query($team_query);
$team_members = $team_result->fetchAll();

// Fetch mission and vision
$mission_vision_query = "SELECT id, title, content, icon FROM mission_vision WHERE is_active = 1";
$mv_result = $pdo->query($mission_vision_query);
$mission_vision = $mv_result->fetchAll();

// Separate mission and vision
$mission = null;
$vision = null;
foreach ($mission_vision as $mv) {
    if ($mv['title'] == 'Mission') {
        $mission = $mv;
    } elseif ($mv['title'] == 'Vision') {
        $vision = $mv;
    }
}

// If no data in database, use defaults
if (empty($company_stats)) {
    $company_stats = [
        ['stat_value' => '5000+', 'stat_label' => 'Installations'],
        ['stat_value' => '48K+', 'stat_label' => 'Tons CO2 Saved'],
        ['stat_value' => '99%', 'stat_label' => 'Satisfaction Rate']
    ];
}

if (empty($core_values)) {
    $core_values = [
        ['icon' => 'leaf', 'title' => 'Sustainability First', 'description' => 'We prioritize the planet in every decision we make.'],
        ['icon' => 'hand-holding-heart', 'title' => 'Customer Trust', 'description' => 'Transparency and integrity guide our relationships.'],
        ['icon' => 'lightbulb', 'title' => 'Innovation', 'description' => 'We embrace cutting-edge solar technology and smart solutions.'],
        ['icon' => 'users', 'title' => 'Community', 'description' => 'We give back and build local green energy ecosystems.'],
        ['icon' => 'chart-line', 'title' => 'Excellence', 'description' => 'Premium quality installation and lifetime support.'],
        ['icon' => 'tree', 'title' => 'Forest Stewardship', 'description' => 'Each installation supports reforestation projects.'],
        ['icon' => 'graduation-cap', 'title' => 'Education', 'description' => 'Empowering customers with knowledge about renewable energy.'],
        ['icon' => 'shield-alt', 'title' => 'Safety', 'description' => 'Rigorous standards for our team and your home.']
    ];
}

if (empty($team_members)) {
    $team_members = [
        ['name' => 'Sarah Chen', 'position' => 'CEO & Founder', 'bio' => 'Leading SolarEase with passion for renewable energy'],
        ['name' => 'Michael Rivera', 'position' => 'Head of Engineering', 'bio' => 'Expert in solar installation and design'],
        ['name' => 'Elena Kumar', 'position' => 'Customer Success Lead', 'bio' => 'Dedicated to exceptional customer experience'],
        ['name' => 'David Okafor', 'position' => 'Sustainability Director', 'bio' => 'Driving environmental initiatives']
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>About SolarEase | Our Mission & Story</title>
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

    /* Header Navigation (forest green) */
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

    /* About Story Section */
    .about-story {
      padding: 4rem 0 2rem;
    }

    .about-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 3rem;
      align-items: center;
    }

    .about-content {
      flex: 1.2;
    }

    .about-image {
      flex: 0.9;
      border-radius: 32px;
      overflow: hidden;
      box-shadow: 0 20px 30px -12px rgba(30, 60, 20, 0.25);
    }

    .about-image img {
      width: 100%;
      height: auto;
      display: block;
    }

    .stats {
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
      margin-top: 2rem;
      background: #EEF6E7;
      padding: 1.6rem;
      border-radius: 36px;
      justify-content: space-around;
      text-align: center;
    }

    .stats div {
      font-size: 1rem;
      font-weight: 600;
      color: #2C5428;
    }

    .stats span {
      font-size: 2rem;
      font-weight: 800;
      font-family: 'Merriweather', serif;
      display: block;
      color: #1F6120;
      margin-bottom: 0.3rem;
    }

    /* Mission & Vision */
    .mission-vision {
      padding: 3rem 0;
      background: white;
      margin: 2rem 0;
      border-radius: 48px;
    }

    .mv-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
      margin-top: 1rem;
    }

    .mv-card {
      flex: 1;
      background: #F9FDF5;
      padding: 2rem;
      border-radius: 32px;
      text-align: center;
      border: 1px solid #D7EBC8;
    }

    .mv-card i {
      font-size: 2.5rem;
      color: #3C8235;
      margin-bottom: 1rem;
    }

    /* Values Section (8 core values) */
    .values-section {
      padding: 3rem 0;
    }

    .values-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 2rem;
      margin-top: 1.5rem;
    }

    .value-card {
      background: white;
      padding: 1.8rem;
      border-radius: 28px;
      transition: 0.25s;
      border: 1px solid #DAECCD;
      text-align: center;
    }

    .value-card:hover {
      transform: translateY(-5px);
      border-color: #B8D6A4;
    }

    .value-card i {
      font-size: 2rem;
      color: #3E8040;
      margin-bottom: 1rem;
    }

    .value-card h3 {
      font-size: 1.3rem;
    }

    /* Team Section */
    .team-section {
      background: #EAF2E2;
      padding: 3rem 0;
      border-radius: 48px;
      margin: 2rem 0;
    }

    .team-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 2rem;
      margin-top: 1.5rem;
    }

    .team-member {
      text-align: center;
      background: white;
      padding: 1.5rem;
      border-radius: 28px;
      transition: 0.25s;
    }

    .team-member:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px -10px rgba(0, 0, 0, 0.1);
    }

    .team-member i {
      font-size: 3rem;
      color: #2D6A2A;
      margin-bottom: 0.5rem;
    }

    .team-member p {
      font-size: 0.9rem;
      color: #4A6E40;
    }

    /* Admin Note */
    .admin-note {
      background: #FFF8E1;
      border-left: 4px solid #FFC107;
      padding: 1rem;
      margin: 1rem 0;
      border-radius: 12px;
      font-size: 0.85rem;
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
      h2 { font-size: 1.6rem; }
      .about-grid { flex-direction: column; }
      .nav-container { flex-direction: column; text-align: center; }
      .stats { flex-direction: column; gap: 1rem; }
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
      <a href="services.php">Services</a>
      <a href="calculator.php">Calculator</a>
      <a href="blog.php">Blog</a>
      <a href="schemes.php">Schemes</a>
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
      <h1>About SolarEase</h1>
      <p>SolarEase helps households adopt solar energy easily. We are on a mission to make clean energy accessible for everyone.</p>
    </div>
  </section>

  <div class="container about-story">
    <div class="about-grid">
      <div class="about-content">
        <h2>Our Story</h2>
        <p>SolarEase was founded with a simple yet powerful belief: every home deserves the benefits of solar energy. Starting in 2020, we've grown from a small team of renewable energy enthusiasts to a trusted partner for over 5,000 families and businesses.</p>
        <p>We simplify solar adoption by offering transparent pricing, expert installation, and ongoing support. Our goal is to remove the complexity and hidden costs traditionally associated with going solar.</p>
        <div class="stats">
          <?php foreach ($company_stats as $stat): ?>
            <div>
              <span><?php echo htmlspecialchars($stat['stat_value']); ?></span>
              <?php echo htmlspecialchars($stat['stat_label']); ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="about-image">
        <img src="https://images.unsplash.com/photo-1559511260-66a654ae190a?ixlib=rb-4.0.3&auto=format&fit=crop&w=700&q=80" alt="SolarEase installation team working on solar panels">
      </div>
    </div>
  </div>

  <div class="container mission-vision">
    <div class="mv-grid">
      <div class="mv-card">
        <i class="fas fa-bullseye"></i>
        <h3>Our Mission</h3>
        <p><?php echo $mission ? htmlspecialchars($mission['content']) : 'To democratize solar energy by providing affordable, high-quality installations and exceptional customer care, accelerating the transition to a carbon-free future.'; ?></p>
      </div>
      <div class="mv-card">
        <i class="fas fa-eye"></i>
        <h3>Our Vision</h3>
        <p><?php echo $vision ? htmlspecialchars($vision['content']) : 'A world where every rooftop contributes to clean energy, empowering communities with energy independence and environmental stewardship.'; ?></p>
      </div>
    </div>
  </div>

  <div class="container values-section">
    <h2>Our Core Values</h2>
    <div class="values-grid">
      <?php foreach ($core_values as $value): ?>
        <div class="value-card">
          <i class="fas fa-<?php echo htmlspecialchars($value['icon']); ?>"></i>
          <h3><?php echo htmlspecialchars($value['title']); ?></h3>
          <p><?php echo htmlspecialchars($value['description']); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="container team-section">
    <h2>Meet the Team Behind SolarEase</h2>
    <div class="team-grid">
      <?php foreach ($team_members as $member): ?>
        <div class="team-member">
          <i class="fas fa-user-tie"></i>
          <h3><?php echo htmlspecialchars($member['name']); ?></h3>
          <p><?php echo htmlspecialchars($member['position']); ?></p>
          <?php if (!empty($member['bio'])): ?>
            <small><?php echo htmlspecialchars($member['bio']); ?></small>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</main>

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