<?php
require_once "config.php";

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];

/*
  Get last message per conversation
*/
$stmt = $pdo->prepare("
  SELECT
    u.id,
    u.username,
    u.profile_pic,
    m.message,
    m.created_at,
    SUM(CASE WHEN um.receiver_id = :user_id_for_unread AND um.is_read = 0 THEN 1 ELSE 0 END) AS unread_count
FROM (
    SELECT
        MAX(id) AS max_id
    FROM messages
    WHERE sender_id = :current_user_id_1 OR receiver_id = :current_user_id_2
    GROUP BY LEAST(sender_id, receiver_id), GREATEST(sender_id, receiver_id)
) AS latest_messages_ids
JOIN messages m ON m.id = latest_messages_ids.max_id
JOIN users u ON u.id = IF(m.sender_id = :current_user_id_3, m.receiver_id, m.sender_id)
LEFT JOIN messages um ON 
    ((um.sender_id = m.sender_id AND um.receiver_id = m.receiver_id) OR (um.sender_id = m.receiver_id AND um.receiver_id = m.sender_id))
    AND (um.sender_id = :current_user_id_4 OR um.receiver_id = :current_user_id_5)
GROUP BY u.id, u.username, u.profile_pic, m.message, m.created_at
ORDER BY m.created_at DESC
");

$stmt->execute([
  'user_id_for_unread' => $_SESSION['user_id'],
  'current_user_id_1' => $_SESSION['user_id'],
  'current_user_id_2' => $_SESSION['user_id'],
  'current_user_id_3' => $_SESSION['user_id'],
  'current_user_id_4' => $_SESSION['user_id'],
  'current_user_id_5' => $_SESSION['user_id']
]);
$conversations = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Messages";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="./88bc6e9b5_logo.png" type="image/x-icon">
    <title><?php echo $page_title; ?> - EduSwap</title>
    <link rel="shortcut icon" href="./88bc6e9b5_logo.png" type="image/x-icon">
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

        /* Chat Inbox Specific Styles */
        .chat-inbox-page {
            padding-top: 80px; /* Adjust based on navbar height */
            padding-bottom: 20px;
            min-height: calc(100vh - 56px);
        }
        .card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 15px;
            color: var(--text-primary);
        }
        .card-body {
            padding: 1rem;
        }
        .text-truncate {
            max-width: 200px; /* Adjust as needed */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .text-muted {
    color: #cbd5f7 !important; /* brighter */
}
        .avatar-img {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary);
        }
    </style>
</head>
<body>
    <?php include "navigation.php"; ?>

    <div class="chat-inbox-page">
        <div class="container py-2">
            <div class="row justify-content-center">
                <div class="col-lg-6">

                    <h4 class="mb-3 theme-text-gradient">Messages</h4>

                    <input type="text" id="searchChat" class="form-control mb-3" placeholder="Search messages...">

                    <?php if(empty($conversations)): ?>
                        <div class="alert alert-secondary text-center">
                            No conversations yet
                        </div>
                    <?php endif; ?>

                    <?php foreach($conversations as $chat): ?>
                        <a href="user_chat_interface.php?user_id=<?= $chat['id']; ?>"
                           class="text-decoration-none" data-aos="fade-up">

                            <div class="card mb-2 shadow-sm">
                                <div class="card-body d-flex align-items-center">

                                    <?php 
                                        $avatar_src = !empty($chat['profile_pic']) ? "uploads/" . htmlspecialchars($chat['profile_pic']) : "https://ui-avatars.com/api/?name=" . urlencode($chat['username']) . "&background=667eea&color=fff&size=44";
                                    ?>
                                    <img src="<?= $avatar_src; ?>" 
                                         class="avatar-img" 
                                         alt="<?= htmlspecialchars($chat['username']); ?>"
                                         onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=<?= urlencode($chat['username']); ?>&background=667eea&color=fff&size=44'">

                                    <div class="ms-3 flex-grow-1">
                                        <strong><?= htmlspecialchars($chat['username']); ?></strong>
                                        <div class="text-muted small text-truncate">
                                            <?= htmlspecialchars($chat['message'] ?? 'No message'); ?>
                                        </div>
                                    </div>

                                    <small class="text-muted">
                                        <?= date("d M", strtotime($chat['created_at'])); ?>
                                    </small>
                                    
                                    <?php if ($chat['unread_count'] > 0): ?>
                                        <span class="badge bg-primary rounded-pill ms-2"><?= $chat['unread_count']; ?></span>
                                    <?php endif; ?>

                                </div>
                            </div>

                        </a>
                    <?php endforeach; ?>

                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
AOS.init({ duration: 800, once: true });

// 🔍 Search functionality
document.getElementById("searchChat").addEventListener("keyup", function() {
    let value = this.value.toLowerCase();
    let cards = document.querySelectorAll(".card");

    cards.forEach(card => {
        let text = card.innerText.toLowerCase();
        card.style.display = text.includes(value) ? "block" : "none";
    });
});
</script>
   
</body>
</html>