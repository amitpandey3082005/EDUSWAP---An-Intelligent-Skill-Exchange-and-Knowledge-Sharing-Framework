<?php
include 'config.php';
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get current user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Get all teachers with follower counts and course counts
$teachers_query = "
    SELECT u.*, 
           COUNT(DISTINCT f.id) as follower_count,
           COUNT(DISTINCT c.id) as course_count
    FROM users u 
    LEFT JOIN followers f ON u.id = f.teacher_id 
    LEFT JOIN courses c ON u.id = c.teacher_id 
    WHERE u.role = 'teacher' 
    GROUP BY u.id 
    ORDER BY follower_count DESC, u.username ASC
";
$teachers_stmt = $pdo->query($teachers_query);
$teachers = $teachers_stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle follow/unfollow actions
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && isset($_POST['teacher_id'])) {
    $teacher_id = $_POST['teacher_id'];
    $action = $_POST['action'];
    
    if($action == 'follow') {
        // Check if already following
        $checkStmt = $pdo->prepare("SELECT * FROM followers WHERE teacher_id = ? AND student_id = ?");
        $checkStmt->execute([$teacher_id, $_SESSION['user_id']]);
        
        if($checkStmt->rowCount() == 0) {
            $followStmt = $pdo->prepare("INSERT INTO followers (teacher_id, student_id) VALUES (?, ?)");
            $followStmt->execute([$teacher_id, $_SESSION['user_id']]);
            $_SESSION['success'] = "You are now following this teacher!";
        }
    } elseif($action == 'unfollow') {
        $unfollowStmt = $pdo->prepare("DELETE FROM followers WHERE teacher_id = ? AND student_id = ?");
        $unfollowStmt->execute([$teacher_id, $_SESSION['user_id']]);
        $_SESSION['success'] = "You have unfollowed this teacher.";
    }
    
    header("Location: browse_teachers.php");
    exit();
}

// Get following status for all teachers
$following_status = [];
if($user['role'] == 'student') {
    $followStmt = $pdo->prepare("SELECT teacher_id FROM followers WHERE student_id = ?");
    $followStmt->execute([$_SESSION['user_id']]);
    $following = $followStmt->fetchAll(PDO::FETCH_COLUMN);
    $following_status = array_flip($following);
}

