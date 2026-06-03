<?php
include 'config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lecture_id = $_POST['lecture_id'];
    $action = $_POST['action'];
    
    if($action == 'like') {
        // Check if already liked
        $checkStmt = $pdo->prepare("SELECT * FROM lecture_likes WHERE lecture_id = ? AND user_id = ?");
        $checkStmt->execute([$lecture_id, $_SESSION['user_id']]);
        
        if(!$checkStmt->fetch()) {
            $stmt = $pdo->prepare("INSERT INTO lecture_likes (lecture_id, user_id) VALUES (?, ?)");
            $stmt->execute([$lecture_id, $_SESSION['user_id']]);
        }
    } else {
        // Unlike
        $stmt = $pdo->prepare("DELETE FROM lecture_likes WHERE lecture_id = ? AND user_id = ?");
        $stmt->execute([$lecture_id, $_SESSION['user_id']]);
    }
    
    // Return updated like count
    $like_count = getLectureLikeCount($pdo, $lecture_id);
    echo json_encode(['success' => true, 'like_count' => $like_count]);
    exit();
}
?>