<?php
// blog.php - Blog page with dynamic content from database
// =========================================================

session_start();

// Check if user is logged in (optional - for showing login status)
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? ($_SESSION['user_name'] ?? 'User') : null;

// Handle newsletter subscription
$newsletter_message = '';
$newsletter_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subscribe_email'])) {
    require_once 'db.php';
    
    $email = trim($_POST['subscribe_email'] ?? '');
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $newsletter_error = 'Please enter a valid email address.';
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM newsletter_subscribers WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $newsletter_error = 'This email is already subscribed!';
        } else {
            // Add to newsletter
            $stmt = $pdo->prepare("INSERT INTO newsletter_subscribers (email, subscribed_at, status) VALUES (?, NOW(), 'active')");
            if ($stmt->execute([$email])) {
                $newsletter_message = '✓ Thanks for subscribing! Stay tuned for green insights.';
            } else {
                $newsletter_error = 'Subscription failed. Please try again.';
            }
        }
    }
}

// Fetch blog posts from database
require_once 'db.php';

// Get pagination parameters
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$posts_per_page = 6;
$offset = ($page - 1) * $posts_per_page;

// Get total number of posts
$count_stmt = $pdo->query("SELECT COUNT(*) as total FROM blog_posts WHERE status = 'published'");
$total_posts = $count_stmt->fetch()['total'];
$total_pages = ceil($total_posts / $posts_per_page);

// Fetch posts for current page
$posts_query = "SELECT id, title, slug, excerpt, content, featured_image, author, published_date, read_time, category 
                FROM blog_posts 
                WHERE status = 'published' 
                ORDER BY published_date DESC 
                LIMIT $posts_per_page OFFSET $offset";
$blog_posts = $pdo->query($posts_query)->fetchAll();

