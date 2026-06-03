<?php
include 'config.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    
    $stmt = $pdo->prepare("INSERT INTO courses (title, description, teacher_id, category) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $description, $_SESSION['user_id'], $category]);
    
    $_SESSION['success'] = "Course created successfully!";
    header("Location: dashboard.php");
    exit();
}
?>