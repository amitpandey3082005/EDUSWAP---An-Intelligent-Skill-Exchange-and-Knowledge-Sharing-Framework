<?php
include 'config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lecture_id = $_POST['lecture_id'];
    $question = $_POST['question'];
    
    // Check if user is enrolled in the course
    $checkStmt = $pdo->prepare("
        SELECT e.* FROM enrollments e 
        JOIN lectures l ON e.course_id = l.course_id 
        WHERE l.id = ? AND e.student_id = ?
    ");
    $checkStmt->execute([$lecture_id, $_SESSION['user_id']]);
    
    if($checkStmt->fetch() || $_SESSION['role'] == 'teacher') {
        $stmt = $pdo->prepare("INSERT INTO questions (lecture_id, user_id, question) VALUES (?, ?, ?)");
        $stmt->execute([$lecture_id, $_SESSION['user_id'], $question]);
        
        $_SESSION['success'] = "Question posted successfully!";
    } else {
        $_SESSION['error'] = "You need to be enrolled in the course to ask questions.";
    }
    
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}
?>