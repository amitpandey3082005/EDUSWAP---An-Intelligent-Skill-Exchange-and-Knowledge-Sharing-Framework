<?php
require_once __DIR__ . "/config.php";

$stmt = $pdo->prepare("SELECT * FROM announcements ORDER BY created_at DESC");
$stmt->execute();
$announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($announcements) > 0):
?>
<h5 class="mt-4">Announcements</h5>

<?php foreach ($announcements as $row): ?>
<div class="alert alert-info">
    <strong><?= htmlspecialchars($row['title']) ?></strong><br>
    <?= htmlspecialchars($row['description']) ?>
</div>
<?php endforeach; ?>
<?php endif; ?>
