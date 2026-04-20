<?php
// contact.php - Contact page with form submission handling
// =========================================================

session_start();

// Check if user is logged in (optional - for showing login status)
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? ($_SESSION['user_name'] ?? 'User') : null;
$user_email = $is_logged_in ? ($_SESSION['user_email'] ?? '') : '';

// Initialize variables
$success_message = '';
$error_message = '';
$form_data = [];

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'db.php';
    
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $interest = trim($_POST['interest'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $user_id = $is_logged_in ? $_SESSION['user_id'] : null;
    
    // Store form data for repopulation
    $form_data = ['name' => $name, 'email' => $email, 'phone' => $phone, 'interest' => $interest, 'message' => $message];
    
    // Validation
    if (empty($name)) {
        $error_message = 'Please enter your full name.';
    } elseif (empty($email)) {
        $error_message = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } elseif (empty($message)) {
        $error_message = 'Please enter your message.';
    } else {
        // Insert into database
        $stmt = $pdo->prepare("INSERT INTO contact_messages 
            (user_id, name, email, phone, interest, message, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, 'new', NOW())");
        
        if ($stmt->execute([$user_id, $name, $email, $phone, $interest, $message])) {
            $success_message = '✓ Thank you! A solar expert will contact you within 24 hours.';
            
            // Clear form data after successful submission
            $form_data = [];
            
            // Optional: Send email notification (configure your mail settings)
            // mail($email, "Thank you for contacting SolarEase", "We'll get back to you soon...");
        } else {
            $error_message = 'Sorry, there was an error sending your message. Please try again.';
        }
    }
}

// Fetch contact information from database
require_once 'db.php';

// Get contact info
$contact_query = "SELECT * FROM contact_info WHERE is_active = 1 LIMIT 1";
$contact_info = $pdo->query($contact_query)->fetch();

if (!$contact_info) {
    // Default contact info if not in database
    $contact_info = [
        'phone' => '(555) 123-SOLAR',
        'email' => 'hello@solarease.com',
        'address' => '123 Solar Way, Suite 100, Clean City, CC 90210',
        'hours_weekday' => '8am - 7pm',
        'hours_saturday' => '9am - 4pm',
        'hours_sunday' => 'Closed'
    ];
}

// Get FAQ items
$faq_query = "SELECT * FROM faq_items WHERE is_active = 1 ORDER BY display_order LIMIT 4";
$faq_items = $pdo->query($faq_query)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>Contact Us - SolarEase | Get in Touch</title>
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
      min-height: 100vh;
      display: flex;
      flex-direction: column;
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
      margin-bottom: 1rem;
      color: #1E4A1F;
      border-left: 5px solid #3C7A36;
      padding-left: 20px;
    }

    h3 {
      font-size: 1.3rem;
      color: #2C622A;
      margin-bottom: 0.8rem;
    }

    p {
      font-size: 1.05rem;
      color: #2C4028;
      line-height: 1.6;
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

    /* Contact Section */
    .contact-section {
      padding: 4rem 0;
    }

    .contact-wrapper {
      display: flex;
      flex-wrap: wrap;
      gap: 3rem;
      background: white;
      border-radius: 48px;
      padding: 2rem;
      box-shadow: 0 20px 35px -14px rgba(30, 70, 20, 0.2);
      border: 1px solid #CFE3BE;
    }

    .contact-info {
      flex: 1;
      background: #F1F8EA;
      border-radius: 36px;
      padding: 2rem;
    }

    .contact-details div {
      margin: 1.2rem 0;
      display: flex;
      align-items: center;
      gap: 0.9rem;
      font-size: 1rem;
    }

    .contact-details i {
      width: 32px;
      font-size: 1.3rem;
      color: #3E7B38;
    }

    .contact-hours {
      margin-top: 2rem;
      padding-top: 1rem;
      border-top: 2px dashed #BDD8A5;
    }

    .contact-hours p {
      margin: 0.5rem 0;
    }

    .contact-form {
      flex: 1.2;
      background: white;
      border-radius: 36px;
      padding: 1.5rem;
    }

    .form-group {
      margin-bottom: 1.3rem;
    }

    input, textarea, select {
      width: 100%;
      padding: 0.9rem 1.2rem;
      font-family: 'Lora', serif;
      font-size: 1rem;
      border: 1.5px solid #CDE2BC;
      border-radius: 40px;
      background: #FEFEF7;
      transition: 0.2s;
      outline: none;
    }

    input:focus, textarea:focus, select:focus {
      border-color: #46823B;
      box-shadow: 0 0 0 3px rgba(70, 130, 59, 0.2);
    }

    textarea {
      border-radius: 28px;
      resize: vertical;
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
    }

    .form-message {
      margin-top: 1rem;
      text-align: center;
      font-weight: 500;
      padding: 0.8rem;
      border-radius: 40px;
    }

    .success-message {
      color: #2A6B28;
      background: rgba(42, 107, 40, 0.1);
    }

    .error-message {
      color: #C13B2B;
      background: rgba(193, 59, 43, 0.1);
    }

    /* FAQ Section */
    .faq-section {
      margin: 3rem 0;
      background: white;
      border-radius: 48px;
      padding: 2rem;
      border: 1px solid #CFE3BE;
    }

    .faq-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 1.5rem;
      margin-top: 1.5rem;
    }

    .faq-item {
      background: #F9FDF5;
      padding: 1.2rem;
      border-radius: 28px;
    }

    .faq-item h4 {
      color: #2D6A2A;
      margin-bottom: 0.5rem;
    }

    /* Map Section */
    .map-section {
      margin: 2rem 0;
      border-radius: 48px;
      overflow: hidden;
    }

    .map-placeholder {
      background: #DDEED5;
      border-radius: 48px;
      padding: 2rem;
      text-align: center;
      border: 1px solid #BED3AE;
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
      .contact-wrapper { flex-direction: column; }
      .nav-container { flex-direction: column; text-align: center; }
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
      <h1>Contact Us</h1>
      <p>We're here to answer your questions and help you start your solar journey.</p>
    </div>
  </section>

  <div class="container contact-section">
    <div class="contact-wrapper">
      <div class="contact-info">
        <h2>Get in Touch</h2>
        <p>Our solar experts are available to provide free consultations and personalized quotes.</p>
        <div class="contact-details">
          <div><i class="fas fa-phone"></i> <?php echo htmlspecialchars($contact_info['phone']); ?></div>
          <div><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($contact_info['email']); ?></div>
          <div><i class="fas fa-map-marker-alt"></i> <?php echo nl2br(htmlspecialchars($contact_info['address'])); ?></div>
        </div>
        <div class="contact-hours">
          <h3>Business Hours</h3>
          <p>Monday - Friday: <?php echo htmlspecialchars($contact_info['hours_weekday']); ?><br>
          Saturday: <?php echo htmlspecialchars($contact_info['hours_saturday']); ?><br>
          Sunday: <?php echo htmlspecialchars($contact_info['hours_sunday']); ?></p>
        </div>
      </div>

      <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="contact-form">
        <div class="form-group">
          <input type="text" name="name" placeholder="Full Name" required value="<?php echo htmlspecialchars($form_data['name'] ?? ($is_logged_in ? $user_name : '')); ?>">
        </div>
        <div class="form-group">
          <input type="email" name="email" placeholder="Email Address" required value="<?php echo htmlspecialchars($form_data['email'] ?? ($is_logged_in ? $user_email : '')); ?>">
        </div>
        <div class="form-group">
          <input type="tel" name="phone" placeholder="Phone Number" value="<?php echo htmlspecialchars($form_data['phone'] ?? ''); ?>">
        </div>
        <div class="form-group">
          <select name="interest">
            <option value="residential" <?php echo (($form_data['interest'] ?? '') == 'residential') ? 'selected' : ''; ?>>Residential Solar</option>
            <option value="commercial" <?php echo (($form_data['interest'] ?? '') == 'commercial') ? 'selected' : ''; ?>>Commercial Solar</option>
            <option value="battery" <?php echo (($form_data['interest'] ?? '') == 'battery') ? 'selected' : ''; ?>>Battery Storage</option>
            <option value="general" <?php echo (($form_data['interest'] ?? '') == 'general') ? 'selected' : ''; ?>>General Inquiry</option>
          </select>
        </div>
        <div class="form-group">
          <textarea name="message" rows="4" placeholder="Your message..."><?php echo htmlspecialchars($form_data['message'] ?? ''); ?></textarea>
        </div>
        <button type="submit" class="btn-primary">Send Message</button>
        
        <?php if ($success_message): ?>
          <div class="form-message success-message"><?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
          <div class="form-message error-message"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>
      </form>
    </div>

    <!-- FAQ Section -->
    <?php if (!empty($faq_items)): ?>
    <div class="faq-section">
      <h2>Frequently Asked Questions</h2>
      <div class="faq-grid">
        <?php foreach ($faq_items as $faq): ?>
        <div class="faq-item">
          <h4><i class="fas fa-question-circle"></i> <?php echo htmlspecialchars($faq['question']); ?></h4>
          <p><?php echo htmlspecialchars($faq['answer']); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- Map Section -->
    <div class="map-section">
      <div class="map-placeholder">
        <i class="fas fa-map-pin" style="font-size: 2rem; color: #3C8235;"></i>
        <p style="margin-top: 0.5rem;"><?php echo htmlspecialchars($contact_info['address']); ?> — Visit our solar experience center</p>
      </div>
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