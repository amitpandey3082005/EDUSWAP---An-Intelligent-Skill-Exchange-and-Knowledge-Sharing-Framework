<?php 
include 'config.php';
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - EduSwap</title>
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
            --card-bg: #ffffff;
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

        /* Navigation - matching index page */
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

        /* Dashboard Header - matching hero gradient */
        .dashboard-header {
            background: linear-gradient(135deg, #0a0f1e 0%, #1a1f35 100%);
            color: white;
            padding: 100px 0 60px;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 50%, rgba(102, 126, 234, 0.15) 0%, transparent 50%);
        }

        .dashboard-header::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 80%;
            height: 200%;
            background: radial-gradient(circle, rgba(240, 147, 251, 0.1) 0%, transparent 60%);
            border-radius: 50%;
        }

        .welcome-text {
            position: relative;
            z-index: 2;
        }

        .welcome-text h1 {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, var(--accent), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }

        .role-badge {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 0.5rem 1.5rem;
            border-radius: 30px;
            color: white;
            font-weight: 500;
            display: inline-block;
        }

        /* Stats Cards - glassmorphism */
        .stats-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 25px;
            padding: 2rem;
            transition: all 0.4s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.05), transparent);
            transition: left 0.7s ease;
        }

        .stats-card:hover::before {
            left: 100%;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            border-color: rgba(102, 126, 234, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .stats-icon {
            font-size: 2rem;
            color: var(--primary);
            opacity: 0.5;
            margin-top: 1rem;
        }

        /* Course Cards - glassmorphism */
        .course-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 25px;
            overflow: hidden;
            transition: all 0.4s ease;
            height: 100%;
        }

        .course-card:hover {
            transform: translateY(-5px);
            border-color: rgba(102, 126, 234, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .course-header {
            height: 140px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.2), rgba(118, 75, 162, 0.2));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 3rem;
            border-bottom: 1px solid var(--glass-border);
        }

        .course-body {
            padding: 1.8rem;
        }

        .course-body h4, .course-body h5 {
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 0.8rem;
        }

        .course-body p {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Buttons */
        .btn-theme {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 12px;
            color: white;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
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
            padding: 0.6rem 1.2rem;
            border-radius: 12px;
            color: var(--primary);
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-outline-theme:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        .btn-light-custom {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .btn-light-custom:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            transform: translateY(-2px);
        }

        /* Badge */
        .badge-theme {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
        }

        /* Section Headers */
        .section-header {
            color: var(--text-primary);
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .section-header i {
            margin-right: 10px;
            color: var(--primary);
        }

        /* Enrolled List */
        .enrolled-list {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 25px;
            padding: 1rem;
        }

        .enrolled-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem;
            border-bottom: 1px solid var(--glass-border);
        }

        .enrolled-item:last-child {
            border-bottom: none;
        }

        .enrolled-item h6 {
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 0.2rem;
        }

        .enrolled-item small {
            color: var(--text-secondary);
        }

        /* Activity List */
        .activity-list {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 25px;
            padding: 1rem;
        }

        .activity-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid var(--glass-border);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            margin-right: 15px;
        }

        /* Modals */
        .modal-content {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 25px;
        }

        .modal-header {
            border-bottom: 1px solid var(--glass-border);
            padding: 1.5rem;
        }

        .modal-header h5 {
            color: var(--text-primary);
            font-weight: 600;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            border-top: 1px solid var(--glass-border);
            padding: 1.5rem;
        }

        .form-label {
            color: var(--text-primary);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            color: var(--text-primary);
            padding: 0.7rem 1rem;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(0, 0, 0, 0.4);
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
            color: var(--text-primary);
        }

        .form-control::placeholder {
            color: var(--text-secondary);
            opacity: 0.5;
        }

        .form-select option {
            background: var(--dark-bg);
            color: var(--text-primary);
        }

        /* Alerts */
        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            border: 1px solid rgba(40, 167, 69, 0.3);
            color: #8bc34a;
            border-radius: 12px;
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #ff8a8a;
            border-radius: 12px;
        }

        /* Text colors */
        .text-muted-custom {
            color: var(--text-secondary) !important;
        }

        .gradient-text {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Border */
        .border-custom {
            border: 1px solid var(--glass-border) !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .welcome-text h1 {
                font-size: 2rem;
            }
            
            .dashboard-header {
                padding: 80px 0 40px;
            }
        }
    </style>
    <link rel="shortcut icon" href="./88bc6e9b5_logo.png" type="image/x-icon">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap me-2"></i>EduSwap
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fas fa-home me-1"></i>Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php"><i class="fas fa-user me-1"></i>Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="chatbot.php"><i class="fas fa-robot me-1"></i>EduBot</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8" data-aos="fade-right">
                    <div class="welcome-text">
                        <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>! 👋</h1>
                        <p class="text-secondary mb-3">Here's what's happening with your learning journey today.</p>
                        <span class="role-badge">
                            <i class="fas <?php echo $_SESSION['role'] == 'teacher' ? 'fa-chalkboard-teacher' : 'fa-user-graduate'; ?> me-2"></i>
                            <?php echo ucfirst($_SESSION['role']); ?>
                        </span>
                    </div>
                </div>
                <div class="col-md-4 text-end d-none d-md-block" data-aos="fade-left">
                    <i class="fas fa-tachometer-alt fa-5x" style="color: rgba(255,255,255,0.2);"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4 mb-5">
        <!-- Messages -->
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" data-aos="fade-down">
                <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert" data-aos="fade-down">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Quick Stats -->
        <div class="row mb-5">
            <?php if($_SESSION['role'] == 'student'): ?>
                <?php
                $enrolled_courses = $pdo->prepare("SELECT COUNT(*) as count FROM enrollments WHERE student_id = ?");
                $enrolled_courses->execute([$_SESSION['user_id']]);
                $enrolled_count = $enrolled_courses->fetch()['count'];

                $completed_courses = $pdo->prepare("SELECT COUNT(DISTINCT course_id) as count FROM enrollments WHERE student_id = ?");
                $completed_courses->execute([$_SESSION['user_id']]);
                $completed_count = $completed_courses->fetch()['count'];
                ?>
                <div class="col-md-4 mb-4" data-aos="fade-up">
                    <div class="stats-card">
                        <div class="stats-number"><?php echo $enrolled_count; ?></div>
                        <h6 class="text-white">Enrolled Courses</h6>
                        <div class="stats-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="stats-card">
                        <div class="stats-number"><?php echo $completed_count; ?></div>
                        <h6 class="text-white">Completed Courses</h6>
                        <div class="stats-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="stats-card">
                        <div class="stats-number">0</div>
                        <h6 class="text-white">Certificates</h6>
                        <div class="stats-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <?php
                $total_courses = $pdo->prepare("SELECT COUNT(*) as count FROM courses WHERE teacher_id = ?");
                $total_courses->execute([$_SESSION['user_id']]);
                $courses_count = $total_courses->fetch()['count'];

                $total_students = $pdo->prepare("
                    SELECT COUNT(DISTINCT e.student_id) as count 
                    FROM enrollments e 
                    JOIN courses c ON e.course_id = c.id 
                    WHERE c.teacher_id = ?
                ");
                $total_students->execute([$_SESSION['user_id']]);
                $students_count = $total_students->fetch()['count'];

                $total_lectures = $pdo->prepare("
                    SELECT COUNT(*) as count 
                    FROM lectures l 
                    JOIN courses c ON l.course_id = c.id 
                    WHERE c.teacher_id = ?
                ");
                $total_lectures->execute([$_SESSION['user_id']]);
                $lectures_count = $total_lectures->fetch()['count'];
                ?>
                <div class="col-md-4 mb-4" data-aos="fade-up">
                    <div class="stats-card">
                        <div class="stats-number"><?php echo $courses_count; ?></div>
                        <h6 class="text-white">My Courses</h6>
                        <div class="stats-icon">
                            <i class="fas fa-chalkboard"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="stats-card">
                        <div class="stats-number"><?php echo $students_count; ?></div>
                        <h6 class="text-white">Total Students</h6>
                        <div class="stats-icon">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="stats-card">
                        <div class="stats-number"><?php echo $lectures_count; ?></div>
                        <h6 class="text-white">Total Lectures</h6>
                        <div class="stats-icon">
                            <i class="fas fa-video"></i>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Main Content -->
        <?php if($_SESSION['role'] == 'student'): ?>
            <!-- Student Dashboard -->
            <div class="row">
                <div class="col-lg-8" data-aos="fade-right">
                    <h3 class="section-header">
                        <i class="fas fa-compass"></i>Available Courses
                    </h3>
                    <div class="row">
                        <?php
                        $stmt = $pdo->prepare("
                            SELECT c.*, u.username as teacher_name 
                            FROM courses c 
                            JOIN users u ON c.teacher_id = u.id 
                            WHERE c.id NOT IN (
                                SELECT course_id FROM enrollments WHERE student_id = ?
                            )
                        ");
                        $stmt->execute([$_SESSION['user_id']]);
                        while($course = $stmt->fetch(PDO::FETCH_ASSOC)):
                        ?>
                        <div class="col-md-6 mb-4">
                            <div class="course-card">
                                <div class="course-header">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <div class="course-body">
                                    <h5><?php echo htmlspecialchars($course['title']); ?></h5>
                                    <p class="text-secondary mb-2">By: <?php echo htmlspecialchars($course['teacher_name']); ?></p>
                                    <p class="text-secondary small mb-3"><?php echo substr(htmlspecialchars($course['description']), 0, 80); ?>...</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge-theme">Free</span>
                                        <form method="POST" action="enroll.php">
                                            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                            <button type="submit" class="btn-theme btn-sm">
                                                <i class="fas fa-plus me-1"></i>Enroll
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                
                <div class="col-lg-4" data-aos="fade-left">
                    <h3 class="section-header">
                        <i class="fas fa-bookmark"></i>My Courses
                    </h3>
                    <div class="enrolled-list">
                        <?php
                        $stmt = $pdo->prepare("
                            SELECT c.*, u.username as teacher_name 
                            FROM courses c 
                            JOIN enrollments e ON c.id = e.course_id 
                            JOIN users u ON c.teacher_id = u.id 
                            WHERE e.student_id = ?
                        ");
                        $stmt->execute([$_SESSION['user_id']]);
                        if($stmt->rowCount() > 0):
                            while($course = $stmt->fetch(PDO::FETCH_ASSOC)):
                        ?>
                        <div class="enrolled-item">
                            <div>
                                <h6><?php echo htmlspecialchars($course['title']); ?></h6>
                                <small class="text-secondary">By: <?php echo htmlspecialchars($course['teacher_name']); ?></small>
                            </div>
                            <a href="course.php?id=<?php echo $course['id']; ?>" class="btn-outline-theme btn-sm">View</a>
                        </div>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <div class="text-center py-4 text-secondary">
                            <i class="fas fa-book-open fa-2x mb-2"></i>
                            <p>No enrolled courses yet</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
        <?php else: ?>
            <!-- Teacher Dashboard -->
            <div class="row">
                <div class="col-lg-8" data-aos="fade-right">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="section-header">
                            <i class="fas fa-chalkboard-teacher"></i>My Courses
                        </h3>
                        <button class="btn-theme" data-bs-toggle="modal" data-bs-target="#addCourseModal">
                            <i class="fas fa-plus me-2"></i>New Course
                        </button>
                    </div>
                    
                    <div class="row">
                        <?php
                        $stmt = $pdo->prepare("SELECT * FROM courses WHERE teacher_id = ?");
                        $stmt->execute([$_SESSION['user_id']]);
                        while($course = $stmt->fetch(PDO::FETCH_ASSOC)):
                            $enrollStmt = $pdo->prepare("SELECT COUNT(*) as count FROM enrollments WHERE course_id = ?");
                            $enrollStmt->execute([$course['id']]);
                            $enrollCount = $enrollStmt->fetch()['count'];
                            
                            $lectureStmt = $pdo->prepare("SELECT COUNT(*) as count FROM lectures WHERE course_id = ?");
                            $lectureStmt->execute([$course['id']]);
                            $lectureCount = $lectureStmt->fetch()['count'];
                        ?>
                       <div class="col-md-6 mb-4">
    <div class="course-card">
        <div class="course-header">
            <i class="fas fa-chalkboard-teacher"></i>
        </div>
        <div class="course-body">
            <h5><?php echo htmlspecialchars($course['title']); ?></h5>
            <p class="text-secondary small mb-3"><?php echo substr(htmlspecialchars($course['description']), 0, 80); ?>...</p>
            <div class="d-flex justify-content-between text-secondary small mb-3">
                <span><i class="fas fa-users me-1 text-primary"></i> <?php echo $enrollCount; ?> Students</span>
                <span><i class="fas fa-video me-1 text-primary"></i> <?php echo $lectureCount; ?> Lectures</span>
            </div>
            <div class="d-flex gap-2 mt-3">
                <a href="course.php?id=<?php echo $course['id']; ?>" class="btn-theme btn-sm flex-fill text-center">
                    <i class="fas fa-eye me-1"></i>View
                </a>
<a href="delete_lecture.php?id=<?php echo $course['id']; ?>" onclick="return confirm('Are you sure you want to delete this course? All lectures and enrollments will also be deleted!');" class="btn-outline-theme btn-sm flex-fill text-center" style="border-color: #dc3545; color: #dc3545;">
    <i class="fas fa-trash-alt me-1"></i>Delete
</a>
                <button class="btn-outline-theme btn-sm flex-fill" data-bs-toggle="modal" data-bs-target="#addLectureModal<?php echo $course['id']; ?>">
                    <i class="fas fa-plus me-1"></i>Lecture
                </button>
            </div>
        </div>
    </div>
</div>

                        <!-- Add Lecture Modal for each course -->
                        <div class="modal fade" id="addLectureModal<?php echo $course['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Add Lecture to <?php echo htmlspecialchars($course['title']); ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST" action="add_lecture.php" enctype="multipart/form-data">
                                        <div class="modal-body">
                                            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Lecture Title</label>
                                                <input type="text" class="form-control" name="title" required>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Description</label>
                                                <textarea class="form-control" name="description" rows="3"></textarea>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Video Type</label>
                                                <select class="form-select" name="video_type" id="videoType<?php echo $course['id']; ?>" required>
                                                    <option value="uploaded">Upload Video</option>
                                                    <option value="youtube">YouTube URL</option>
                                                </select>
                                            </div>
                                            
                                            <div class="mb-3" id="videoUpload<?php echo $course['id']; ?>">
                                                <label class="form-label">Upload Video</label>
                                                <input type="file" class="form-control" name="video_file" accept="video/*">
                                                <small class="text-secondary">MP4, AVI, MOV, WMV, FLV, WebM (Max: 500MB)</small>
                                            </div>
                                            
                                            <div class="mb-3" id="youtubeUrl<?php echo $course['id']; ?>" style="display: none;">
                                                <label class="form-label">YouTube Video URL</label>
                                                <input type="url" class="form-control" name="youtube_url" placeholder="https://www.youtube.com/watch?v=...">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn-outline-theme" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn-theme">Add Lecture</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <script>
                        document.getElementById('videoType<?php echo $course['id']; ?>').addEventListener('change', function() {
                            const videoType = this.value;
                            document.getElementById('videoUpload<?php echo $course['id']; ?>').style.display = videoType === 'youtube' ? 'none' : 'block';
                            document.getElementById('youtubeUrl<?php echo $course['id']; ?>').style.display = videoType === 'youtube' ? 'block' : 'none';
                        });
                        </script>
                        <?php endwhile; ?>
                    </div>
                </div>
                
                <div class="col-lg-4" data-aos="fade-left">
                  
                    
                    <?php
                    $totalStudentsStmt = $pdo->prepare("
                        SELECT COUNT(DISTINCT e.student_id) as total 
                        FROM enrollments e 
                        JOIN courses c ON e.course_id = c.id 
                        WHERE c.teacher_id = ?
                    ");
                    $totalStudentsStmt->execute([$_SESSION['user_id']]);
                    $totalStudents = $totalStudentsStmt->fetch()['total'];
                    ?>
                    
                    

                    <h3 class="section-header mt-4">
                        <i class="fas fa-history"></i>Recent Enrollments
                    </h3>
                    
                    <div class="activity-list">
                        <?php
                        $recentStmt = $pdo->prepare("
                            SELECT u.username, c.title, e.enrolled_at 
                            FROM enrollments e 
                            JOIN users u ON e.student_id = u.id 
                            JOIN courses c ON e.course_id = c.id 
                            WHERE c.teacher_id = ? 
                            ORDER BY e.enrolled_at DESC 
                            LIMIT 5
                        ");
                        $recentStmt->execute([$_SESSION['user_id']]);
                        if($recentStmt->rowCount() > 0):
                            while($enrollment = $recentStmt->fetch(PDO::FETCH_ASSOC)):
                        ?>
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <div class="activity-content">
                                <p class="mb-0 text-white"><strong><?php echo htmlspecialchars($enrollment['username']); ?></strong></p>
                                <small class="text-secondary"><?php echo htmlspecialchars($enrollment['title']); ?></small>
                                <br>
                                <small class="text-secondary"><?php echo date('M j, Y', strtotime($enrollment['enrolled_at'])); ?></small>
                            </div>
                        </div>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <div class="text-center py-4 text-secondary">
                            <i class="fas fa-users fa-2x mb-2"></i>
                            <p>No enrollments yet</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Add Course Modal -->
            <div class="modal fade" id="addCourseModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Create New Course</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST" action="add_course.php">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Course Title</label>
                                    <input type="text" class="form-control" name="title" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="description" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Category</label>
                                    <input type="text" class="form-control" name="category" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn-outline-theme" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn-theme">Create Course</button>
                            </div>
                        </form>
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
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(10, 15, 30, 0.95) !important';
            } else {
                navbar.style.background = 'rgba(10, 15, 30, 0.8) !important';
            }
        });
    </script>
</body>
</html>