<?php
// Start output buffering to prevent header issues
ob_start();

include "config.php";

// Check if session exists and user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Initialize counts to avoid "Undefined variable" warnings before AJAX updates
$posts_today_count = 0;
$skill_exchanges_count = 0;

// Check if PDO connection exists
if(!isset($pdo) || $pdo === null) {
    die("Database connection error. Please check configuration.");
}

// Fetch latest announcement
try {
    $stmt_announcement = $pdo->prepare("SELECT id, content, created_at FROM community_posts WHERE is_announcement = TRUE ORDER BY created_at DESC LIMIT 1");
    $stmt_announcement->execute();
    $announcement = $stmt_announcement->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $announcement = null;
    error_log("Announcement fetch error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSwap - Community Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --accent: #f093fb;

            --dark-bg: #0a0f1e;

            /* FIXED COLORS */
            --card-bg: rgba(15, 25, 45, 0.85);
            /* darker for readability */
            --glass-border: rgba(255, 255, 255, 0.12);

            --text-primary: #ffffff;
            /* pure white */
            --text-secondary: #cbd5f5;
            --text-muted: #94a3b8;
        }

        .dropdown-menu {
    background-color: #fff;
}

.dropdown-item {
    color: #212529;
}

        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* BODY FIX */
        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark-bg);
            color: var(--text-primary);
            overflow-x: hidden;
        }

        /* IMPORTANT FIX: Background overlay */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(10, 15, 30, 0.75);
            /* DARK OVERLAY */
            z-index: -1;
        }

        /* NAVBAR FIX */
        .navbar {
            background: rgba(10, 15, 30, 0.95) !important;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(102, 126, 234, 0.3);
        }

        .navbar a,
        .navbar .nav-link,
        .navbar-brand {
            color: #fff !important;
        }

        /* GLASS CARD FIX */
        .glass-card {
            background: var(--card-bg);
            backdrop-filter: blur(14px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            color: var(--text-primary);
        }

        /* TEXT FIX */
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        p,
        span,
        small,
        strong {
            color: var(--text-primary) !important;
        }

        /* MUTED TEXT */
        .text-muted {
            color: var(--text-muted) !important;
        }

        /* INPUT FIX */
        .form-control {
            background: rgba(20, 30, 50, 0.9);
            border: 1px solid var(--glass-border);
            color: #fff;
        }

        .form-control::placeholder {
            color: #9ca3af;
        }

        .form-control:focus {
            background: rgba(20, 30, 50, 1);
            border-color: var(--primary);
            color: #fff;
            box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.3);
        }

        /* BUTTON FIX */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            color: #fff;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        /* POST IMAGE FIX */
        .post-image {
            width: 100%;
            border-radius: 12px;
            margin-top: 10px;
        }

        /* ANNOUNCEMENT FIX */
        .announcement-badge {
            background: rgba(255, 193, 7, 0.2);
            color: #ffc107;
        }

        /* SCROLL FIX */
        .posts-feed {
            overflow-y: auto;
        }

        .posts-feed::-webkit-scrollbar {
            width: 5px;
        }

        .posts-feed::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
        }

        /* MODAL FIX */
        .modal-content {
            background: #0f172f;
            color: #fff;
        }

        /* SIDEBAR FIX */
        .sticky-sidebar {
            position: sticky;
            top: 90px;
            max-height: calc(100vh - 100px); /* Adjust based on navbar height and desired spacing */
            overflow-y: auto;
            padding-right: 10px; /* Add some padding for the scrollbar */
        }

        /* CREATE POST BAR FIX */
        .create-post-bar {
            background: rgba(20, 30, 50, 0.8);
        }

        /* EXTRA FIX FOR IMAGE OVERLAY ISSUE */
        img {
            max-width: 100%;
            height: auto;
            display: block;
        }
    </style>
    <link rel="shortcut icon" href="./88bc6e9b5_logo.png" type="image/x-icon">
</head>

