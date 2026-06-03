<?php 
include 'config.php';

// Handle registration first before any output
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password, $role]);
        
        $_SESSION['success'] = "Registration successful! Please login.";
        header("Location: login.php");
        exit();
    } catch(PDOException $e) {
        $error = "Registration failed: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="./88bc6e9b5_logo.png" type="image/x-icon">
    <title>Register - EduSwap</title>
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

        /* Main container - full width utilization */
        .register-wrapper {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Card styling - wider and balanced */
        .register-card {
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

        /* Form elements - more spacious */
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

        .form-select {
            background: rgba(0, 0, 0, 0.25);
            border: 1px solid var(--glass-border);
            border-radius: 14px;
            color: var(--text-primary);
            padding: 0.9rem 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23667eea' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1.2rem center;
            background-size: 16px 16px;
        }

        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
        }

        .form-select option {
            background: var(--dark-bg);
            color: var(--text-primary);
            padding: 10px;
        }

        /* Form row for 2 columns */
        .form-row {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .form-row .form-group {
            flex: 1;
            min-width: 200px;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        /* Button */
        .btn-register {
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
            margin-top: 0.5rem;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.3);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        /* Links */
        .login-link {
            color: var(--text-secondary);
            text-decoration: none;
            transition: color 0.3s ease;
            font-size: 1rem;
        }

        .login-link:hover {
            color: var(--primary);
        }

        .login-link i {
            font-size: 0.8rem;
            transition: transform 0.3s ease;
        }

        .login-link:hover i {
            transform: translateX(3px);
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
            
            .register-wrapper {
                padding: 10px;
            }
        }

        @media (max-width: 480px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .form-side {
                padding: 1.5rem;
            }
            
            .brand-side {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="register-wrapper">
        <div class="register-card" data-aos="fade-up" data-aos-duration="800">
            <div class="card-flex">
                <!-- Left side - Branding/Welcome -->
                <div class="brand-side" data-aos="fade-right" data-aos-delay="200">
                    <div class="brand-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="brand-title">
                        Welcome to<br>EduSwap
                    </div>
                    <p class="brand-description">
                        Join a community of passionate learners and expert teachers. Share knowledge, grow skills, and shape your future.
                    </p>
                    <ul class="feature-list">
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>100+ expert teachers</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>500+ free courses</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Interactive learning</span>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <span>Skill certification</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Right side - Form -->
                <div class="form-side" data-aos="fade-left" data-aos-delay="200">
                    <div class="form-header">
                        <h3>Create account</h3>
                        <p>Fill in your details to get started</p>
                    </div>
                    
                    <?php if(isset($error)): ?>
                        <div class="alert">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-user me-2"></i>Username
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-user"></i>
                                    </span>
                                    <input type="text" class="form-control" name="username" 
                                           placeholder="johndoe" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-envelope me-2"></i>Email
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                    <input type="email" class="form-control" name="email" 
                                           placeholder="john@example.com" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-lock me-2"></i>Password
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" class="form-control" name="password" 
                                       placeholder="Create a password" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-user-tag me-2"></i>Join as
                            </label>
                            <select class="form-select" name="role" required>
                                <option value="student">Student</option>
                                <option value="teacher">Teacher</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn-register">
                            <i class="fas fa-user-plus me-2"></i>Create Account
                        </button>
                    </form>
                    
                    <div class="form-footer">
                        <p class="mb-2" style="color:white;">
                            Already have an account? 
                            <a href="login.php" class="login-link fw-medium">
                                Sign in <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </p>
                        <p class="terms-text">
                            By joining, you agree to our 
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