// If no posts in database, use sample data
if (empty($blog_posts)) {
    $blog_posts = [
        [
            'id' => 1,
            'title' => 'Top 5 Solar Myths Debunked',
            'slug' => 'top-5-solar-myths-debunked',
            'excerpt' => 'Solar only works in sunny climates? Too expensive? We break down common misconceptions about solar energy.',
            'featured_image' => 'https://images.unsplash.com/photo-1508514177221-1881c4d20c8d?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'author' => 'Sarah Chen',
            'published_date' => '2025-04-12',
            'read_time' => 5,
            'category' => 'Myth Busting'
        ],
        [
            'id' => 2,
            'title' => 'Solar + Battery: Energy Independence',
            'slug' => 'solar-battery-energy-independence',
            'excerpt' => 'How pairing storage with solar can keep your lights on during outages and maximize savings.',
            'featured_image' => 'https://images.unsplash.com/photo-1533093818119-ac1f47b6d2d0?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'author' => 'Michael Rivera',
            'published_date' => '2025-04-05',
            'read_time' => 7,
            'category' => 'Technology'
        ],
        [
            'id' => 3,
            'title' => 'Solar-Powered EV Charging',
            'slug' => 'solar-powered-ev-charging',
            'excerpt' => 'Drive on sunshine: everything you need to know about charging your electric vehicle with home solar.',
            'featured_image' => 'https://images.unsplash.com/photo-1574623452334-1e0ac2b3ccb4?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'author' => 'Elena Kumar',
            'published_date' => '2025-03-28',
            'read_time' => 6,
            'category' => 'EV & Solar'
        ],
        [
            'id' => 4,
            'title' => 'Community Solar Explained',
            'slug' => 'community-solar-explained',
            'excerpt' => 'No roof? No problem. Learn how shared solar gardens make clean energy accessible for renters.',
            'featured_image' => 'https://images.unsplash.com/photo-1559511260-66a654ae190a?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'author' => 'David Okafor',
            'published_date' => '2025-03-20',
            'read_time' => 4,
            'category' => 'Community'
        ],
        [
            'id' => 5,
            'title' => 'Solar & Forest Conservation',
            'slug' => 'solar-forest-conservation',
            'excerpt' => 'How responsible solar development can coexist with nature and even support reforestation.',
            'featured_image' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'author' => 'Sarah Chen',
            'published_date' => '2025-03-10',
            'read_time' => 5,
            'category' => 'Environment'
        ],
        [
            'id' => 6,
            'title' => 'Smart Monitoring for Solar',
            'slug' => 'smart-monitoring-for-solar',
            'excerpt' => 'Track your production and consumption in real-time with the latest IoT energy tools.',
            'featured_image' => 'https://images.unsplash.com/photo-1611273426858-450e2e2a5c9a?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'author' => 'Michael Rivera',
            'published_date' => '2025-03-02',
            'read_time' => 8,
            'category' => 'Technology'
        ],
        [
            'id' => 7,
            'title' => 'Eco-Roofs: Solar + Vegetation',
            'slug' => 'eco-roofs-solar-vegetation',
            'excerpt' => 'Combining green roofs with photovoltaics for insulation, biodiversity, and clean power.',
            'featured_image' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'author' => 'Elena Kumar',
            'published_date' => '2025-02-22',
            'read_time' => 6,
            'category' => 'Innovation'
        ],
        [
            'id' => 8,
            'title' => 'What to Expect During Installation',
            'slug' => 'what-to-expect-during-installation',
            'excerpt' => 'A step-by-step guide to your solar panel installation journey with SolarEase.',
            'featured_image' => 'https://images.unsplash.com/photo-1613665813446-82a78c468a1f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
            'author' => 'David Okafor',
            'published_date' => '2025-02-14',
            'read_time' => 4,
            'category' => 'Installation'
        ]
    ];
    $total_pages = 1;
    $current_page = 1;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Solar Blog - SolarEase | Insights & Green Living</title>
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
            font-size: 3rem;
            font-weight: 900;
            color: #1D4520;
            margin-bottom: 0.5rem;
        }

        h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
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

        /* Blog Grid - 8+ article sections */
        .blog-grid {
            padding: 4rem 0 3rem;
        }

        .articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 2.2rem;
            margin-top: 2rem;
        }

        .blog-card {
            background: white;
            border-radius: 32px;
            overflow: hidden;
            transition: all 0.25s;
            box-shadow: 0 10px 20px -8px rgba(0, 0, 0, 0.08);
            border: 1px solid #D9ECCB;
        }

        .blog-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 22px 28px -12px rgba(50, 85, 30, 0.2);
        }

        .blog-img {
            width: 100%;
            height: 210px;
            overflow: hidden;
        }

        .blog-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s;
            display: block;
        }

        .blog-card:hover .blog-img img {
            transform: scale(1.02);
        }

        .blog-content {
            padding: 1.5rem 1.5rem 1.8rem;
        }

        .blog-meta {
            display: flex;
            gap: 1rem;
            font-size: 0.8rem;
            color: #5C8154;
            margin-bottom: 0.75rem;
            font-family: 'Lora', serif;
        }

        .blog-meta i {
            margin-right: 5px;
        }

        .blog-category {
            display: inline-block;
            background: #E8F2DE;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.7rem;
            color: #2D6A2A;
            margin-left: 0.5rem;
        }

        .blog-content h3 {
            font-size: 1.4rem;
            margin-bottom: 0.6rem;
        }

        .blog-content p {
            font-size: 0.95rem;
            margin-bottom: 1rem;
        }

        .read-more {
            color: #2D6A2A;
            text-decoration: none;
            font-weight: 700;
            font-family: 'Merriweather', serif;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: 0.2s;
        }

        .read-more:hover {
            color: #154F14;
            gap: 10px;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 3rem;
            flex-wrap: wrap;
        }

        .pagination a, .pagination span {
            padding: 0.5rem 1rem;
            border-radius: 30px;
            text-decoration: none;
            font-family: 'Merriweather', serif;
            transition: 0.2s;
        }

        .pagination a {
            background: white;
            color: #2D6A2A;
            border: 1px solid #C2DBB0;
        }

        .pagination a:hover {
            background: #2D6A2A;
            color: white;
        }

        .pagination .active {
            background: #2D6A2A;
            color: white;
            border: 1px solid #2D6A2A;
        }

        /* Newsletter Section (forest green mix) */
        .newsletter {
            background: #EAF2E2;
            border-radius: 48px;
            padding: 2.5rem 2rem;
            text-align: center;
            margin: 2rem 0 3rem;
        }

        .newsletter h3 {
            margin-bottom: 0.5rem;
        }

        .newsletter-form {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.8rem;
            margin-top: 1.5rem;
        }

        .newsletter-form input {
            padding: 0.8rem 1.5rem;
            border-radius: 60px;
            border: 1px solid #C2DBB0;
            font-family: 'Lora', serif;
            width: 260px;
            background: white;
        }

        .newsletter-form button {
            background: #2D6A2A;
            color: white;
            border: none;
            padding: 0.8rem 1.8rem;
            border-radius: 60px;
            font-family: 'Merriweather', serif;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .newsletter-form button:hover {
            background: #1F5620;
        }

        .success-message {
            color: #2A6B28;
            font-size: 0.85rem;
            margin-top: 0.8rem;
        }

        .error-message {
            color: #C13B2B;
            font-size: 0.85rem;
            margin-top: 0.8rem;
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
            .articles-grid { grid-template-columns: 1fr; }
            .nav-container { flex-direction: column; }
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
            <h1>Solar Blog</h1>
            <p>Learn about solar energy, benefits, and myths. Expert insights for a greener tomorrow.</p>
        </div>
    </section>

    <div class="container blog-grid">
        <h2>Recent Articles</h2>
        <div class="articles-grid">
            <?php foreach ($blog_posts as $post): ?>
            <div class="blog-card">
                <div class="blog-img">
                    <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                </div>
                <div class="blog-content">
                    <div class="blog-meta">
                        <span><i class="far fa-calendar-alt"></i> <?php echo date('M d, Y', strtotime($post['published_date'])); ?></span>
                        <span><i class="far fa-clock"></i> <?php echo $post['read_time']; ?> min read</span>
                        <span class="blog-category"><?php echo htmlspecialchars($post['category']); ?></span>
                    </div>
                    <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                    <p><?php echo htmlspecialchars($post['excerpt']); ?></p>
                    <a href="blog-post.php?slug=<?php echo urlencode($post['slug']); ?>" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>">&laquo; Previous</a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <?php if ($i == $page): ?>
                    <span class="active"><?php echo $i; ?></span>
                <?php else: ?>
                    <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?>">Next &raquo;</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Newsletter Section -->
        <div class="newsletter">
            <h3><i class="fas fa-envelope-open-text"></i> Stay Updated</h3>
            <p>Subscribe to our newsletter and get the latest solar insights delivered to your inbox.</p>
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="newsletter-form">
                <input type="email" name="subscribe_email" placeholder="Your email address" required>
                <button type="submit">Subscribe</button>
            </form>
            <?php if ($newsletter_message): ?>
                <div class="success-message"><?php echo htmlspecialchars($newsletter_message); ?></div>
            <?php endif; ?>
            <?php if ($newsletter_error): ?>
                <div class="error-message"><?php echo htmlspecialchars($newsletter_error); ?></div>
            <?php endif; ?>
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