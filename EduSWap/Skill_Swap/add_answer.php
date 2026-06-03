<?php
include 'config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $question_id = $_POST['question_id'];
    $answer = $_POST['answer'];
    
    $stmt = $pdo->prepare("INSERT INTO question_answers (question_id, user_id, answer) VALUES (?, ?, ?)");
    $stmt->execute([$question_id, $_SESSION['user_id'], $answer]);
    
    $_SESSION['success'] = "Answer posted successfully!";
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}
?>