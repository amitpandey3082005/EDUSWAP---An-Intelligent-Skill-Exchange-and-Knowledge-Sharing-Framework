<?php
require_once "config.php";

$user_id    = $_SESSION['user_id'];
$message_id = $_POST['message_id'];

$stmt = $pdo->prepare("
  DELETE FROM messages
  WHERE id = ? AND sender_id = ?
");
$stmt->execute([$message_id, $user_id]);
