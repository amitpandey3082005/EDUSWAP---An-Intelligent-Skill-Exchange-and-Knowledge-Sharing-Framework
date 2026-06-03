<?php
require_once "config.php";

$filter_tag = $_GET['filter_tag'] ?? ''; // Get the filter tag from GET request

$sql = "
  SELECT cp.*, u.username, u.profile_pic
  FROM community_posts cp
  JOIN users u ON u.id = cp.user_id
";

// Add WHERE clause if filter_tag is provided
if (!empty($filter_tag)) {
    // This will search for the filter tag within the comma-separated 'tags' string
    // using LIKE for partial matches.
    $sql .= " WHERE cp.tags LIKE :filter_tag";
}

$sql .= " ORDER BY cp.created_at DESC";

$stmt = $pdo->prepare($sql);

if (!empty($filter_tag)) {
    $stmt->bindValue(':filter_tag', '%' . $filter_tag . '%', PDO::PARAM_STR);
}

$stmt->execute();
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php if(empty($posts)): ?>
  <div class="community-card text-center text-muted">
    No posts yet. Be the first to share something 🚀
  </div>
<?php endif; ?>

<?php foreach($posts as $row): ?>

<!-- SINGLE POST -->
<div class="community-card post-card mb-3">

  <!-- HEADER -->
  <div class="d-flex align-items-center mb-2">
    <?= displayUserAvatar($row, 38); ?>
    <div class="ms-2">
      <strong><?= htmlspecialchars($row['username']); ?></strong><br>
      <small class="text-muted">
        <?= date("d M Y · h:i A", strtotime($row['created_at'])); ?>
      </small>
    </div>
  </div>

  <!-- CONTENT -->
  <p class="post-text">
    <?= nl2br(htmlspecialchars($row['content'])); ?>
  </p>

  <!-- IMAGE -->
  <?php if(!empty($row['image'])): ?>
    <img src="uploads/<?= htmlspecialchars($row['image']); ?>"
         class="post-image">
  <?php endif; ?>

  <!-- TAGS -->
  <?php if(!empty($row['tags'])): ?>
    <div class="mt-2">
      <?php foreach(explode(',', $row['tags']) as $tag): ?>
        <span class="post-tag">#<?= trim(htmlspecialchars($tag)); ?></span>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <!-- ACTIONS -->
  <div class="post-actions mt-3">
    <a href="profile.php?user_id=<?= $row['user_id']; ?>"
       class="btn btn-sm btn-outline-primary rounded-pill">
       View Profile
    </a>
    <a href="user_chat_interface.php?user_id=<?= $row['user_id']; ?>"
       class="btn btn-sm btn-outline-success rounded-pill">
       Message
    </a>
  </div>

</div>
<!-- END POST -->

<?php endforeach; ?>
