<?php
require_once __DIR__ . "/config.php";

$user_id = $_SESSION['user_id'];
$content = $_POST['content'];
$tags = $_POST['tags'];
$image = null;

if (!empty($_FILES['image']['name'])) {
    $image = time() . "_" . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image);
}

$is_announcement = isset($_POST['is_announcement']) ? 1 : 0; // Get value from checkbox

$stmt = $pdo->prepare("
    INSERT INTO community_posts (user_id, content, tags, image, is_announcement)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->execute([$user_id, $content, $tags, $image, $is_announcement]);

header("Location: community.php");
exit;
