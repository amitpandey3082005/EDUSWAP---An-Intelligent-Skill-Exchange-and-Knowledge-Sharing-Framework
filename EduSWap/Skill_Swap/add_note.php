<?php
include 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lecture_id = $_POST['lecture_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $file_url = '';
    
    // Check if the lecture belongs to the teacher's course
    $checkStmt = $pdo->prepare("
        SELECT l.* FROM lectures l 
        JOIN courses c ON l.course_id = c.id 
        WHERE l.id = ? AND c.teacher_id = ?
    ");
    $checkStmt->execute([$lecture_id, $_SESSION['user_id']]);
    
    if($checkStmt->fetch()) {
        // Handle file upload
        if(isset($_FILES['note_file']) && $_FILES['note_file']['error'] == 0) {
            $file_name = $_FILES['note_file']['name'];
            $file_tmp = $_FILES['note_file']['tmp_name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            // Validate file type
            if(in_array($file_ext, $allowed_note_types)) {
                $new_file_name = uniqid() . '_' . time() . '.' . $file_ext;
                $target_path = $notes_upload_dir . $new_file_name;
                
                if(move_uploaded_file($file_tmp, $target_path)) {
                    $file_url = $new_file_name;
                } else {
                    $_SESSION['error'] = "Failed to upload file.";
                    header("Location: " . $_SERVER['HTTP_REFERER']);
                    exit();
                }
            } else {
                $_SESSION['error'] = "Invalid file type. Supported formats: " . implode(', ', $allowed_note_types);
                header("Location: " . $_SERVER['HTTP_REFERER']);
                exit();
            }
        }
        
        // Insert note into database
        $stmt = $pdo->prepare("INSERT INTO teacher_notes (lecture_id, title, file_url, description) VALUES (?, ?, ?, ?)");
        $stmt->execute([$lecture_id, $title, $file_url, $description]);
        
        $_SESSION['success'] = "Note added successfully!";
    } else {
        $_SESSION['error'] = "You don't have permission to add notes to this lecture.";
    }
    
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}
?>