<?php
include "config.php";

// Session check to avoid notice
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $sender_id = $_SESSION['user_id'];
    $receiver_id = $_POST['receiver_id'];
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    $file_name = null;

    // File check
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $target_dir = "uploads/chat_files/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        $file_name = time() . "_" . basename($_FILES["file"]["name"]);
        move_uploaded_file($_FILES["file"]["tmp_name"], $target_dir . $file_name);
    }

    if (!empty($message) || $file_name) {
        try {
            $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message, file) VALUES (?, ?, ?, ?)");
            $stmt->execute([$sender_id, $receiver_id, $message, $file_name]);
            echo "success";
        } catch (PDOException $e) {
            echo "DB Error: " . $e->getMessage();
        }
    } else {
        echo "empty_message";
    }
}
?>