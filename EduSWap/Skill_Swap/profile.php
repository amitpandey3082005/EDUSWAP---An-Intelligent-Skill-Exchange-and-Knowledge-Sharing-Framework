<?php 
include 'config.php';
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Handle follow/unfollow actions
if(isset($_POST['action']) && $_POST['action'] == 'follow' && isset($_POST['teacher_id'])) {
    $teacher_id = $_POST['teacher_id'];
    
    // Check if already following
    $checkStmt = $pdo->prepare("SELECT * FROM followers WHERE teacher_id = ? AND student_id = ?");
    $checkStmt->execute([$teacher_id, $_SESSION['user_id']]);
    
    if($checkStmt->rowCount() == 0) {
        $followStmt = $pdo->prepare("INSERT INTO followers (teacher_id, student_id) VALUES (?, ?)");
        $followStmt->execute([$teacher_id, $_SESSION['user_id']]);
        $_SESSION['success'] = "You are now following this teacher!";
    }
    header("Location: profile.php?user_id=" . $teacher_id);
    exit();
}

if(isset($_POST['action']) && $_POST['action'] == 'unfollow' && isset($_POST['teacher_id'])) {
    $teacher_id = $_POST['teacher_id'];
    
    $unfollowStmt = $pdo->prepare("DELETE FROM followers WHERE teacher_id = ? AND student_id = ?");
    $unfollowStmt->execute([$teacher_id, $_SESSION['user_id']]);
    $_SESSION['success'] = "You have unfollowed this teacher.";
    header("Location: profile.php?user_id=" . $teacher_id);
    exit();
}

// Check if viewing another user's profile
$viewing_user = $user;
if(isset($_GET['user_id']) && $_GET['user_id'] != $_SESSION['user_id']) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_GET['user_id']]);
    $viewing_user = $stmt->fetch();
    
    if(!$viewing_user) {
        header("Location: profile.php");
        exit();
    }
}

// Check if current user is following the viewed teacher
$is_following = false;
if($viewing_user['role'] == 'teacher' && $user['role'] == 'student' && $viewing_user['id'] != $user['id']) {
    $checkFollowStmt = $pdo->prepare("SELECT * FROM followers WHERE teacher_id = ? AND student_id = ?");
    $checkFollowStmt->execute([$viewing_user['id'], $user['id']]);
    $is_following = $checkFollowStmt->rowCount() > 0;
}

// Get follower count for teachers
$follower_count = 0;
if($viewing_user['role'] == 'teacher') {
    $countStmt = $pdo->prepare("SELECT COUNT(*) as count FROM followers WHERE teacher_id = ?");
    $countStmt->execute([$viewing_user['id']]);
    $follower_count = $countStmt->fetch()['count'];
}

