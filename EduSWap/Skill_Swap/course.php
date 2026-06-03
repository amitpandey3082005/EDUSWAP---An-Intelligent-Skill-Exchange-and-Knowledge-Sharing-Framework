<?php 
include 'config.php';
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$course_id = $_GET['id'] ?? 0;

// Get course details
$stmt = $pdo->prepare("
    SELECT c.*, u.username as teacher_name, u.id as teacher_id, u.profile_pic as teacher_pic, u.bio as teacher_bio
    FROM courses c 
    JOIN users u ON c.teacher_id = u.id 
    WHERE c.id = ?
");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

if(!$course) {
    die("Course not found");
}

// Get follower count for teacher
$follower_count_stmt = $pdo->prepare("SELECT COUNT(*) as count FROM followers WHERE teacher_id = ?");
$follower_count_stmt->execute([$course['teacher_id']]);
$follower_count = $follower_count_stmt->fetch()['count'];

// Check if student is following this teacher
$is_following = false;
if($_SESSION['role'] == 'student') {
    $check_follow_stmt = $pdo->prepare("SELECT * FROM followers WHERE teacher_id = ? AND student_id = ?");
    $check_follow_stmt->execute([$course['teacher_id'], $_SESSION['user_id']]);
    $is_following = $check_follow_stmt->rowCount() > 0;
}

// Check if student is enrolled
$is_enrolled = false;
if($_SESSION['role'] == 'student') {
    $enrollStmt = $pdo->prepare("SELECT * FROM enrollments WHERE student_id = ? AND course_id = ?");
    $enrollStmt->execute([$_SESSION['user_id'], $course_id]);
    $is_enrolled = $enrollStmt->fetch() != false;
}

// Handle comment submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['comment'])) {
    $comment = $_POST['comment'];
    $parent_id = $_POST['parent_id'] ?? null;
    
    if ($parent_id === '' || $parent_id === '0') {
        $parent_id = null;
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO comments (course_id, user_id, comment, parent_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$course_id, $_SESSION['user_id'], $comment, $parent_id]);
        $_SESSION['success'] = "Comment posted successfully!";
        header("Location: course.php?id=" . $course_id);
        exit();
    } catch(PDOException $e) {
        $_SESSION['error'] = "Error posting comment: " . $e->getMessage();
        header("Location: course.php?id=" . $course_id);
        exit();
    }
}

// Handle follow/unfollow action
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['follow_action'])) {
    if($_SESSION['role'] == 'student') {
        $teacher_id = $course['teacher_id'];
        $action = $_POST['follow_action'];
        
        if($action == 'follow') {
            $check_stmt = $pdo->prepare("SELECT * FROM followers WHERE teacher_id = ? AND student_id = ?");
            $check_stmt->execute([$teacher_id, $_SESSION['user_id']]);
            
            if($check_stmt->rowCount() == 0) {
                $follow_stmt = $pdo->prepare("INSERT INTO followers (teacher_id, student_id) VALUES (?, ?)");
                $follow_stmt->execute([$teacher_id, $_SESSION['user_id']]);
                $_SESSION['success'] = "You are now following " . $course['teacher_name'] . "!";
                $is_following = true;
                $follower_count++;
            }
        } elseif($action == 'unfollow') {
            $unfollow_stmt = $pdo->prepare("DELETE FROM followers WHERE teacher_id = ? AND student_id = ?");
            $unfollow_stmt->execute([$teacher_id, $_SESSION['user_id']]);
            $_SESSION['success'] = "You have unfollowed " . $course['teacher_name'] . ".";
            $is_following = false;
            $follower_count--;
        }
        
        header("Location: course.php?id=" . $course_id);
        exit();
    }
}

