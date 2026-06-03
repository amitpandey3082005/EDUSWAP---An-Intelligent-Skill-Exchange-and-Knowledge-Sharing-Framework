<?php 

include 'config.php';

// Handle login first before any output
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // ROLE BASED REDIRECT
        if($user['role'] === 'admin'){
            header("Location: admin/dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
        exit();

    } else {
        $error = "Invalid email or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EduSwap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --accent: #f093fb;
            --dark-bg: #0a0f1e;
            --glass-bg: rgba(20, 30, 45, 0.8);
            --glass-border: rgba(255, 255, 255, 0.08);
            --text-primary: #e2e8f0;
            --text-secondary: #a0b3d9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--dark-bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* Soft background */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 40%, rgba(102, 126, 234, 0.1) 0%, transparent 60%),
                        radial-gradient(circle at 70% 60%, rgba(240, 147, 251, 0.1) 0%, transparent 60%);
            z-index: 0;
        }

        /* Main container */
        .login-wrapper {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Card styling */
        .login-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
        }

        /* Flex layout for two columns */
        .card-flex {
            display: flex;
            flex-wrap: wrap;
        }

        /* Left side - Branding/Welcome */
        .brand-side {
            flex: 1;
            min-width: 280px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.15), rgba(118, 75, 162, 0.15));
            padding: 3rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-right: 1px solid var(--glass-border);
        }

        .brand-icon {
            font-size: 3.5rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
        }

        .brand-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #fff, var(--accent), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.2;
        }

        .brand-description {
            color: var(--text-secondary);
            font-size: 1.1rem;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .feature-list {
            list-style: none;
            padding: 0;
        }

        .feature-list li {
            color: var(--text-primary);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }

        .feature-list li i {
            color: var(--primary);
            margin-right: 1rem;
            font-size: 1.2rem;
        }

        /* Right side - Form */
        .form-side {
            flex: 1.2;
            min-width: 320px;
            padding: 2.5rem;
        }

        .form-header {
            margin-bottom: 2rem;
        }

        .form-header h3 {
            color: var(--text-primary);
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: var(--text-secondary);
            font-size: 1rem;
        }

        /* Form elements */
        .form-label {
            color: var(--text-primary);
            font-weight: 500;
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
            display: block;
        }

        .input-group {
            background: rgba(0, 0, 0, 0.25);
            border-radius: 14px;
            border: 1px solid var(--glass-border);
            transition: all 0.3s ease;
            width: 100%;
        }

        .input-group:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
        }

        .input-group-text {
            background: transparent;
            border: none;
            color: var(--primary);
            font-size: 1rem;
            padding: 0.9rem 0 0.9rem 1.2rem;
            width: 45px;
            display: flex;
            justify-content: center;
        }

        .form-control {
            background: transparent;
            border: none;
            color: var(--text-primary);
            padding: 0.9rem 1.2rem 0.9rem 0.5rem;
            font-size: 1rem;
            width: 100%;
        }

        .form-control:focus {
            background: transparent;
            box-shadow: none;
            color: var(--text-primary);
        }

        .form-control::placeholder {
            color: var(--text-secondary);
            opacity: 0.5;
        }

        /* Button */
        .btn-login {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            border-radius: 14px;
            padding: 1rem;
            font-weight: 600;
            font-size: 1.1rem;
            color: white;
            transition: all 0.3s ease;
            width: 100%;
            cursor: pointer;
            margin-top: 1rem;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.3);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Links */
        .register-link {
            color: var(--text-secondary);
            text-decoration: none;
            transition: color 0.3s ease;
            font-size: 1rem;
        }

        .register-link:hover {
            color: var(--primary);
        }

        .register-link i {
            font-size: 0.8rem;
            transition: transform 0.3s ease;
        }

        .register-link:hover i {
            transform: translateX(3px);
        }

        /* Forgot password */
        .forgot-password {
            text-align: right;
            margin-top: 0.5rem;
        }

        .forgot-password a {
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .forgot-password a:hover {
            color: var(--primary);
        }

        /* Alert */
        .alert {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.2);
            border-radius: 12px;
            color: #ff8a8a;
            padding: 1rem;
            margin-bottom: 2rem;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.1);
            border: 1px solid rgba(40, 167, 69, 0.2);
            color: #8bc34a;
        }

        /* Footer */
        .form-footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--glass-border);
        }

        .terms-text {
            color: var(--text-secondary);
            font-size: 0.9rem;
            opacity: 0.7;
            margin-top: 1rem;
        }

        .terms-text a {
            color: var(--primary);
            text-decoration: none;
        }

        .terms-text a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .brand-side {
                border-right: none;
                border-bottom: 1px solid var(--glass-border);
                padding: 2rem;
            }
            
            .form-side {
                padding: 2rem;
            }
            
            .brand-title {
                font-size: 2rem;
            }
            
            .login-wrapper {
                padding: 10px;
            }
        }

        @media (max-width: 480px) {
            .form-side {
                padding: 1.5rem;
            }
            
            .brand-side {
                padding: 1.5rem;
            }
            
            .form-header h3 {
                font-size: 1.5rem;
            }
        }
    </style>
    <link rel="shortcut icon" href="./88bc6e9b5_logo.png" type="image/x-icon">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card" data-aos="fade-up" data-aos-duration="800">
            <div class="card-flex">
                <!-- Left side - Branding/Welcome -->
                <div class="brand-side" data-aos="fade-right" data-aos-delay="200">
                    <div class="brand-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="brand-title">
                        Welcome Back to<br>EduSwap
                    </div>
                    <p class="brand-description">
                        Continue your learning journey with us. Access your courses, track progress, and connect with teachers.
                    </p>
                    <ul class="feature-list">
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Continue where you left</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Track your progress</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Connect with teachers</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Access all courses</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Right side - Form -->
                <div class="form-side" data-aos="fade-left" data-aos-delay="200">
                    <div class="form-header">
                        <h3>Login to account</h3>
                        <p>Enter your credentials to continue</p>
                    </div>
                    
                    <?php
                    if(isset($_SESSION['success'])) {
                        echo '<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>'.$_SESSION['success'].'</div>';
                        unset($_SESSION['success']);
                    }
                    ?>
                    
                    <?php if(isset($error)): ?>
                        <div class="alert">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="form-group mb-4">
                            <label class="form-label">
                                <i class="fas fa-envelope me-2"></i>Email Address
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email" class="form-control" name="email" 
                                       placeholder="john@example.com" required>
                            </div>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label class="form-label">
                                <i class="fas fa-lock me-2"></i>Password
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" class="form-control" name="password" 
                                       placeholder="Enter your password" required>
                            </div>
                        </div>
                        
                        <div class="forgot-password">
                            <a href="password-reset/forgot-password.php">
                                <i class="fas fa-question-circle me-1"></i>Forgot password?
                            </a>
                        </div>
                        
                        <button type="submit" class="btn-login">
                            <i class="fas fa-sign-in-alt me-2"></i>Login to Account
                        </button>
                    </form>
                    
                    <div class="form-footer">
                        <p class="mb-2">
                            Don't have an account? 
                            <a href="register.php" class="register-link fw-medium">
                                Create one <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </p>
                        <p class="terms-text">
                            By logging in, you agree to our 
                            <a href="#">Terms of Service</a> and 
                            <a href="#">Privacy Policy</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
</body>
</html>