<body>
    <?php include "navigation.php"; ?>
    <?php include "create_post.php"; ?>

    <!-- Main Community Content -->
    <div class="community-wrapper" style="margin-top: 80px;">
        <div class="container">
            <!-- Announcement or Tip -->
            <div class="glass-card p-4 mb-4">
                <?php if ($announcement && !empty($announcement)): ?>
                <div class="d-flex gap-3">
                    <div class="flex-shrink-0">
                        <i class="fas fa-bullhorn fa-2x text-warning"></i>
                    </div>
                    <div>
                        <span class="announcement-badge d-inline-block mb-2">Latest Announcement</span>
                        <p class="text-secondary mb-2">
                            <a href="community_post_detail.php?id=<?= $announcement['id']; ?>"
                                class="text-decoration-none text-primary fw-medium">
                                <?= htmlspecialchars(substr($announcement['content'], 0, 100)) . (strlen($announcement['content']) > 100 ? '...' : ''); ?>
                            </a>
                        </p>
                        <small class="text-muted">
                            <i class="far fa-calendar-alt me-1"></i>
                            <?= date("M d, Y", strtotime($announcement['created_at'])); ?>
                        </small>
                    </div>
                </div>
                <?php else: ?>
                <div class="text-center">
                    <i class="fas fa-lightbulb fa-2x text-primary mb-2"></i>
                    <h6 class="fw-bold mb-2">Community Tip</h6>
                    <p class="text-muted small mb-0">
                        Share your knowledge and skills. Every contribution helps someone grow!
                    </p>
                </div>
                <?php endif; ?>
            </div>
            <div class="row g-4">
                <!-- LEFT COLUMN - MAIN FEED -->
                <div class="col-lg-7" style="height: 100%;">
                    <div class="posts-feed">
                        <!-- Filter Section -->
                        <div class="glass-card p-3 mb-3">
                            <div class="d-flex gap-2">
                                <div class="flex-grow-1">
                                    <div class="input-group">
                                        <span class="input-group-text bg-transparent border-end-0">
                                            <i class="fas fa-tag text-primary"></i>
                                        </span>
                                        <input type="text" id="filter-tag-input" class="form-control border-start-0"
                                            placeholder="Filter by tag (e.g., coding, design, business)">
                                        <button class="btn btn-primary" id="apply-filter-btn">
                                            <i class="fas fa-search me-1"></i> Filter
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Create Post Bar -->
                        <div class="glass-card create-post-bar p-3 mb-4 d-flex align-items-center justify-content-between"
                            data-bs-toggle="modal" data-bs-target="#createPost">
                            <div class="d-flex align-items-center gap-3">
                                <div
                                    class="avatar-xs bg-primary bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="fas fa-pen text-primary"></i>
                                </div>
                                <span class="text-muted">Share something with the community...</span>
                            </div>
                            <button class="btn btn-sm btn-primary rounded-pill px-4">
                                <i class="fas fa-plus me-1"></i> Create Post
                            </button>
                        </div>

                        <!-- Posts Container -->
                        <div id="posts-container">
                            <?php include "community_posts.php"; ?>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN - SIDEBAR -->
                <div class="col-lg-5">
                    <div class="sticky-sidebar">
                        <!-- Welcome Card -->
                        <div class="glass-card p-4 mb-4 text-center">
                            <i class="fas fa-graduation-cap fa-2x text-primary mb-2"></i>
                            <h5 class="fw-semibold mb-1">
                                <?php 
                                if(isset($_SESSION['username'])) {
                                    echo "Welcome, " . htmlspecialchars($_SESSION['username']);
                                } else {
                                    echo "Welcome to EduSwap";
                                }
                                ?>
                            </h5>
                            <p class="text-muted small mb-0">Learn, Share, Grow Together</p>
                        </div>

                        <!-- Community Stats -->
                        <div class="glass-card stats-card p-4 mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <i class="fas fa-chart-line text-primary"></i>
                                <h6 class="fw-bold mb-0">Community Stats</h6>
                            </div>
                            <div class="row text-center">
                                <div class="col-6 border-end border-secondary">
                                    <div class="stat-value" id="posts-today-val">
                                        <?= $posts_today_count ?>
                                    </div>
                                    <small class="text-muted">
                                        <i class="far fa-comment-alt me-1"></i>Posts Today
                                    </small>
                                </div>
                                <div class="col-6">
                                    <div class="stat-value" id="skill-exchanges-val">
                                        <?= $skill_exchanges_count ?>
                                    </div>
                                    <small class="text-muted">
                                        <i class="fas fa-handshake me-1"></i>Skill Exchanges
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Suggested Profiles -->
                        <div class="glass-card p-4 mb-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h6 class="fw-bold mb-0">
                                    <i class="fas fa-user-plus me-2 text-primary"></i>Suggested Profiles
                                </h6>
                            </div>
                            <div class="suggestions-list">
                                <?php
                                try {
                                    $suggest_stmt = $pdo->prepare("SELECT id, username, profile_pic FROM users WHERE id != ? LIMIT 4");
                                    $suggest_stmt->execute([$_SESSION['user_id']]);
                                    while($u = $suggest_stmt->fetch()):
                                ?>
                                <div class="suggestion-item d-flex align-items-center justify-content-between mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <?= displayUserAvatar($u, 40); ?>
                                        <div>
                                            <strong class="d-block" style="font-size: 0.9rem;">
                                                <?= htmlspecialchars($u['username']); ?>
                                            </strong>
                                            <small class="text-muted">Member</small>
                                        </div>
                                    </div>
                                    <a href="profile.php?user_id=<?= $u['id']; ?>"
                                        class="btn btn-sm btn-outline-light rounded-pill px-3">
                                        View
                                    </a>
                                </div>
                                <?php 
                                    endwhile;
                                } catch (PDOException $e) {
                                    echo '<p class="text-muted small">Unable to load suggestions</p>';
                                }
                                ?>
                            </div>
                        </div>



                        <!-- Community Guidelines Link -->
                        <div class="mt-3 text-center">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt me-1"></i>
                                <a href="#" class="text-decoration-none text-muted">Community Guidelines</a>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 400, once: true });

        // Filter Functionality
        const filterTagInput = document.getElementById('filter-tag-input');
        const applyFilterBtn = document.getElementById('apply-filter-btn');
        const postsContainer = document.getElementById('posts-container');

        function loadFilteredPosts(tag = '') {
            if (!postsContainer) return;

            postsContainer.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"></div><p class="text-muted mt-2">Loading posts...</p></div>';

            fetch(`community_posts.php?filter_tag=${encodeURIComponent(tag)}&t=${Date.now()}`)
                .then(response => response.text())
                .then(html => {
                    postsContainer.innerHTML = html;
                    const feedScroller = document.querySelector('.posts-feed');
                    if (feedScroller) feedScroller.scrollTop = 0;
                })
                .catch(error => {
                    console.error('Error:', error);
                    postsContainer.innerHTML = '<div class="glass-card p-4 text-center text-muted"><i class="fas fa-exclamation-triangle me-2"></i>Failed to load posts. Please try again.</div>';
                });
        }

        if (applyFilterBtn) {
            applyFilterBtn.addEventListener('click', () => {
                loadFilteredPosts(filterTagInput.value.trim());
            });
        }

        if (filterTagInput) {
            filterTagInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    loadFilteredPosts(filterTagInput.value.trim());
                }
            });
        }

        // Update Community Stats
        const postsTodaySpan = document.getElementById('posts-today-val');
        const skillExchangesSpan = document.getElementById('skill-exchanges-val');

        function updateCommunityStats() {
            fetch('get_community_stats.php?_=' + Date.now())
                .then(response => response.json())
                .then(data => {
                    if (data) {
                        if (postsTodaySpan) postsTodaySpan.textContent = data.posts_today;
                        if (skillExchangesSpan) skillExchangesSpan.textContent = data.skill_exchanges;
                    }
                })
                .catch(error => console.error('Stats error:', error));
        }

        updateCommunityStats();
        setInterval(updateCommunityStats, 15000);
    </script>
</body>

</html>
<?php
?>