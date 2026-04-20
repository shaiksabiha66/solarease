<?php
// login.php - Login page with PHP session handling
// =================================================

session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id']) && isset($_SESSION['user_email'])) {
    header('Location: dashboard.php');
    exit();
}

$error_message = '';
$success_message = '';
$remember_email = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'db.php';
    
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']) ? true : false;
    
    // Validation
    if (empty($email) || empty($password)) {
        $error_message = 'Please fill in both email and password.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } elseif (strlen($password) < 4) {
        $error_message = 'Password must be at least 4 characters.';
    } else {
        // Query user from database
        $stmt = $pdo->prepare("SELECT id, email, password_hash, full_name, role, is_active FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        // Check if user exists and is active
        if ($user && $user['is_active'] == 1 && password_verify($password, $user['password_hash'])) {
            // Login successful - set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];
            
            // Update last login time
            $updateStmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
            $updateStmt->execute([$user['id']]);
            
            // Set remember me cookie (30 days)
            if ($remember) {
                setcookie('remember_email', $email, time() + (86400 * 30), '/');
            } else {
                if (isset($_COOKIE['remember_email'])) {
                    setcookie('remember_email', '', time() - 3600, '/');
                }
            }
            
            $success_message = 'Login successful! Redirecting to dashboard...';
            
            // Redirect after 1.5 seconds
            echo '<meta http-equiv="refresh" content="1.5;url=dashboard.php">';
        } elseif ($user && $user['is_active'] == 0) {
            $error_message = 'Your account has been deactivated. Please contact support.';
        } else {
            $error_message = 'Invalid email or password.';
            // Log failed attempt (optional)
            $logStmt = $pdo->prepare("INSERT INTO login_attempts (email, attempt_time, ip_address) VALUES (?, NOW(), ?)");
            $logStmt->execute([$email, $_SERVER['REMOTE_ADDR']]);
        }
    }
}

// Check for remember me cookie
if (isset($_COOKIE['remember_email'])) {
    $remember_email = htmlspecialchars($_COOKIE['remember_email']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Login - SolarEase | Access Your Account</title>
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
            background: linear-gradient(135deg, #E8F2DE 0%, #CBE0BB 100%);
            font-family: 'Lora', Georgia, serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        /* Auth Container & Card (forest green / light mix) */
        .auth-container {
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
        }

        .auth-card {
            background: #FFFFFFF7;
            backdrop-filter: blur(2px);
            border-radius: 52px;
            padding: 2.5rem 2.2rem 2.8rem;
            box-shadow: 0 30px 45px -20px rgba(25, 65, 15, 0.45);
            border: 1px solid #D0E5BE;
            transition: transform 0.2s;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .auth-header h2 {
            font-family: 'Merriweather', Georgia, serif;
            font-size: 2.3rem;
            font-weight: 800;
            color: #1D5420;
            margin-bottom: 0.5rem;
            letter-spacing: -0.3px;
        }

        .auth-header p {
            font-size: 1rem;
            color: #3A6B33;
            font-weight: 500;
        }

        /* Form styling */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 700;
            color: #2C5827;
            font-family: 'Merriweather', serif;
            font-size: 0.9rem;
        }

        input {
            width: 100%;
            padding: 0.85rem 1.2rem;
            font-family: 'Lora', serif;
            font-size: 1rem;
            border: 1.5px solid #D0E5BE;
            border-radius: 40px;
            background: #FEFEF7;
            transition: all 0.2s;
            outline: none;
        }

        input:focus {
            border-color: #3E7E38;
            box-shadow: 0 0 0 3px rgba(62, 126, 56, 0.2);
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 1rem;
        }

        .checkbox-group input {
            width: auto;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .checkbox-group label {
            margin-bottom: 0;
            cursor: pointer;
            font-weight: 500;
        }

        .btn-block {
            width: 100%;
        }

        .btn-primary {
            background: #2D6A2A;
            color: white;
            border: none;
            padding: 0.9rem 1.5rem;
            font-size: 1.1rem;
            font-family: 'Merriweather', serif;
            font-weight: 700;
            border-radius: 48px;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 0.6rem;
        }

        .btn-primary:hover {
            background: #1F5620;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px -8px #2C6E2A;
        }

        .error-message {
            color: #C13B2B;
            font-size: 0.85rem;
            text-align: center;
            margin-top: 1rem;
            font-weight: 500;
            padding: 0.5rem;
            border-radius: 30px;
            background: rgba(193, 59, 43, 0.08);
        }

        .success-message {
            color: #2A6B28;
            font-size: 0.85rem;
            text-align: center;
            margin-top: 1rem;
            font-weight: 600;
            padding: 0.5rem;
            border-radius: 30px;
            background: rgba(42, 107, 40, 0.08);
        }

        .auth-footer {
            text-align: center;
            margin-top: 1.8rem;
            padding-top: 1rem;
            border-top: 1px solid #E0EFD3;
            font-size: 0.95rem;
            color: #3B5E34;
        }

        .auth-footer a {
            color: #2A7025;
            text-decoration: none;
            font-weight: 700;
            border-bottom: 1px dotted #9AC18A;
        }

        .auth-footer a:hover {
            color: #144F12;
            border-bottom-color: #2E6B25;
        }

        /* green accent */
        .green-accent {
            text-align: center;
            margin-top: 1.3rem;
            font-size: 0.8rem;
            color: #447C3C;
            font-style: normal;
            font-weight: 500;
        }

        .green-accent i {
            margin-right: 6px;
            font-size: 0.75rem;
        }

        @media (max-width: 550px) {
            .auth-card {
                padding: 1.8rem;
            }
            .auth-header h2 {
                font-size: 1.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h2>Welcome Back</h2>
                <p>Log in to your SolarEase account</p>
            </div>
            
            <?php if ($error_message): ?>
                <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>
            
            <?php if ($success_message): ?>
                <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="hello@solarease.com" required value="<?php echo $remember_email; ?>">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">Remember me</label>
                </div>
                <button type="submit" class="btn-primary btn-block">Login</button>
            </form>
            
            <div class="auth-footer">
                Don't have an account? <a href="signup.php">Sign Up</a>
            </div>
            <div class="green-accent">
                <i class="fas fa-leaf"></i> clean energy for everyone
            </div>
        </div>
    </div>
</body>
</html>