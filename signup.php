<?php
// signup.php - User registration page with PHP session handling
// ===============================================================

session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error_message = '';
$success_message = '';
$form_data = [];

// Handle signup form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'db.php';
    
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $zip_code = trim($_POST['zip_code'] ?? '');
    
    // Store form data for repopulation
    $form_data = [
        'full_name' => $full_name, 
        'email' => $email, 
        'phone' => $phone,
        'address' => $address,
        'city' => $city,
        'state' => $state,
        'zip_code' => $zip_code
    ];
    
    // Validation
    if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error_message = 'All fields are required.';
    } elseif (strlen($full_name) < 2) {
        $error_message = 'Please enter your full name.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error_message = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm_password) {
        $error_message = 'Passwords do not match.';
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $error_message = 'Email address is already registered. Please login instead.';
        } else {
            // Create new user
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, phone, address, city, state, zip_code, role, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'user', 1, NOW())");
            
            if ($stmt->execute([$full_name, $email, $password_hash, $phone, $address, $city, $state, $zip_code])) {
                $success_message = '✓ Account created successfully! Redirecting to login...';
                
                // Auto-login after signup (optional - uncomment to enable)
                // $_SESSION['user_id'] = $pdo->lastInsertId();
                // $_SESSION['user_email'] = $email;
                // $_SESSION['user_name'] = $full_name;
                // header('Location: dashboard.php');
                // exit();
                
                // Redirect to login page after 2 seconds
                echo '<meta http-equiv="refresh" content="2;url=login.php">';
            } else {
                $error_message = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Sign Up - SolarEase | Create Your Account</title>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700;900&family=Lora:wght@400;500;600;700&display=swap" rel="stylesheet">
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

        .auth-container {
            width: 100%;
            max-width: 550px;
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

        .form-group {
            margin-bottom: 1.4rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.45rem;
            font-weight: 700;
            color: #2C5827;
            font-family: 'Merriweather', serif;
            font-size: 0.9rem;
        }

        input, select, textarea {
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

        input:focus, select:focus, textarea:focus {
            border-color: #3E7E38;
            box-shadow: 0 0 0 3px rgba(62, 126, 56, 0.2);
        }

        textarea {
            border-radius: 28px;
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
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
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h2>Create Account</h2>
                <p>Join SolarEase today</p>
            </div>
            
            <?php if ($error_message): ?>
                <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>
            
            <?php if ($success_message): ?>
                <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" placeholder="Alex Rivera" required value="<?php echo htmlspecialchars($form_data['full_name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="hello@solarease.com" required value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Phone Number (Optional)</label>
                    <input type="tel" name="phone" placeholder="+1 (555) 123-4567" value="<?php echo htmlspecialchars($form_data['phone'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Address (Optional)</label>
                    <textarea name="address" rows="2" placeholder="Street address"><?php echo htmlspecialchars($form_data['address'] ?? ''); ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city" placeholder="City" value="<?php echo htmlspecialchars($form_data['city'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>State</label>
                        <input type="text" name="state" placeholder="State" value="<?php echo htmlspecialchars($form_data['state'] ?? ''); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>ZIP Code</label>
                    <input type="text" name="zip_code" placeholder="ZIP Code" value="<?php echo htmlspecialchars($form_data['zip_code'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn-primary btn-block">Sign Up</button>
            </form>
            
            <div class="auth-footer">
                Already have an account? <a href="login.php">Login</a>
            </div>
            <div class="green-accent">
                <i class="fas fa-seedling"></i> renewable energy for all
            </div>
        </div>
    </div>
</body>
</html>