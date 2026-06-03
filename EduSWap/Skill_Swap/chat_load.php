<?php
include "config.php";


if (isset($_POST['receiver_id']) && isset($_SESSION['user_id'])) {
    $current_user_id = $_SESSION['user_id'];
    $receiver_id = $_POST['receiver_id'];

    // Mark messages as read (Optional but professional)
    $pdo->prepare("UPDATE messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ?")
        ->execute([$receiver_id, $current_user_id]);

    // Fetch conversation
    $stmt = $pdo->prepare("SELECT * FROM messages WHERE 
        (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?) 
        ORDER BY created_at ASC");
    $stmt->execute([$current_user_id, $receiver_id, $receiver_id, $current_user_id]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($messages as $msg) {
        $isMe = ($msg['sender_id'] == $current_user_id);
        $bubbleClass = $isMe ? 'message-me' : 'message-other';
        $time = date('h:i A', strtotime($msg['created_at']));

        echo '<div class="message-bubble ' . $bubbleClass . ' shadow-sm">';
        
        if ($msg['message']) {
            echo '<div>' . htmlspecialchars($msg['message']) . '</div>';
        }
        
        if ($msg['file']) {
            echo '<div class="mt-1"><a href="uploads/chat/' . $msg['file'] . '" target="_blank" class="chat-file-link small text-info"><i class="fas fa-paperclip"></i> View Attachment</a></div>';
        }

        echo '<div class="message-timestamp text-end" style="font-size:0.65rem; opacity:0.8;">' . $time . '</div>';
        echo '</div>';
    }
}
?>