// Handle profile update (only for own profile)
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username']) && $viewing_user['id'] == $user['id']) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $bio = $_POST['bio'];
    
    // Handle profile picture upload
    $profile_pic = $user['profile_pic'];
    if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $file_extension = pathinfo($_FILES["profile_pic"]["name"], PATHINFO_EXTENSION);
        $new_filename = uniqid() . '.' . $file_extension;
        $target_file = $upload_dir . $new_filename;
        
        if(move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
            $profile_pic = $new_filename;
        }
    }
    
    $skills = $_POST['skills'];     // New field
    $interests = $_POST['interests']; // New field
    $updateStmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, bio = ?, skills = ?, interests = ?, profile_pic = ? WHERE id = ?");
    $updateStmt->execute([$username, $email, $bio, $skills, $interests, $profile_pic, $_SESSION['user_id']]);
    
    $_SESSION['success'] = "Profile updated successfully!";
    header("Location: profile.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $viewing_user['id'] == $user['id'] ? 'My' : htmlspecialchars($viewing_user['username']) . "'s"; ?> Profile - EduSwap</title>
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

        /* Profile Header */
        .profile-header {
            background: linear-gradient(135deg, #0a0f1e 0%, #1a1f35 100%);
            color: white;
            padding: 100px 0 60px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .profile-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 50%, rgba(102, 126, 234, 0.15) 0%, transparent 50%);
        }

        .profile-header::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 80%;
            height: 200%;
            background: radial-gradient(circle, rgba(240, 147, 251, 0.1) 0%, transparent 60%);
            border-radius: 50%;
        }

        .profile-header-content {
            position: relative;
            z-index: 2;
        }

        .profile-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, var(--accent), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }

        /* Profile Card */
        .profile-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.3s ease;
            /* height: 100%; */
        }

        .profile-card:hover {
            border-color: rgba(102, 126, 234, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 4px solid var(--primary);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            object-fit: cover;
        }

        .profile-avatar:hover {
            border-color: var(--accent);
        }

        /* Stats Cards */
        .stats-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            /* height: 100%; */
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

        /* Form Elements */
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
            padding: 12px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(0, 0, 0, 0.4);
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
            color: var(--text-primary);
        }

        .form-control:disabled, .form-select:disabled {
            background: rgba(0, 0, 0, 0.2);
            color: var(--text-secondary);
            border-color: var(--glass-border);
        }

        .form-control::placeholder {
            color: var(--text-secondary);
            opacity: 0.5;
        }

        /* Buttons */
        .btn-theme {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            color: white;
            font-weight: 600;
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
            padding: 8px 20px;
            border-radius: 30px;
            color: var(--primary);
            font-weight: 500;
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
            padding: 8px 20px;
            border-radius: 30px;
            color: #dc3545;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-danger-outline:hover {
            background: #dc3545;
            color: white;
        }

        /* Course Items */
        .course-item {
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 10px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .course-item:hover {
            background: rgba(0, 0, 0, 0.3);
            border-color: rgba(102, 126, 234, 0.3);
        }

        .course-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.2), rgba(118, 75, 162, 0.2));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .course-info {
            flex: 1;
            min-width: 0;
        }

        .course-info h6 {
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 2px;
            font-size: 0.95rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .course-info small {
            color: var(--text-secondary);
            font-size: 0.75rem;
        }

        .teacher-profile-link {
            color: var(--primary);
            text-decoration: none;
        }

        .teacher-profile-link:hover {
            color: var(--accent);
            text-decoration: underline;
        }

        /* Followers List */
        .followers-list {
            max-height: 300px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .follower-item {
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 10px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .follower-item:hover {
            background: rgba(0, 0, 0, 0.3);
            border-color: rgba(102, 126, 234, 0.3);
        }

        .follower-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary);
            flex-shrink: 0;
        }

        .follower-info {
            flex: 1;
            min-width: 0;
        }

        .follower-info h6 {
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 2px;
            font-size: 0.9rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .follower-info small {
            color: var(--text-secondary);
            font-size: 0.7rem;
        }

        .follower-date {
            color: var(--text-secondary);
            font-size: 0.7rem;
            white-space: nowrap;
        }

        /* File Input */
        .file-input-wrapper {
            background: rgba(0, 0, 0, 0.2);
            border: 1px dashed var(--glass-border);
            border-radius: 12px;
            padding: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-input-wrapper:hover {
            border-color: var(--primary);
            background: rgba(102, 126, 234, 0.1);
        }

        .file-input-wrapper input {
            display: none;
        }

        .file-input-label {
            color: var(--text-secondary);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .file-input-label i {
            color: var(--primary);
        }

        /* Alerts */
        .alert-success {
            background: rgba(40, 167, 69, 0.15);
            border: 1px solid rgba(40, 167, 69, 0.3);
            color: #8bc34a;
            border-radius: 12px;
            backdrop-filter: blur(5px);
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.15);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #ff8a8a;
            border-radius: 12px;
            backdrop-filter: blur(5px);
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(102, 126, 234, 0.3);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(102, 126, 234, 0.5);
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
            .profile-header h1 {
                font-size: 2rem;
            }
            
            .profile-header {
                padding: 80px 0 40px;
            }
        }
    </style>
    <link rel="shortcut icon" href="./88bc6e9b5_logo.png" type="image/x-icon">
</head>
<body>
    <!-- Navigation -->
 <?php
  include 'navigation.php';
 ?>

    <!-- Profile Header -->
    <div class="profile-header">
        <div class="container">
            <div class="profile-header-content">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1><?php echo $viewing_user['id'] == $user['id'] ? 'My Profile' : htmlspecialchars($viewing_user['username']) . "'s Profile"; ?></h1>
                        <p class="text-secondary mb-0">
                            <?php if($viewing_user['id'] == $user['id']): ?>
                                Manage your account information and track your progress
                            <?php else: ?>
                                <?php echo ucfirst($viewing_user['role']); ?> Profile
                            <?php endif; ?>
                        </p>
                    </div>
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

        <div class="row">
            <!-- Profile Information -->
            <div class="col-lg-8 mb-4">
                <div class="profile-card p-4" data-aos="fade-right">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="theme-text-gradient mb-0">
                            <i class="fas fa-user-circle me-2"></i>Profile Information
                        </h4>
                        <?php if($viewing_user['id'] != $user['id']): ?>
                            <a href="user_chat_interface.php?user_id=<?php echo $viewing_user['id']; ?>" class="btn btn-sm btn-info rounded-pill ms-2">
                                <i class="fas fa-envelope me-2"></i>Send Message
                            </a>
                        <?php endif; ?>
                        <?php if($viewing_user['role'] == 'teacher' && $user['role'] == 'student' && $viewing_user['id'] != $user['id']): ?>
                            <form method="POST" class="mb-0">
                                <input type="hidden" name="teacher_id" value="<?php echo $viewing_user['id']; ?>">
                                <?php if($is_following): ?>
                                    <button type="submit" name="action" value="unfollow" class="btn-danger-outline">
                                        <i class="fas fa-user-minus me-2"></i>Unfollow
                                    </button>
                                <?php else: ?>
                                    <button type="submit" name="action" value="follow" class="btn-theme">
                                        <i class="fas fa-user-plus me-2"></i>Follow Teacher
                                    </button>
                                <?php endif; ?>
                            </form>
                        <?php endif; ?>
                    </div>
                    
                    <?php if($viewing_user['id'] == $user['id']): ?>
                    <!-- Edit Form for Own Profile -->
                    <form method="POST" enctype="multipart/form-data">
                        <div class="text-center mb-4">
                            <img src="uploads/<?php echo $user['profile_pic']; ?>" 
                                 class="profile-avatar mb-3" 
                                 alt="Profile Picture"
                                 onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($user['username']); ?>&background=667eea&color=fff&size=150'">
                            
                            <div class="file-input-wrapper">
                                <label for="profile_pic_input" class="file-input-label">
                                    <i class="fas fa-camera"></i>
                                    <span>Change Profile Picture</span>
                                </label>
                                <input type="file" id="profile_pic_input" name="profile_pic" accept="image/*">
                            </div>
                            <small class="text-secondary d-block mt-2">Max 2MB</small>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <label class="form-label">Bio</label>
                            <textarea class="form-control" name="bio" rows="3" placeholder="Tell us about yourself..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                        </div>

                        <div class="mt-3">
                            <label class="form-label">Skills (comma-separated)</label>
                            <textarea class="form-control" name="skills" rows="2" placeholder="e.g., PHP, JavaScript, Python, UI/UX Design"><?php echo htmlspecialchars($user['skills'] ?? ''); ?></textarea>
                        </div>

                        <div class="mt-3">
                            <label class="form-label">Interests (comma-separated)</label>
                            <textarea class="form-control" name="interests" rows="2" placeholder="e.g., Web Development, Machine Learning, Graphic Design, Photography"><?php echo htmlspecialchars($user['interests'] ?? ''); ?></textarea>
                        </div>                        
                        <div class="row g-3 mt-3">
                            <div class="col-md-6">
                                <label class="form-label">Role</label>
                                <input type="text" class="form-control" value="<?php echo ucfirst($user['role']); ?>" disabled>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Member Since</label>
                                <input type="text" class="form-control" value="<?php echo date('F j, Y', strtotime($user['created_at'])); ?>" disabled>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-theme w-100 mt-4 py-3">
                            <i class="fas fa-save me-2"></i>Update Profile
                        </button>
                    </form>
                    <?php else: ?>
                    <!-- View Only for Other Users -->
                    <div class="text-center mb-4">
                        <img src="uploads/<?php echo $viewing_user['profile_pic']; ?>" 
                             class="profile-avatar mb-3" 
                             alt="Profile Picture"
                             onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($viewing_user['username']); ?>&background=667eea&color=fff&size=150'">
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($viewing_user['username']); ?>" disabled>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" value="<?php echo htmlspecialchars($viewing_user['email']); ?>" disabled>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <label class="form-label">Bio</label>
                        <textarea class="form-control" rows="3" disabled><?php echo htmlspecialchars($viewing_user['bio'] ?? 'No bio available.'); ?></textarea>
                    </div>
                    
                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <label class="form-label">Role</label>
                            <input type="text" class="form-control" value="<?php echo ucfirst($viewing_user['role']); ?>" disabled>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Member Since</label>
                            <input type="text" class="form-control" value="<?php echo date('F j, Y', strtotime($viewing_user['created_at'])); ?>" disabled>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar Stats -->
            <div class="col-lg-4">
                <!-- Quick Stats -->
                <div class="stats-card mb-4" data-aos="fade-left">
                    <h5 class="theme-text-gradient mb-4">Quick Stats</h5>
                    <?php if($viewing_user['role'] == 'student'): ?>
                        <?php
                        $enrolled_courses = $pdo->prepare("SELECT COUNT(*) as count FROM enrollments WHERE student_id = ?");
                        $enrolled_courses->execute([$viewing_user['id']]);
                        $enrolled_count = $enrolled_courses->fetch()['count'];

                        $completed_courses = $pdo->prepare("SELECT COUNT(DISTINCT course_id) as count FROM enrollments WHERE student_id = ?");
                        $completed_courses->execute([$viewing_user['id']]);
                        $completed_count = $completed_courses->fetch()['count'];
                        ?>
                        <div class="row text-center">
                            <div class="col-6 mb-3">
                                <div class="stats-number"><?php echo $enrolled_count; ?></div>
                                <small class="text-secondary">Enrolled Courses</small>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="stats-number"><?php echo $completed_count; ?></div>
                                <small class="text-secondary">Completed</small>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php
                        $total_courses = $pdo->prepare("SELECT COUNT(*) as count FROM courses WHERE teacher_id = ?");
                        $total_courses->execute([$viewing_user['id']]);
                        $courses_count = $total_courses->fetch()['count'];

                        $total_students = $pdo->prepare("
                            SELECT COUNT(DISTINCT e.student_id) as count 
                            FROM enrollments e 
                            JOIN courses c ON e.course_id = c.id 
                            WHERE c.teacher_id = ?
                        ");
                        $total_students->execute([$viewing_user['id']]);
                        $students_count = $total_students->fetch()['count'];
                        ?>
                        <div class="row text-center">
                            <div class="col-6 mb-3">
                                <div class="stats-number"><?php echo $courses_count; ?></div>
                                <small class="text-secondary">My Courses</small>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="stats-number"><?php echo $students_count; ?></div>
                                <small class="text-secondary">Students</small>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="stats-number"><?php echo $follower_count; ?></div>
                                <small class="text-secondary">Followers</small>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Followers Section for Teachers -->
                <?php if($viewing_user['role'] == 'teacher' && ($viewing_user['id'] == $user['id'] || $user['role'] == 'admin')): ?>
                <div class="profile-card p-4 mb-4" data-aos="fade-left" data-aos-delay="100">
                    <h5 class="theme-text-gradient mb-4">
                        <i class="fas fa-users me-2"></i>My Followers (<?php echo $follower_count; ?>)
                    </h5>
                    <div class="followers-list">
                        <?php
                        $followersStmt = $pdo->prepare("
                            SELECT u.id, u.username, u.email, u.profile_pic, f.created_at 
                            FROM followers f 
                            JOIN users u ON f.student_id = u.id 
                            WHERE f.teacher_id = ? 
                            ORDER BY f.created_at DESC
                        ");
                        $followersStmt->execute([$viewing_user['id']]);
                        
                        if($followersStmt->rowCount() > 0):
                            while($follower = $followersStmt->fetch(PDO::FETCH_ASSOC)):
                        ?>
                        <div class="follower-item">
                            <img src="uploads/<?php echo $follower['profile_pic']; ?>" 
                                 class="follower-avatar" 
                                 alt="<?php echo htmlspecialchars($follower['username']); ?>"
                                 onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($follower['username']); ?>&background=667eea&color=fff&size=40'">
                            <div class="follower-info">
                                <h6><?php echo htmlspecialchars($follower['username']); ?></h6>
                                <small><?php echo htmlspecialchars($follower['email']); ?></small>
                            </div>
                            <div class="follower-date">
                                <?php echo date('M j', strtotime($follower['created_at'])); ?>
                            </div>
                        </div>
                        <?php
                            endwhile;
                        else:
                        ?>
                        <div class="text-center py-4">
                            <i class="fas fa-users fa-2x text-secondary mb-3"></i>
                            <p class="text-secondary mb-0">No followers yet.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Enrolled Courses for Students -->
                <?php if($viewing_user['role'] == 'student' && ($viewing_user['id'] == $user['id'] || $user['role'] == 'admin')): ?>
                <div class="profile-card p-4" data-aos="fade-left" data-aos-delay="100">
                    <h5 class="theme-text-gradient mb-4">
                        <i class="fas fa-book-open me-2"></i>My Courses
                    </h5>
                    <div class="enrolled-courses">
                        <?php
                        $stmt = $pdo->prepare("
                            SELECT c.*, u.username as teacher_name, u.id as teacher_id
                            FROM courses c 
                            JOIN enrollments e ON c.id = e.course_id 
                            JOIN users u ON c.teacher_id = u.id 
                            WHERE e.student_id = ?
                            LIMIT 5
                        ");
                        $stmt->execute([$viewing_user['id']]);
                        $course_count = 0;
                        while($course = $stmt->fetch(PDO::FETCH_ASSOC)):
                            $course_count++;
                        ?>
                        <div class="course-item">
                            <div class="course-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div class="course-info">
                                <h6><?php echo htmlspecialchars($course['title']); ?></h6>
                                <small>By: 
                                    <a href="profile.php?user_id=<?php echo $course['teacher_id']; ?>" class="teacher-profile-link">
                                        <?php echo htmlspecialchars($course['teacher_name']); ?>
                                    </a>
                                </small>
                            </div>
                            <a href="course.php?id=<?php echo $course['id']; ?>" class="btn-outline-theme btn-sm">View</a>
                        </div>
                        <?php endwhile; ?>
                        
                        <?php if($course_count === 0): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-book fa-2x text-secondary mb-3"></i>
                                <p class="text-secondary mb-3">No enrolled courses yet.</p>
                                <?php if($viewing_user['id'] == $user['id']): ?>
                                <a href="dashboard.php" class="btn-theme btn-sm">
                                    <i class="fas fa-search me-2"></i>Browse Courses
                                </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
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

        // Navbar background on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(10, 15, 30, 0.95) !important';
            } else {
                navbar.style.background = 'rgba(10, 15, 30, 0.8) !important';
            }
        });

        // Profile picture preview
        const profilePicInput = document.getElementById('profile_pic_input');
        if(profilePicInput) {
            profilePicInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.querySelector('.profile-avatar').src = e.target.result;
                    }
                    reader.readAsDataURL(file);
                }
            });
        }
    </script>
</body>
</html>