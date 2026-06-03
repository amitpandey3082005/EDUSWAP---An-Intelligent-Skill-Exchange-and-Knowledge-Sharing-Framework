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

if($user['role'] != 'student') {
    header("Location: dashboard.php");
    exit();
}

// Get teachers the student is following
$following_query = "
    SELECT u.*, 
           COUNT(DISTINCT c.id) as course_count,
           f.created_at as followed_at
    FROM followers f 
    JOIN users u ON f.teacher_id = u.id 
    LEFT JOIN courses c ON u.id = c.teacher_id 
    WHERE f.student_id = ? 
    GROUP BY u.id 
    ORDER BY f.created_at DESC
";
$following_stmt = $pdo->prepare($following_query);
$following_stmt->execute([$_SESSION['user_id']]);
$following = $following_stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle unfollow action
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'unfollow' && isset($_POST['teacher_id'])) {
    $teacher_id = $_POST['teacher_id'];
    
    $unfollowStmt = $pdo->prepare("DELETE FROM followers WHERE teacher_id = ? AND student_id = ?");
    $unfollowStmt->execute([$teacher_id, $_SESSION['user_id']]);
    $_SESSION['success'] = "You have unfollowed this teacher.";
    
    header("Location: following.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Following - EduSwap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="shortcut icon" href="./88bc6e9b5_logo.png" type="image/x-icon">
    <style>
        <?php echo str_replace('<style>', '', str_replace('</style>', '', getThemeStyles())); ?>
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            padding-top: 80px;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .profile-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 60px 0 40px;
            margin-bottom: 40px;
            margin-top: -80px;
        }

        .teacher-item {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: none;
        }
        
        .teacher-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }
        
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            border-left: 4px solid var(--primary);
            margin-bottom: 1.5rem;
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        .btn-theme {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-theme:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .theme-text-gradient {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .teacher-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include 'navigation.php'; ?>

    <!-- Header -->
    <div class="profile-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8" data-aos="fade-right">
                    <h1 class="display-5 fw-bold mb-3 mt-2">Your Following List</h1>
                    <p class="lead mb-0">Manage your followed educators and stay updated with their courses</p>
                </div>
                <div class="col-md-4 text-center" data-aos="fade-left">
                    <i class="fas fa-user-friends fa-5x text-white opacity-75 mt-2"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <!-- Messages -->
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" data-aos="fade-down">
                <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Stats Card -->
        <div class="row mb-4">
            <div class="col-md-6 col-lg-4 mx-auto">
                <div class="stats-card" data-aos="fade-up">
                    <div class="stats-number"><?php echo count($following); ?></div>
                    <small>Teachers Followed</small>
                </div>
            </div>
        </div>

        <!-- Following List -->
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <?php if(count($following) > 0): ?>
                    <div class="row">
                        <?php foreach($following as $teacher): 
                            // Get follower count for each teacher
                            $teacher_follower_stmt = $pdo->prepare("SELECT COUNT(*) as count FROM followers WHERE teacher_id = ?");
                            $teacher_follower_stmt->execute([$teacher['id']]);
                            $teacher_follower_count = $teacher_follower_stmt->fetch()['count'];
                        ?>
                        <div class="col-md-6 mb-4" data-aos="fade-up">
                            <div class="teacher-item h-100">
                                <div class="row align-items-center h-100">
                                    <div class="col-auto">
                                        <img src="uploads/<?php echo $teacher['profile_pic']; ?>" 
                                             class="teacher-avatar" 
                                             alt="<?php echo htmlspecialchars($teacher['username']); ?>"
                                             onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($teacher['username']); ?>&background=667eea&color=fff&size=60'">
                                    </div>
                                    <div class="col">
                                        <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($teacher['username']); ?></h5>
                                        <p class="text-muted mb-1 small">
                                            <i class="fas fa-book me-1"></i><?php echo $teacher['course_count']; ?> courses
                                        </p>
                                        <p class="text-muted mb-1 small">
                                            <i class="fas fa-users me-1"></i><?php echo $teacher_follower_count; ?> followers
                                        </p>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>Followed since <?php echo date('M j, Y', strtotime($teacher['followed_at'])); ?>
                                        </small>
                                    </div>
                                    <div class="col-auto">
                                        <div class="d-flex flex-column gap-2">
                                            <a href="profile.php?user_id=<?php echo $teacher['id']; ?>" 
                                               class="btn btn-outline-theme btn-sm">
                                                <i class="fas fa-eye me-1"></i>Profile
                                            </a>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="teacher_id" value="<?php echo $teacher['id']; ?>">
                                                <input type="hidden" name="action" value="unfollow">
                                                <button type="submit" 
                                                        class="btn btn-outline-danger btn-sm"
                                                        onclick="return confirm('Are you sure you want to unfollow <?php echo htmlspecialchars($teacher['username']); ?>?')">
                                                    <i class="fas fa-user-minus me-1"></i>Unfollow
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Teacher Bio (if available) -->
                                <?php if(!empty($teacher['bio'])): ?>
                                <div class="mt-3 pt-3 border-top">
                                    <p class="text-muted small mb-0">
                                        <i class="fas fa-quote-left me-1"></i>
                                        <?php echo htmlspecialchars(substr($teacher['bio'], 0, 120)); ?>
                                        <?php if(strlen($teacher['bio']) > 120): ?>...<?php endif; ?>
                                    </p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5" data-aos="fade-up">
                        <div class="empty-state">
                            <i class="fas fa-users fa-4x text-muted mb-4"></i>
                            <h3 class="text-muted mb-3">Not Following Any Teachers Yet</h3>
                            <p class="text-muted mb-4 lead">Start following teachers to see their updates, new courses, and stay connected with your favorite educators.</p>
                            <div class="d-flex justify-content-center gap-3">
                                <a href="browse_teachers.php" class="btn btn-theme btn-lg">
                                    <i class="fas fa-search me-2"></i>Browse Teachers
                                </a>
                                <a href="dashboard.php" class="btn btn-outline-theme btn-lg">
                                    <i class="fas fa-graduation-cap me-2"></i>Explore Courses
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Stats Section -->
        <?php if(count($following) > 0): ?>
        <div class="row mt-5">
            <div class="col-12">
                <div class="stats-card" data-aos="fade-up">
                    <h5 class="theme-text-gradient mb-4">Your Following Summary</h5>
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="stats-number"><?php echo count($following); ?></div>
                            <small>Total Teachers</small>
                        </div>
                        <div class="col-4">
                            <?php
                            $total_courses = 0;
                            foreach($following as $teacher) {
                                $total_courses += $teacher['course_count'];
                            }
                            ?>
                            <div class="stats-number"><?php echo $total_courses; ?></div>
                            <small>Available Courses</small>
                        </div>
                        <div class="col-4">
                            <?php
                            $oldest_follow = null;
                            if(count($following) > 0) {
                                $oldest_follow = min(array_column($following, 'followed_at'));
                            }
                            ?>
                            <div class="stats-number">
                                <?php 
                                if($oldest_follow) {
                                    $months = round((time() - strtotime($oldest_follow)) / (30 * 24 * 60 * 60));
                                    echo $months > 0 ? $months : '<1';
                                } else {
                                    echo '0';
                                }
                                ?>
                            </div>
                            <small>Months Following</small>
                        </div>
                    </div>
                </div>
            </div>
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

        // Navbar background on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 100) {
                navbar.style.background = 'rgba(255, 255, 255, 0.98)';
            } else {
                navbar.style.background = 'rgba(255, 255, 255, 0.95)';
            }
        });

        // Confirmation for unfollow
        document.querySelectorAll('form[action=""]').forEach(form => {
            form.addEventListener('submit', function(e) {
                const teacherName = this.closest('.teacher-item').querySelector('h5').textContent;
                if(!confirm(`Are you sure you want to unfollow ${teacherName}?`)) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>