// Get comments (parent comments only)
$commentsStmt = $pdo->prepare("
    SELECT c.*, u.username, u.profile_pic 
    FROM comments c 
    JOIN users u ON c.user_id = u.id 
    WHERE c.course_id = ? AND (c.parent_id IS NULL OR c.parent_id = 0)
    ORDER BY c.created_at DESC
");
$commentsStmt->execute([$course_id]);
$comments = $commentsStmt->fetchAll();

// Get replies for each comment
function getCommentReplies($pdo, $comment_id) {
    $stmt = $pdo->prepare("
        SELECT c.*, u.username, u.profile_pic 
        FROM comments c 
        JOIN users u ON c.user_id = u.id 
        WHERE c.parent_id = ?
        ORDER BY c.created_at ASC
    ");
    $stmt->execute([$comment_id]);
    return $stmt->fetchAll();
}

// Get lectures
$lecturesStmt = $pdo->prepare("SELECT * FROM lectures WHERE course_id = ? ORDER BY created_at");
$lecturesStmt->execute([$course_id]);
$lectures = $lecturesStmt->fetchAll();

// Get notes for each lecture
function getLectureNotes($pdo, $lecture_id) {
    $stmt = $pdo->prepare("SELECT * FROM teacher_notes WHERE lecture_id = ? ORDER BY created_at");
    $stmt->execute([$lecture_id]);
    return $stmt->fetchAll();
}

// Get questions for each lecture
function getLectureQuestions($pdo, $lecture_id) {
    $stmt = $pdo->prepare("
        SELECT q.*, u.username, u.profile_pic 
        FROM questions q 
        JOIN users u ON q.user_id = u.id 
        WHERE q.lecture_id = ? 
        ORDER BY q.created_at DESC
    ");
    $stmt->execute([$lecture_id]);
    return $stmt->fetchAll();
}

// Get answers for each question
function getQuestionAnswers($pdo, $question_id) {
    $stmt = $pdo->prepare("
        SELECT a.*, u.username, u.profile_pic 
        FROM question_answers a 
        JOIN users u ON a.user_id = u.id 
        WHERE a.question_id = ? 
        ORDER BY a.created_at ASC
    ");
    $stmt->execute([$question_id]);
    return $stmt->fetchAll();
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="./88bc6e9b5_logo.png" type="image/x-icon">
    <title><?php echo htmlspecialchars($course['title']); ?> - EduSwap</title>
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

        /* Navigation - matching dashboard */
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

        /* Course Header */
        .course-header {
            background: linear-gradient(135deg, #0a0f1e 0%, #1a1f35 100%);
            color: white;
            padding: 100px 0 60px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .course-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 50%, rgba(102, 126, 234, 0.15) 0%, transparent 50%);
        }

        .course-header::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 80%;
            height: 200%;
            background: radial-gradient(circle, rgba(240, 147, 251, 0.1) 0%, transparent 60%);
            border-radius: 50%;
        }

        .course-header-content {
            position: relative;
            z-index: 2;
        }

        .course-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, var(--accent), var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }

        /* Main layout - YouTube style */
        .course-layout {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 25px;
            margin-top: 20px;
        }

        /* Video Player Section */
        .video-section {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .video-container {
            background: #000;
            aspect-ratio: 16/9;
            width: 100%;
        }

        .video-info {
            padding: 20px;
            border-bottom: 1px solid var(--glass-border);
        }

        .video-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 10px;
        }

        .video-meta {
            display: flex;
            gap: 20px;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .video-actions {
            display: flex;
            gap: 15px;
            padding: 15px 20px;
            border-bottom: 1px solid var(--glass-border);
        }

        .action-btn {
            background: transparent;
            border: 1px solid var(--glass-border);
            border-radius: 30px;
            padding: 8px 20px;
            color: var(--text-primary);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .action-btn:hover {
            background: rgba(102, 126, 234, 0.1);
            border-color: var(--primary);
            color: var(--primary);
        }

        .action-btn.liked {
            background: rgba(220, 53, 69, 0.1);
            border-color: #dc3545;
            color: #dc3545;
        }

        /* Playlist Sidebar */
        .playlist-section {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            overflow: hidden;
            height: fit-content;
            max-height: calc(100vh - 200px);
            position: sticky;
            top: 90px;
        }

        .playlist-header {
            padding: 20px;
            border-bottom: 1px solid var(--glass-border);
        }

        .playlist-header h3 {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
        }

        .playlist-header small {
            color: var(--text-secondary);
        }

        .playlist-items {
            overflow-y: auto;
            max-height: calc(100vh - 300px);
            padding: 10px;
        }

        .playlist-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 5px;
        }

        .playlist-item:hover {
            background: rgba(102, 126, 234, 0.1);
        }

        .playlist-item.active {
            background: rgba(102, 126, 234, 0.2);
            border-left: 3px solid var(--primary);
        }

        .playlist-thumb {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
        }

        .playlist-info {
            flex: 1;
        }

        .playlist-info h4 {
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 3px;
        }

        .playlist-info p {
            font-size: 0.8rem;
            color: var(--text-secondary);
            margin: 0;
        }

        /* Tabs Section */
        .tabs-section {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            overflow: hidden;
            margin-top: 20px;
        }

        .tabs-header {
            display: flex;
            border-bottom: 1px solid var(--glass-border);
            padding: 0 20px;
        }

        .tab-btn {
            background: transparent;
            border: none;
            padding: 15px 20px;
            color: var(--text-secondary);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .tab-btn:hover {
            color: var(--primary);
        }

        .tab-btn.active {
            color: var(--primary);
        }

        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
        }

        .tab-content {
            padding: 25px;
        }

        .tab-pane {
            display: none;
        }

        .tab-pane.active {
            display: block;
        }

        /* Comments Section */
        .comment-item {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 15px;
        }

        .comment-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary);
        }

        .comment-content {
            flex: 1;
        }

        .comment-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .comment-author {
            font-weight: 600;
            color: var(--text-primary);
        }

        .comment-time {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .comment-text {
            color: var(--text-primary);
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .comment-actions {
            display: flex;
            gap: 15px;
        }

        .comment-action {
            background: transparent;
            border: none;
            color: var(--text-secondary);
            font-size: 0.85rem;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .comment-action:hover {
            color: var(--primary);
        }

        .reply-item {
            margin-left: 60px;
            margin-top: 15px;
            padding: 15px;
            background: rgba(0, 0, 0, 0.15);
            border-radius: 12px;
            border-left: 3px solid var(--primary);
        }

        /* Notes Section */
        .note-item {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .note-title {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .note-description {
            color: var(--text-secondary);
            font-size: 0.95rem;
            margin-bottom: 10px;
        }

        /* Questions Section */
        .question-item {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .answer-item {
            margin-left: 50px;
            margin-top: 15px;
            padding: 15px;
            background: rgba(0, 0, 0, 0.15);
            border-radius: 12px;
            border-left: 3px solid var(--primary);
        }

        /* Forms */
        .form-control {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            color: var(--text-primary);
            padding: 12px 15px;
        }

        .form-control:focus {
            background: rgba(0, 0, 0, 0.4);
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
            color: var(--text-primary);
        }

        .btn-theme {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            padding: 10px 25px;
            border-radius: 30px;
            color: white;
            font-weight: 500;
            transition: all 0.3s ease;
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
        }

        .btn-outline-theme:hover {
            background: var(--primary);
            color: white;
        }

        /* Teacher Info Card */
        .teacher-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .teacher-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary);
            margin-bottom: 15px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .course-layout {
                grid-template-columns: 1fr;
            }
            
            .playlist-section {
                position: static;
                max-height: none;
            }
            
            .course-header h1 {
                font-size: 2rem;
            }
        }

        @media (max-width: 768px) {
            .course-header {
                padding: 80px 0 40px;
            }
            
            .video-actions {
                flex-wrap: wrap;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(102, 126, 234, 0.3);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(102, 126, 234, 0.5);
        }

        /* Stats */
        .stats-number {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php
       include 'navigation.php';
    ?>

    <!-- Course Header -->
    <div class="course-header">
        <div class="container">
            <div class="course-header-content">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h1><?php echo htmlspecialchars($course['title']); ?></h1>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <a href="profile.php?user_id=<?php echo $course['teacher_id']; ?>" class="text-white text-decoration-none">
                                <img src="uploads/<?php echo $course['teacher_pic']; ?>" 
                                     class="rounded-circle me-2" width="40" height="40" 
                                     alt="<?php echo $course['teacher_name']; ?>"
                                     onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($course['teacher_name']); ?>&background=667eea&color=fff&size=40'">
                                <?php echo $course['teacher_name']; ?>
                            </a>
                            <span class="text-secondary"><i class="fas fa-users me-1"></i><?php echo $follower_count; ?> followers</span>
                            <span class="text-secondary"><i class="fas fa-tag me-1"></i><?php echo $course['category']; ?></span>
                        </div>
                        <?php if($_SESSION['role'] == 'student'): ?>
                            <?php if($is_following): ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="follow_action" value="unfollow">
                                    <button type="submit" class="btn btn-outline-theme btn-sm">
                                        <i class="fas fa-user-minus me-2"></i>Unfollow
                                    </button>
                                </form>
                            <?php else: ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="follow_action" value="follow">
                                    <button type="submit" class="btn-theme btn-sm">
                                        <i class="fas fa-user-plus me-2"></i>Follow
                                    </button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <!-- Messages -->
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if($is_enrolled || $_SESSION['role'] == 'teacher'): ?>
            <?php if(count($lectures) > 0): ?>
                <?php 
                // Set first lecture as active
                $active_lecture = $lectures[0];
                $active_lecture_id = $_GET['lecture'] ?? $active_lecture['id'];
                
                // Find active lecture
                foreach($lectures as $lecture) {
                    if($lecture['id'] == $active_lecture_id) {
                        $active_lecture = $lecture;
                        break;
                    }
                }
                
                $like_count = getLectureLikeCount($pdo, $active_lecture['id']);
                $user_liked = hasUserLikedLecture($pdo, $active_lecture['id'], $_SESSION['user_id']);
                $notes = getLectureNotes($pdo, $active_lecture['id']);
                $questions = getLectureQuestions($pdo, $active_lecture['id']);
                ?>
                
                <!-- YouTube Style Layout -->
                <div class="course-layout">
                    <!-- Main Video Column -->
                    <div class="main-column">
                        <!-- Video Player -->
                        <div class="video-section">
                            <div class="video-container">
                                <?php if($active_lecture['video_type'] == 'youtube'): ?>
                                    <iframe width="100%" height="100%" 
                                            src="https://www.youtube.com/embed/<?php echo getYouTubeId($active_lecture['video_url']); ?>" 
                                            frameborder="0" 
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                            allowfullscreen></iframe>
                                <?php else: ?>
                                    <video controls class="w-100 h-100">
                                        <source src="uploads/videos/<?php echo $active_lecture['video_url']; ?>" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                <?php endif; ?>
                            </div>
                            
                            <div class="video-info">
                                <h2 class="video-title"><?php echo htmlspecialchars($active_lecture['title']); ?></h2>
                                <div class="video-meta">
                                    <span><i class="fas fa-eye me-1"></i>1.2k views</span>
                                    <span><i class="fas fa-calendar me-1"></i><?php echo date('M j, Y', strtotime($active_lecture['created_at'])); ?></span>
                                </div>
                            </div>
                            
                            <?php if(!empty($active_lecture['description'])): ?>
                                <div class="p-4 border-top border-bottom border-secondary">
                                    <p class="text-secondary mb-0"><?php echo nl2br(htmlspecialchars($active_lecture['description'])); ?></p>
                                </div>
                            <?php endif; ?>
                            
                            <div class="video-actions">
                                <button class="action-btn <?php echo $user_liked ? 'liked' : ''; ?>" 
                                        onclick="toggleLike(<?php echo $active_lecture['id']; ?>)">
                                    <i class="fas fa-heart"></i>
                                    <span id="like-count-<?php echo $active_lecture['id']; ?>"><?php echo $like_count; ?></span>
                                </button>
                                <button class="action-btn">
                                    <i class="fas fa-share"></i> Share
                                </button>
                                <button class="action-btn">
                                    <i class="fas fa-download"></i> Save
                                </button>
                            </div>
                        </div>

                        <!-- Tabs Section -->
                        <div class="tabs-section">
                            <div class="tabs-header">
                                <button class="tab-btn active" onclick="showTab('notes')">
                                    <i class="fas fa-notes-medical me-2"></i>Notes
                                </button>
                                <button class="tab-btn" onclick="showTab('questions')">
                                    <i class="fas fa-question-circle me-2"></i>Q&A
                                </button>
                                <button class="tab-btn" onclick="showTab('comments')">
                                    <i class="fas fa-comments me-2"></i>Comments
                                </button>
                            </div>
                            
                            <div class="tab-content">
                                <!-- Notes Tab -->
                                <div class="tab-pane active" id="notes-tab">
                                    <?php if(count($notes) > 0): ?>
                                        <?php foreach($notes as $note): ?>
                                        <div class="note-item">
                                            <h5 class="note-title"><?php echo htmlspecialchars($note['title']); ?></h5>
                                            <?php if(!empty($note['description'])): ?>
                                                <p class="note-description"><?php echo nl2br(htmlspecialchars($note['description'])); ?></p>
                                            <?php endif; ?>
                                            <?php if(!empty($note['file_url'])): ?>
                                                <a href="uploads/notes/<?php echo $note['file_url']; ?>" class="btn-theme btn-sm" download>
                                                    <i class="fas fa-download me-2"></i>Download Notes
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="text-secondary text-center py-4">No notes available for this lecture.</p>
                                    <?php endif; ?>
                                    
                                    <?php if($_SESSION['role'] == 'teacher' && $course['teacher_id'] == $_SESSION['user_id']): ?>
                                        <button class="btn-theme mt-3" data-bs-toggle="modal" data-bs-target="#addNoteModal<?php echo $active_lecture['id']; ?>">
                                            <i class="fas fa-plus me-2"></i>Add Notes
                                        </button>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Questions Tab -->
                                <div class="tab-pane" id="questions-tab">
                                    <!-- Question Form -->
                                    <form method="POST" action="add_question.php" class="mb-4">
                                        <input type="hidden" name="lecture_id" value="<?php echo $active_lecture['id']; ?>">
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="question" placeholder="Ask a question..." required>
                                            <button type="submit" class="btn-theme">Ask</button>
                                        </div>
                                    </form>

                                    <?php if(count($questions) > 0): ?>
                                        <?php foreach($questions as $question): 
                                            $answers = getQuestionAnswers($pdo, $question['id']);
                                        ?>
                                        <div class="question-item">
                                            <div class="d-flex align-items-start gap-3 mb-3">
                                                <img src="uploads/<?php echo $question['profile_pic']; ?>" 
                                                     class="rounded-circle" width="40" height="40" 
                                                     alt="<?php echo $question['username']; ?>"
                                                     onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($question['username']); ?>&background=667eea&color=fff&size=40'">
                                                <div class="flex-grow-1">
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <h6 class="fw-bold mb-0 text-white"><?php echo $question['username']; ?></h6>
                                                        <small class="text-secondary"><?php echo date('M j, Y', strtotime($question['created_at'])); ?></small>
                                                    </div>
                                                    <p class="text-secondary mb-3"><?php echo nl2br(htmlspecialchars($question['question'])); ?></p>
                                                    
                                                    <!-- Answers -->
                                                    <?php foreach($answers as $answer): ?>
                                                    <div class="answer-item">
                                                        <div class="d-flex align-items-start gap-3">
                                                            <img src="uploads/<?php echo $answer['profile_pic']; ?>" 
                                                                 class="rounded-circle" width="35" height="35" 
                                                                 alt="<?php echo $answer['username']; ?>"
                                                                 onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($answer['username']); ?>&background=667eea&color=fff&size=35'">
                                                            <div>
                                                                <div class="d-flex justify-content-between mb-1">
                                                                    <h6 class="fw-bold mb-0 text-white"><?php echo $answer['username']; ?></h6>
                                                                    <small class="text-secondary"><?php echo date('M j, Y', strtotime($answer['created_at'])); ?></small>
                                                                </div>
                                                                <p class="text-secondary mb-0"><?php echo nl2br(htmlspecialchars($answer['answer'])); ?></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php endforeach; ?>
                                                    
                                                    <!-- Answer Form -->
                                                    <form method="POST" action="add_answer.php" class="mt-3">
                                                        <input type="hidden" name="question_id" value="<?php echo $question['id']; ?>">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="answer" placeholder="Write an answer..." required>
                                                            <button type="submit" class="btn-theme btn-sm">Answer</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="text-secondary text-center py-4">No questions yet. Be the first to ask!</p>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Comments Tab -->
                                <div class="tab-pane" id="comments-tab">
                                    <!-- Comment Form -->
                                    <form method="POST" class="mb-4">
                                        <input type="hidden" name="parent_id" value="">
                                        <textarea class="form-control" name="comment" rows="3" placeholder="Add a comment..." required></textarea>
                                        <button type="submit" class="btn-theme mt-3">Post Comment</button>
                                    </form>

                                    <?php if(count($comments) > 0): ?>
                                        <?php foreach($comments as $comment): 
                                            $replies = getCommentReplies($pdo, $comment['id']);
                                        ?>
                                        <div class="comment-item">
                                            <img src="uploads/<?php echo $comment['profile_pic']; ?>" 
                                                 class="comment-avatar" 
                                                 alt="<?php echo $comment['username']; ?>"
                                                 onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($comment['username']); ?>&background=667eea&color=fff&size=45'">
                                            <div class="comment-content">
                                                <div class="comment-header">
                                                    <span class="comment-author"><?php echo $comment['username']; ?></span>
                                                    <span class="comment-time"><?php echo date('M j, Y', strtotime($comment['created_at'])); ?></span>
                                                </div>
                                                <p class="comment-text"><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></p>
                                                <div class="comment-actions">
                                                    <button class="comment-action" onclick="toggleReplyForm(<?php echo $comment['id']; ?>)">
                                                        <i class="fas fa-reply me-1"></i>Reply
                                                    </button>
                                                </div>
                                                
                                                <!-- Reply Form -->
                                                <div id="reply-form-<?php echo $comment['id']; ?>" style="display: none;" class="mt-3">
                                                    <form method="POST" action="reply_comment.php">
                                                        <input type="hidden" name="comment_id" value="<?php echo $comment['id']; ?>">
                                                        <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="reply" placeholder="Write a reply..." required>
                                                            <button type="submit" class="btn-theme">Reply</button>
                                                        </div>
                                                    </form>
                                                </div>
                                                
                                                <!-- Replies -->
                                                <?php foreach($replies as $reply): ?>
                                                <div class="reply-item">
                                                    <div class="d-flex align-items-start gap-3">
                                                        <img src="uploads/<?php echo $reply['profile_pic']; ?>" 
                                                             class="rounded-circle" width="35" height="35" 
                                                             alt="<?php echo $reply['username']; ?>"
                                                             onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($reply['username']); ?>&background=667eea&color=fff&size=35'">
                                                        <div>
                                                            <div class="d-flex justify-content-between mb-1">
                                                                <span class="fw-bold text-white"><?php echo $reply['username']; ?></span>
                                                                <small class="text-secondary"><?php echo date('M j, Y', strtotime($reply['created_at'])); ?></small>
                                                            </div>
                                                            <p class="text-secondary mb-0"><?php echo nl2br(htmlspecialchars($reply['comment'])); ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="text-secondary text-center py-4">No comments yet. Be the first to comment!</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Playlist Sidebar -->
                    <div class="sidebar-column">
                        <div class="playlist-section">
                            <div class="playlist-header">
                                <h3>Course Content</h3>
                                <small class="text-secondary"><?php echo count($lectures); ?> lectures</small>
                            </div>
                            <div class="playlist-items">
                                <?php foreach($lectures as $index => $lecture): ?>
                                <a href="?id=<?php echo $course_id; ?>&lecture=<?php echo $lecture['id']; ?>" 
                                   class="playlist-item <?php echo $lecture['id'] == $active_lecture_id ? 'active' : ''; ?>">
                                    <div class="playlist-thumb">
                                        <?php echo $index + 1; ?>
                                    </div>
                                    <div class="playlist-info">
                                        <h4><?php echo htmlspecialchars($lecture['title']); ?></h4>
                                        <p><i class="fas fa-clock me-1"></i>10:30</p>
                                    </div>
                                </a>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Teacher Info Card -->
                        <div class="teacher-card mt-4">
                            <div class="text-center">
                                <img src="uploads/<?php echo $course['teacher_pic']; ?>" 
                                     class="teacher-avatar" 
                                     alt="<?php echo $course['teacher_name']; ?>"
                                     onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($course['teacher_name']); ?>&background=667eea&color=fff&size=80'">
                                <h5 class="text-white mb-1"><?php echo $course['teacher_name']; ?></h5>
                                <p class="text-secondary mb-3"><?php echo $follower_count; ?> followers</p>
                                <?php if(!empty($course['teacher_bio'])): ?>
                                    <p class="text-secondary small"><?php echo htmlspecialchars(substr($course['teacher_bio'], 0, 100)); ?>...</p>
                                <?php endif; ?>
                                <a href="profile.php?user_id=<?php echo $course['teacher_id']; ?>" class="btn-outline-theme btn-sm w-100">
                                    View Profile
                                </a>
                            </div>
                        </div>

                        <!-- Course Stats -->
                        <div class="teacher-card">
                            <h5 class="text-white mb-3">About this course</h5>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-secondary">Students</span>
                                <span class="stats-number"><?php 
                                    $enrollStmt = $pdo->prepare("SELECT COUNT(*) as count FROM enrollments WHERE course_id = ?");
                                    $enrollStmt->execute([$course_id]);
                                    echo $enrollStmt->fetch()['count'];
                                ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-secondary">Lectures</span>
                                <span class="stats-number"><?php echo count($lectures); ?></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-secondary">Category</span>
                                <span class="badge-theme"><?php echo $course['category']; ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add Note Modal for active lecture -->
                <?php if($_SESSION['role'] == 'teacher' && $course['teacher_id'] == $_SESSION['user_id']): ?>
                <div class="modal fade" id="addNoteModal<?php echo $active_lecture['id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content" style="background: var(--glass-bg); border: 1px solid var(--glass-border);">
                            <div class="modal-header border-secondary">
                                <h5 class="modal-title text-white">Add Notes</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" action="add_note.php" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <input type="hidden" name="lecture_id" value="<?php echo $active_lecture['id']; ?>">
                                    
                                    <div class="mb-3">
                                        <label class="form-label text-white">Note Title</label>
                                        <input type="text" class="form-control" name="title" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label text-white">Description</label>
                                        <textarea class="form-control" name="description" rows="3"></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label text-white">Upload File (Optional)</label>
                                        <input type="file" class="form-control" name="note_file" accept=".pdf,.doc,.docx,.txt,.ppt,.pptx">
                                        <small class="text-secondary">PDF, DOC, DOCX, TXT, PPT, PPTX</small>
                                    </div>
                                </div>
                                <div class="modal-footer border-secondary">
                                    <button type="button" class="btn-outline-theme" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn-theme">Add Note</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-video-slash fa-4x text-secondary mb-4"></i>
                    <h3 class="text-white mb-3">No Lectures Available</h3>
                    <p class="text-secondary mb-4">This course doesn't have any lectures yet.</p>
                    <?php if($_SESSION['role'] == 'teacher' && $course['teacher_id'] == $_SESSION['user_id']): ?>
                        <button class="btn-theme" data-bs-toggle="modal" data-bs-target="#addLectureModal">
                            <i class="fas fa-plus me-2"></i>Add First Lecture
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <!-- Enrollment Required -->
            <div class="text-center py-5">
                <i class="fas fa-lock fa-4x text-secondary mb-4"></i>
                <h3 class="text-white mb-3">Course Content Locked</h3>
                <p class="text-secondary mb-4">Enroll in this course to access all lectures, notes, and learning materials.</p>
                <form method="POST" action="enroll.php">
                    <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                    <button type="submit" class="btn-theme btn-lg">
                        <i class="fas fa-plus me-2"></i>Enroll Now
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <!-- Add Lecture Modal -->
    <?php if($_SESSION['role'] == 'teacher' && $course['teacher_id'] == $_SESSION['user_id']): ?>
    <div class="modal fade" id="addLectureModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="background: var(--glass-bg); border: 1px solid var(--glass-border);">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title text-white">Add New Lecture</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="add_lecture.php" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label text-white">Lecture Title</label>
                            <input type="text" class="form-control" name="title" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-white">Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-white">Video Type</label>
                            <select class="form-select" name="video_type" id="videoType" required>
                                <option value="uploaded">Upload Video File</option>
                                <option value="youtube">YouTube Video URL</option>
                            </select>
                        </div>
                        
                        <div class="mb-3" id="videoUpload">
                            <label class="form-label text-white">Upload Video</label>
                            <input type="file" class="form-control" name="video_file" accept="video/*">
                            <small class="text-secondary">MP4, AVI, MOV, WMV, FLV, WebM (Max: 500MB)</small>
                        </div>
                        
                        <div class="mb-3" id="youtubeUrl" style="display: none;">
                            <label class="form-label text-white">YouTube Video URL</label>
                            <input type="url" class="form-control" name="youtube_url" placeholder="https://www.youtube.com/watch?v=...">
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn-outline-theme" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn-theme">Add Lecture</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('videoType').addEventListener('change', function() {
        const videoType = this.value;
        document.getElementById('videoUpload').style.display = videoType === 'youtube' ? 'none' : 'block';
        document.getElementById('youtubeUrl').style.display = videoType === 'youtube' ? 'block' : 'none';
    });
    </script>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });

        // Tab switching
        function showTab(tabName) {
            document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            
            document.getElementById(tabName + '-tab').classList.add('active');
            event.target.classList.add('active');
        }

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(10, 15, 30, 0.95) !important';
            } else {
                navbar.style.background = 'rgba(10, 15, 30, 0.8) !important';
            }
        });

        function toggleLike(lectureId) {
            const likeBtn = document.querySelector(`[onclick="toggleLike(${lectureId})"]`);
            const likeCount = document.getElementById(`like-count-${lectureId}`);
            
            const isLiked = likeBtn.classList.contains('liked');
            const action = isLiked ? 'unlike' : 'like';
            
            fetch('like_lecture.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `lecture_id=${lectureId}&action=${action}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    likeCount.textContent = data.like_count;
                    if (action === 'like') {
                        likeBtn.classList.add('liked');
                    } else {
                        likeBtn.classList.remove('liked');
                    }
                }
            });
        }
        
        function toggleReplyForm(commentId) {
            const replyForm = document.getElementById(`reply-form-${commentId}`);
            replyForm.style.display = replyForm.style.display === 'none' ? 'block' : 'none';
        }
    </script>
</body>
</html>