// Get total stats
$total_teachers = count($teachers);
$total_courses = array_sum(array_column($teachers, 'course_count'));
$total_followers = array_sum(array_column($teachers, 'follower_count'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="./88bc6e9b5_logo.png" type="image/x-icon">
    <title>Browse Teachers - EduSwap</title>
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
            color: var(--text-primary);
            min-height: 100vh;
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

        /* Header */
        .page-header {
            background: linear-gradient(135deg, #0a0f1e 0%, #1a1f35 100%);
            color: white;
            padding: 100px 0 60px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 50%, rgba(102, 126, 234, 0.15) 0%, transparent 50%);
        }

        .page-header::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 80%;
            height: 200%;
            background: radial-gradient(circle, rgba(240, 147, 251, 0.1) 0%, transparent 60%);
            border-radius: 50%;
        }

        .page-header-content {
            position: relative;
            z-index: 2;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, var(--accent), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }

        /* Stats Cards */
        .stats-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            height: 100%;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            border-color: rgba(102, 126, 234, 0.3);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        }

        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        /* Teacher Cards */
        .teacher-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
        }

        .teacher-card:hover {
            transform: translateY(-5px);
            border-color: rgba(102, 126, 234, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .teacher-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            margin-bottom: 1rem;
        }

        .teacher-avatar:hover {
            border-color: var(--accent);
        }

        .popular-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            z-index: 2;
        }

        .stats-badge {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid var(--glass-border);
            color: var(--text-primary);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .teacher-bio {
            color: var(--text-secondary);
            font-size: 0.9rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        /* Buttons */
        .btn-theme {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            padding: 8px 16px;
            border-radius: 30px;
            color: white;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-theme:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
            color: white;
        }

        .btn-outline-theme {
            background: transparent;
            border: 1px solid var(--primary);
            padding: 6px 14px;
            border-radius: 30px;
            color: var(--primary);
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-outline-theme:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        .btn-danger-outline {
            background: transparent;
            border: 1px solid #dc3545;
            padding: 6px 14px;
            border-radius: 30px;
            color: #dc3545;
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-danger-outline:hover {
            background: #dc3545;
            color: white;
        }

        /* Search Box */
        .search-box {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .input-group-text {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid var(--glass-border);
            border-right: none;
            color: var(--primary);
        }

        .form-control {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid var(--glass-border);
            border-left: none;
            color: var(--text-primary);
            padding: 10px 15px;
        }

        .form-control:focus {
            background: rgba(0, 0, 0, 0.4);
            border-color: var(--primary);
            box-shadow: none;
            color: var(--text-primary);
        }

        .form-control::placeholder {
            color: var(--text-secondary);
            opacity: 0.5;
        }

        .filter-btn {
            background: transparent;
            border: 1px solid var(--glass-border);
            padding: 8px 16px;
            border-radius: 30px;
            color: var(--text-secondary);
            font-size: 0.85rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .filter-btn:hover, .filter-btn.active {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border-color: transparent;
        }

        /* Alerts */
        .alert-success {
            background: rgba(40, 167, 69, 0.15);
            border: 1px solid rgba(40, 167, 69, 0.3);
            color: #8bc34a;
            border-radius: 12px;
            backdrop-filter: blur(5px);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
            opacity: 0.5;
        }

        .empty-state h3 {
            color: var(--text-primary);
            margin-bottom: 1rem;
        }

        .empty-state p {
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
        }

        /* Theme Text */
        .theme-text-gradient {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2rem;
            }
            
            .page-header {
                padding: 80px 0 40px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
 <?php
    include 'navigation.php';
 ?>
    <!-- Header -->
    <div class="page-header">
        <div class="container">
            <div class="page-header-content">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1>Discover Amazing Teachers</h1>
                        <p class="text-secondary mb-0">Connect with expert educators and expand your learning journey</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <!-- Messages -->
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" data-aos="fade-down">
                <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Stats Overview -->
        <div class="row g-4 mb-5" data-aos="fade-up">
            <div class="col-md-4">
                <div class="stats-card text-center">
                    <div class="stats-number"><?php echo $total_teachers; ?></div>
                    <div class="text-secondary">Expert Teachers</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card text-center">
                    <div class="stats-number"><?php echo $total_courses; ?></div>
                    <div class="text-secondary">Available Courses</div>
                </div>
            </div>
           
        </div>

        <!-- Search and Filter Section -->
        <div class="search-box" data-aos="fade-up">
            <div class="row g-3 align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" class="form-control bg-transparent" id="teacherSearch" placeholder="Search teachers by name...">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-2 justify-content-md-end flex-wrap">
                        <button class="filter-btn active" data-filter="all">All Teachers</button>
                        <button class="filter-btn" data-filter="popular">Most Popular</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Teachers Grid -->
        <div class="row g-4" id="teachersGrid">
            <?php foreach($teachers as $index => $teacher): 
                $is_popular = $teacher['follower_count'] >= 10;
            ?>
            <div class="col-xl-4 col-lg-6 teacher-item" 
                 data-aos="fade-up" 
                 data-aos-delay="<?php echo ($index % 3) * 100; ?>"
                 data-name="<?php echo strtolower($teacher['username']); ?>"
                 data-popular="<?php echo $is_popular ? 'yes' : 'no'; ?>">
                <div class="teacher-card text-center">
                    <!-- Popular Badge -->
                    <?php if($is_popular): ?>
                    <div class="popular-badge">
                        <i class="fas fa-fire me-1"></i>Popular
                    </div>
                    <?php endif; ?>
                    
                    <!-- Teacher Avatar -->
                    <img src="uploads/<?php echo $teacher['profile_pic']; ?>" 
                         class="teacher-avatar" 
                         alt="<?php echo htmlspecialchars($teacher['username']); ?>"
                         onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($teacher['username']); ?>&background=667eea&color=fff&size=100'">
                    
                    <!-- Teacher Info -->
                    <h4 class="theme-text-gradient mb-2"><?php echo htmlspecialchars($teacher['username']); ?></h4>
                    
                    <p class="teacher-bio">
                        <?php echo !empty($teacher['bio']) ? htmlspecialchars($teacher['bio']) : 'Passionate educator dedicated to student success'; ?>
                    </p>
                    
                    <!-- Stats -->
                    <div class="d-flex justify-content-center gap-2 mb-3">
                        <span class="stats-badge">
                            <i class="fas fa-users me-1"></i><?php echo $teacher['follower_count']; ?>
                        </span>
                        <span class="stats-badge">
                            <i class="fas fa-book me-1"></i><?php echo $teacher['course_count']; ?>
                        </span>
                    </div>
                    
                    <!-- Actions -->
                    <div class="d-flex gap-2 mb-3">
                        <a href="profile.php?user_id=<?php echo $teacher['id']; ?>" 
                           class="btn-outline-theme flex-fill">
                            <i class="fas fa-eye me-1"></i>Profile
                        </a>
                        
                        <?php if($user['role'] == 'student'): ?>
                            <?php if(isset($following_status[$teacher['id']])): ?>
                                <form method="POST" class="flex-fill">
                                    <input type="hidden" name="teacher_id" value="<?php echo $teacher['id']; ?>">
                                    <input type="hidden" name="action" value="unfollow">
                                    <button type="submit" class="btn-danger-outline w-100">
                                        <i class="fas fa-user-minus me-1"></i>Unfollow
                                    </button>
                                </form>
                            <?php else: ?>
                                <form method="POST" class="flex-fill">
                                    <input type="hidden" name="teacher_id" value="<?php echo $teacher['id']; ?>">
                                    <input type="hidden" name="action" value="follow">
                                    <button type="submit" class="btn-theme w-100">
                                        <i class="fas fa-user-plus me-1"></i>Follow
                                    </button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    
                    <!-- View Courses Link -->
                    <a href="dashboard.php?teacher=<?php echo $teacher['id']; ?>" class="btn-outline-theme w-100 d-block text-center">
                        <i class="fas fa-graduation-cap me-1"></i>View Courses
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Empty State -->
        <?php if(count($teachers) === 0): ?>
        <div class="empty-state" data-aos="fade-up">
            <i class="fas fa-chalkboard-teacher"></i>
            <h3>No Teachers Available</h3>
            <p>We're working on bringing amazing educators to the platform.</p>
            <a href="dashboard.php" class="btn-theme">
                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
            </a>
        </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(10, 15, 30, 0.95) !important';
            } else {
                navbar.style.background = 'rgba(10, 15, 30, 0.8) !important';
            }
        });

        // Search functionality
        document.getElementById('teacherSearch').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            document.querySelectorAll('.teacher-item').forEach(item => {
                const name = item.getAttribute('data-name');
                item.style.display = name.includes(searchTerm) ? 'block' : 'none';
            });
        });

        // Filter functionality
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                const filter = this.getAttribute('data-filter');
                document.querySelectorAll('.teacher-item').forEach(item => {
                    if(filter === 'all' || (filter === 'popular' && item.getAttribute('data-popular') === 'yes')) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>