<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSwap - Learn & Teach Skills</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="shortcut icon" href="./88bc6e9b5_logo.png" type="image/x-icon">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --accent: #f093fb;
            --dark-bg: #0a0f1e;
            --glass-bg: rgba(15, 25, 45, 0.6);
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
            color: var(--text-primary);
            overflow-x: hidden;
        }

        /* Glassmorphism Effect */
        .glass {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
        }

        /* Navigation */
        .navbar {
            background: rgba(10, 15, 30, 0.8) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(102, 126, 234, 0.2);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-link {
            color: var(--text-primary) !important;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: var(--primary) !important;
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #0a0f1e 0%, #1a1f35 100%);
            color: white;
            padding: 120px 0 100px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 50%, rgba(102, 126, 234, 0.15) 0%, transparent 50%);
        }

        .hero-section::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 80%;
            height: 200%;
            background: radial-gradient(circle, rgba(240, 147, 251, 0.1) 0%, transparent 60%);
            border-radius: 50%;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #fff, var(--accent), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientShift 8s ease infinite;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            color: var(--text-secondary);
        }

        .btn-glow {
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-glow:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(102, 126, 234, 0.5);
            color: white;
        }

        .btn-outline-glass {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 12px 30px;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
        }

        .btn-outline-glass:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--primary);
            color: white;
            transform: translateY(-3px);
        }

        /* Features Section */
        .features-section {
            padding: 100px 0;
            background: var(--dark-bg);
            position: relative;
        }

        .section-title {
            font-size: 2.8rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 3rem;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .feature-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 25px;
            padding: 2.5rem;
            text-align: center;
            transition: all 0.4s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.05), transparent);
            transition: left 0.7s ease;
        }

        .feature-card:hover::before {
            left: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: rgba(102, 126, 234, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 0 20px rgba(102, 126, 234, 0.2);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.2), rgba(118, 75, 162, 0.2));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: var(--primary);
            border: 1px solid rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            transform: rotateY(180deg);
        }

     

        /* Teachers Section */
        .teachers-section {
            padding: 100px 0;
            background: var(--dark-bg);
        }

        .teacher-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 25px;
            overflow: hidden;
            transition: all 0.4s ease;
            height: 100%;
        }

        .teacher-card:hover {
            transform: translateY(-10px);
            border-color: rgba(102, 126, 234, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 0 20px rgba(102, 126, 234, 0.2);
        }

        .teacher-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-bottom: 1px solid rgba(102, 126, 234, 0.2);
            transition: all 0.5s ease;
        }

        .teacher-card:hover .teacher-img {
            transform: scale(1.05);
            filter: brightness(1.1);
        }

        .teacher-info {
            padding: 1.8rem;
        }

        /* How It Works */
        .how-it-works {
            padding: 100px 0;
            background: #0c1122;
            position: relative;
        }

        .step-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 25px;
            padding: 2.5rem 1.5rem;
            text-align: center;
            position: relative;
            transition: all 0.4s ease;
            height: 100%;
        }

        .step-card:hover {
            transform: translateY(-10px);
            border-color: rgba(102, 126, 234, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .step-number {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.5rem;
            position: absolute;
            top: -30px;
            left: 50%;
            transform: translateX(-50%);
            border: 3px solid var(--dark-bg);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        /* CTA Section */
        .cta-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #0a0f1e, #151e32);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -20%;
            width: 140%;
            height: 200%;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.15) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .cta-title {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #fff, var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            position: relative;
            z-index: 2;
        }

        /* Footer */
        .footer {
            background: #080c18;
            color: var(--text-secondary);
            padding: 60px 0 20px;
            border-top: 1px solid rgba(102, 126, 234, 0.2);
        }

        .footer-brand {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .footer-links a {
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.3s ease;
            line-height: 2.2;
        }

        .footer-links a:hover {
            color: var(--primary);
            transform: translateX(5px);
            display: inline-block;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(102, 126, 234, 0.2);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.3s ease;
            margin-right: 10px;
        }

        .social-links a:hover {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            transform: translateY(-5px);
            border-color: transparent;
        }

        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .float-animation {
            animation: float 6s ease-in-out infinite;
        }

        /* Pulse Animation */
        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3); }
            50% { box-shadow: 0 5px 30px rgba(102, 126, 234, 0.6); }
            100% { box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .cta-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap me-2"></i>EduSwap
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#how-it-works">How It Works</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#teachers">Teachers</a>
                    </li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="profile.php">Profile</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn-glow ms-2" href="register.php">Get Started</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content" data-aos="fade-right">
                    <h1 class="hero-title">Learn & Teach Skills on EduSwap</h1>
                    <p class="hero-subtitle">Join our revolutionary platform where knowledge meets opportunity. Share your expertise, learn from others, and build a community of lifelong learners.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <?php if(!isset($_SESSION['user_id'])): ?>
                            <a href="register.php" class="btn-glow pulse">
                                <i class="fas fa-rocket me-2"></i>Start Your Journey
                            </a>
                            <a href="#features" class="btn-outline-glass">
                                <i class="fas fa-play-circle me-2"></i>Learn More
                            </a>
                        <?php else: ?>
                            <a href="dashboard.php" class="btn-glow pulse">
                                <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                    <div class="text-center float-animation">
                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                             alt="EduSwap Learning" class="img-fluid rounded-4 shadow-lg" style="max-height: 500px; border: 1px solid rgba(102, 126, 234, 0.3);">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features-section">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">Why Choose EduSwap?</h2>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h4 class="text-white">Expert Teachers</h4>
                        <p class="text-secondary">Learn from industry experts and passionate educators who are dedicated to your success.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-video"></i>
                        </div>
                        <h4 class="text-white">Video Lectures</h4>
                        <p class="text-secondary">Access high-quality video content with interactive features and downloadable resources.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4 class="text-white">Community Learning</h4>
                        <p class="text-secondary">Join a vibrant community of learners, ask questions, and collaborate on projects.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h4 class="text-white">Skill Certification</h4>
                        <p class="text-secondary">Earn certificates for completed courses and showcase your skills to the world.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="500">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4 class="text-white">Mobile Friendly</h4>
                        <p class="text-secondary">Learn on the go with our responsive design that works perfectly on all devices.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="600">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>
                        <h4 class="text-white">Completely Free</h4>
                        <p class="text-secondary">Access all courses and features without any cost. Education should be accessible to all.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <!-- Teachers Section -->
    <section id="teachers" class="teachers-section">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">Meet Our Expert Teachers</h2>
            <div class="row">
                <?php
                $stmt = $pdo->query("
                    SELECT u.*, COUNT(DISTINCT c.id) as course_count, COUNT(DISTINCT e.id) as student_count 
                    FROM users u 
                    LEFT JOIN courses c ON u.id = c.teacher_id 
                    LEFT JOIN enrollments e ON c.id = e.course_id 
                    WHERE u.role = 'teacher' 
                    GROUP BY u.id 
                    LIMIT 4
                ");
                $delay = 100;
                while($teacher = $stmt->fetch(PDO::FETCH_ASSOC)):
                ?>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                    <div class="teacher-card">
                        <img src="uploads/<?php echo $teacher['profile_pic'] ?? 'default.jpg'; ?>" class="teacher-img" alt="<?php echo htmlspecialchars($teacher['username']); ?>">
                        <div class="teacher-info">
                            <h5 class="text-white"><?php echo htmlspecialchars($teacher['username']); ?></h5>
                            <p class="text-secondary small"><?php echo htmlspecialchars(substr($teacher['bio'] ?? 'Passionate Educator', 0, 80)); ?>...</p>
                            <div class="d-flex justify-content-between text-secondary small">
                                <span><i class="fas fa-book text-primary me-1"></i> <?php echo $teacher['course_count']; ?> Courses</span>
                                <span><i class="fas fa-users text-primary me-1"></i> <?php echo $teacher['student_count']; ?> Students</span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                $delay += 100;
                endwhile; 
                ?>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="how-it-works">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">How EduSwap Works</h2>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h5 class="text-white mt-4">Sign Up</h5>
                        <p class="text-secondary">Create your free account as a student or teacher in just 30 seconds.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h5 class="text-white mt-4">Explore Courses</h5>
                        <p class="text-secondary">Browse through hundreds of courses across various categories.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h5 class="text-white mt-4">Start Learning</h5>
                        <p class="text-secondary">Enroll in courses, watch videos, and interact with teachers.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="step-card">
                        <div class="step-number">4</div>
                        <h5 class="text-white mt-4">Share Knowledge</h5>
                        <p class="text-secondary">Create your own courses and share your expertise with others.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center" data-aos="zoom-in">
                    <h2 class="cta-title">Ready to Start Your Learning Journey?</h2>
                    <p class="text-secondary mb-4 fs-5">Join thousands of students and teachers already transforming their lives with EduSwap.</p>
                    <?php if(!isset($_SESSION['user_id'])): ?>
                        <a href="register.php" class="btn-glow btn-lg pulse">
                            <i class="fas fa-user-plus me-2"></i>Join EduSwap Now
                        </a>
                    <?php else: ?>
                        <a href="dashboard.php" class="btn-glow btn-lg pulse">
                            <i class="fas fa-tachometer-alt me-2"></i>Continue Learning
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="footer-brand">EduSwap</div>
                    <p class="text-secondary">Transforming education through community-driven learning and skill sharing.</p>
                    <div class="social-links mt-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="text-white">Quick Links</h5>
                    <div class="footer-links">
                        <a href="#features">Features</a><br>
                        <a href="#how-it-works">How It Works</a><br>
                        <a href="#teachers">Teachers</a><br>
                        <a href="about.php">About Us</a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="text-white">Support</h5>
                    <div class="footer-links">
                        <a href="help.php">Help Center</a><br>
                        <a href="contact.php">Contact Us</a><br>
                        <a href="privacy.php">Privacy Policy</a><br>
                        <a href="terms.php">Terms of Service</a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5 class="text-white">Newsletter</h5>
                    <p class="text-secondary">Subscribe to get updates on new courses and features.</p>
                    <div class="input-group">
                        <input type="email" class="form-control bg-transparent text-white border-secondary" placeholder="Enter your email" style="backdrop-filter: blur(5px);">
                        <button class="btn btn-outline-primary" type="button">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(102, 126, 234, 0.2);">
            <div class="row">
                <div class="col-md-6">
                    <p class="text-secondary">&copy; 2025 EduSwap. All rights reserved. Designed And Developed by "Amit Pandey"</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-secondary">Made with <i class="fas fa-heart text-danger"></i> for the education community</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS (Animate On Scroll)
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Navbar background on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 100) {
                navbar.style.background = 'rgba(10, 15, 30, 0.95) !important';
                navbar.style.backdropFilter = 'blur(12px)';
            } else {
                navbar.style.background = 'rgba(10, 15, 30, 0.8) !important';
                navbar.style.backdropFilter = 'blur(12px)';
            }
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>