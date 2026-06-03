<?php
include 'config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $comment_id = $_POST['comment_id'];
    $reply = $_POST['reply'];
    $course_id = $_POST['course_id'];
    
    // Insert reply as a new comment with parent_id
    $stmt = $pdo->prepare("INSERT INTO comments (course_id, user_id, comment, parent_id) VALUES (?, ?, ?, ?)");
    $stmt->execute([$course_id, $_SESSION['user_id'], $reply, $comment_id]);
    
    $_SESSION['success'] = "Reply posted successfully!";
    header("Location: course.php?id=" . $course_id);
    exit();
}
?>