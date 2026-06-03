<?php
require_once "config.php";

// Fetch dynamic community stats
$today = date('Y-m-d');

// Posts Today
$stmt_posts_today = $pdo->prepare("SELECT COUNT(*) as count FROM community_posts WHERE DATE(created_at) = CURDATE()");
$stmt_posts_today->execute();
$posts_today_count = $stmt_posts_today->fetch(PDO::FETCH_ASSOC)['count'];

// Skill Exchanges (total messages sent)
$stmt_skill_exchanges = $pdo->prepare("SELECT COUNT(*) as count FROM messages");
$stmt_skill_exchanges->execute();
$skill_exchanges_count = $stmt_skill_exchanges->fetch(PDO::FETCH_ASSOC)['count'];

header('Content-Type: application/json');
echo json_encode([
    'posts_today' => $posts_today_count,
    'skill_exchanges' => $skill_exchanges_count
]);
?>