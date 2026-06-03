<?php
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'edu');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Upload directory
$upload_dir = "uploads/";

// Theme colors
function getThemeStyles() {
    return "
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --success: #28a745;
            --danger: #dc3545;
            --warning: #ffc107;
            --info: #17a2b8;
        }


        /* Chart container styling */
.chart-card {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
    margin-bottom: 2rem;
    height: 100%;
    border: 1px solid rgba(0,0,0,0.05);
}

.chart-container {
    position: relative;
    height: 300px;
    width: 100%;
}

/* Performance metrics */
.performance-score {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 1.5rem;
    border-radius: 15px;
    text-align: center;
    margin-bottom: 2rem;
}

.metric-card {
    background: white;
    border-radius: 15px;
    padding: 1.5rem;
    box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
    border-left: 4px solid #667eea;
    transition: transform 0.3s ease;
}

.metric-card:hover {
    transform: translateY(-3px);
}
        
        .theme-text-gradient {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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
        
        .bg-theme {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
        }
    </style>
    ";
}

// Helper functions
function generateProfileLink($user_id, $username = '') {
    return "profile.php?user_id=" . $user_id;
}

function displayUserAvatar($user, $size = 40) {
    $avatar_url = "uploads/" . $user['profile_pic'];
    $fallback_url = "https://ui-avatars.com/api/?name=" . urlencode($user['username']) . "&background=667eea&color=fff&size=" . $size;
    
    return '<img src="' . $avatar_url . '" 
                 class="rounded-circle" 
                 width="' . $size . '" 
                 height="' . $size . '"
                 alt="' . htmlspecialchars($user['username']) . '"
                 onerror="this.src=\'' . $fallback_url . '\'" 
                 style="object-fit: cover;">';
}

function getYouTubeId($url) {
    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches);
    return $matches[1] ?? '';
}

function getLectureLikeCount($pdo, $lecture_id) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM lecture_likes WHERE lecture_id = ?");
    $stmt->execute([$lecture_id]);
    return $stmt->fetch()['count'];
}

function hasUserLikedLecture($pdo, $lecture_id, $user_id) {
    $stmt = $pdo->prepare("SELECT * FROM lecture_likes WHERE lecture_id = ? AND user_id = ?");
    $stmt->execute([$lecture_id, $user_id]);
    return $stmt->rowCount() > 0;
}
?>