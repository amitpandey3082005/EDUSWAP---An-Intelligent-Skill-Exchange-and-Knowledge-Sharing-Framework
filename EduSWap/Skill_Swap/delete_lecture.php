<?php
include 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lecture_id = $_POST['lecture_id'];
    
    // Check if the lecture belongs to the teacher's course
    $checkStmt = $pdo->prepare("
        SELECT l.* FROM lectures l 
        JOIN courses c ON l.course_id = c.id 
        WHERE l.id = ? AND c.teacher_id = ?
    ");
    $checkStmt->execute([$lecture_id, $_SESSION['user_id']]);
    $lecture = $checkStmt->fetch();
    
    if($lecture) {
        // Delete the lecture
        $deleteStmt = $pdo->prepare("DELETE FROM lectures WHERE id = ?");
        $deleteStmt->execute([$lecture_id]);
        
        // If it's an uploaded video, delete the file
        if($lecture['video_type'] == 'uploaded' && !empty($lecture['video_url'])) {
            $file_path = $video_upload_dir . $lecture['video_url'];
            if(file_exists($file_path)) {
                unlink($file_path);
            }
        }
        
        $_SESSION['success'] = "Lecture deleted successfully!";
    } else {
        $_SESSION['error'] = "You don't have permission to delete this lecture.";
    }
    
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}
?>