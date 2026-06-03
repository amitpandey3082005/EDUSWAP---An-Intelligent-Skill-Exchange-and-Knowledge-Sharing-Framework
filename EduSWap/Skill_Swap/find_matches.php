<?php
include "config.php";
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$current_user_id = $_SESSION['user_id'];

// Get current user's skills and interests
$stmt_current_user = $pdo->prepare("SELECT skills, interests FROM users WHERE id = ?");
$stmt_current_user->execute([$current_user_id]);
$current_user_profile = $stmt_current_user->fetch(PDO::FETCH_ASSOC);

$current_user_skills = !empty($current_user_profile['skills']) ? explode(',', $current_user_profile['skills']) : [];
$current_user_interests = !empty($current_user_profile['interests']) ? explode(',', $current_user_profile['interests']) : [];

// Trim whitespace from skills/interests
$current_user_skills = array_map('trim', $current_user_skills);
$current_user_interests = array_map('trim', $current_user_interests);

// Prepare for matching 
$matching_users = [];

// Fetch all other users
$stmt_other_users = $pdo->prepare("SELECT id, username, profile_pic, role, skills, interests FROM users WHERE id != ?");
$stmt_other_users->execute([$current_user_id]);
$other_users = $stmt_other_users->fetchAll(PDO::FETCH_ASSOC);

foreach ($other_users as $other_user) {
    $other_user_skills = !empty($other_user['skills']) ? explode(',', $other_user['skills']) : [];
    $other_user_interests = !empty($other_user['interests']) ? explode(',', $other_user['interests']) : [];

    $other_user_skills = array_map('trim', $other_user_skills);
    $other_user_interests = array_map('trim', $other_user_interests);

    // Calculate skill overlap
    $skill_overlap = count(array_intersect($current_user_skills, $other_user_skills));
    // Calculate interest overlap
    $interest_overlap = count(array_intersect($current_user_interests, $other_user_interests));

    // Basic matching: at least one shared skill or interest
    if ($skill_overlap > 0 || $interest_overlap > 0) {
        $other_user['match_score'] = $skill_overlap + $interest_overlap; // Simple score
        $matching_users[] = $other_user;
    }
}

// Sort matching users by match score (descending)
usort($matching_users, function($a, $b) {
    return $b['match_score'] <=> $a['match_score'];
});

$page_title = "Find Matches";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="./88bc6e9b5_logo.png" type="image/x-icon">
    <title><?php echo $page_title; ?> - EduSwap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        /* Custom styles from index.php for global appearance */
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
            min-height: 100vh;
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

        /* Matches Page Specific Styles */
        .matches-page {
            padding-top: 100px; /* Adjust based on navbar height */
            padding-bottom: 50px;
            min-height: 100vh;
        }
        .match-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
            color: var(--text-primary);
            display: flex;
            align-items: center;
        }
        .match-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary);
            margin-right: 1.5rem;
        }
        .match-details {
            flex-grow: 1;
        }
        .match-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--text-primary);
        }
        .match-role {
            font-size: 0.9rem;
            color: var(--text-secondary);
        }
        .match-skills-interests {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-top: 0.5rem;
        }
        .match-score {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--primary);
            margin-left: 1rem;
            white-space: nowrap;
        }
        .match-actions .btn {
            margin-left: 0.5rem;
        }
    </style>
</head>
<body>
    <?php include "navigation.php"; ?>

    <div class="matches-page">
        <div class="container">
            <h2 class="text-center mb-5 theme-text-gradient" data-aos="fade-down">
                Find Your Perfect Match!
            </h2>

            <?php if (empty($matching_users)): ?>
                <div class="alert alert-info text-center" data-aos="fade-up">
                    <i class="fas fa-info-circle me-2"></i>No matches found based on your skills and interests.
                    <p class="mt-2 mb-0">Please update your profile with more skills and interests to find better matches.</p>
                </div>
            <?php else: ?>
                <div class="row justify-content-center">
                    <?php foreach ($matching_users as $matched_user): ?>
                        <div class="col-md-8 col-lg-6" data-aos="fade-up">
                            <div class="match-card">
                                <img src="uploads/<?= htmlspecialchars($matched_user['profile_pic']); ?>" 
                                     class="match-avatar" 
                                     alt="<?= htmlspecialchars($matched_user['username']); ?>"
                                     onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($matched_user['username']); ?>&background=<?= substr(md5($matched_user['username']), 0, 6); ?>&color=fff&size=70'">
                                <div class="match-details">
                                    <div class="match-name"><?= htmlspecialchars($matched_user['username']); ?></div>
                                    <div class="match-role"><?= ucfirst($matched_user['role']); ?></div>
                                    <div class="match-skills-interests">
                                        <?php if (!empty($matched_user['skills'])): ?>
                                            Skills: <?= htmlspecialchars(implode(', ', array_slice(explode(',', $matched_user['skills']), 0, 3))); ?><br>
                                        <?php endif; ?>
                                        <?php if (!empty($matched_user['interests'])): ?>
                                            Interests: <?= htmlspecialchars(implode(', ', array_slice(explode(',', $matched_user['interests']), 0, 3))); ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="match-score">Match Score: <?= $matched_user['match_score']; ?></div>
                                <div class="match-actions d-flex flex-column align-items-end">
                                    <a href="profile.php?user_id=<?= $matched_user['id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill mb-2">View Profile</a>
                                    <a href="user_chat_interface.php?user_id=<?= $matched_user['id']; ?>" class="btn btn-sm btn-success rounded-pill">Message</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
    </script>
</body>
</html>