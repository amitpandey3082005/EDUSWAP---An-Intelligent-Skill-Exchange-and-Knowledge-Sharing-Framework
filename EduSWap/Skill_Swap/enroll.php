<?php
include 'config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_id = $_POST['course_id'];
    
    // Check if already enrolled
    $checkStmt = $pdo->prepare("SELECT * FROM enrollments WHERE student_id = ? AND course_id = ?");
    $checkStmt->execute([$_SESSION['user_id'], $course_id]);
    
    if(!$checkStmt->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $course_id]);
        $_SESSION['success'] = "Successfully enrolled in the course!";
    } else {
        $_SESSION['error'] = "You are already enrolled in this course.";
    }
    
    header("Location: dashboard.php");
    exit();
}
?>