<?php
include 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_id = $_POST['course_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $video_type = $_POST['video_type'];
    $video_url = '';
    
    // Check if the course belongs to the teacher
    $checkStmt = $pdo->prepare("SELECT * FROM courses WHERE id = ? AND teacher_id = ?");
    $checkStmt->execute([$course_id, $_SESSION['user_id']]);
    
    if($checkStmt->fetch()) {
        if($video_type == 'youtube') {
            // Handle YouTube URL
            $youtube_url = $_POST['youtube_url'];
            if(!empty($youtube_url)) {
                $video_url = $youtube_url;
            } else {
                $_SESSION['error'] = "Please provide a YouTube URL.";
                header("Location: dashboard.php");
                exit();
            }
        } else {
            // Handle video file upload
            if(isset($_FILES['video_file']) && $_FILES['video_file']['error'] == 0) {
                $file_name = $_FILES['video_file']['name'];
                $file_tmp = $_FILES['video_file']['tmp_name'];
                $file_size = $_FILES['video_file']['size'];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                
                // Validate file type
                if(in_array($file_ext, $allowed_video_types)) {
                    // Validate file size
                    if($file_size <= $max_file_size) {
                        $new_file_name = uniqid() . '_' . time() . '.' . $file_ext;
                        $target_path = $video_upload_dir . $new_file_name;
                        
                        if(move_uploaded_file($file_tmp, $target_path)) {
                            $video_url = $new_file_name;
                        } else {
                            $_SESSION['error'] = "Failed to upload video file.";
                            header("Location: dashboard.php");
                            exit();
                        }
                    } else {
                        $_SESSION['error'] = "File size too large. Maximum size is 500MB.";
                        header("Location: dashboard.php");
                        exit();
                    }
                } else {
                    $_SESSION['error'] = "Invalid file type. Supported formats: " . implode(', ', $allowed_video_types);
                    header("Location: dashboard.php");
                    exit();
                }
            } else {
                $_SESSION['error'] = "Please select a video file to upload.";
                header("Location: dashboard.php");
                exit();
            }
        }
        
        // Insert lecture into database
        $stmt = $pdo->prepare("INSERT INTO lectures (course_id, title, description, video_url, video_type) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$course_id, $title, $description, $video_url, $video_type]);
        
        $_SESSION['success'] = "Lecture added successfully!";
    } else {
        $_SESSION['error'] = "You don't have permission to add lectures to this course.";
    }
    
    header("Location: dashboard.php");
    exit();
}
?>