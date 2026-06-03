<?php
require_once "config.php";

$user_stmt = $pdo->prepare("SELECT id, username, profile_pic FROM users WHERE id = ?");
$user_stmt->execute([$_SESSION['user_id']]);
$current_user = $user_stmt->fetch(PDO::FETCH_ASSOC);
?>

<!-- Create Post Modal -->
<div class="modal fade" id="createPost" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content create-post-modal">

      <form method="POST" action="save_post.php" enctype="multipart/form-data">

        <!-- MODAL HEADER -->
        <div class="modal-header border-0">
          <h5 class="modal-title text-white">Create Community Post</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <!-- MODAL BODY -->
        <div class="modal-body">

          <!-- USER INFO -->
    <?php if($current_user): ?>
<div class="d-flex align-items-center mb-3">
  <?= displayUserAvatar($current_user, 42); ?>
  <div class="ms-2">
    <strong class="text-white">
      <?= htmlspecialchars($current_user['username']); ?>
    </strong><br>
    <small class="text-light">Posting to EduSwap Community</small>
  </div>
</div>
<?php endif; ?>


          <!-- POST CONTENT -->
          <div class="mb-3">
            <textarea name="content"
              class="form-control post-textarea"
              rows="4"
              placeholder="Share something valuable with the community..."
              required></textarea>
          </div>

          <!-- TAGS -->
          <div class="mb-3">
            <input type="text"
              name="tags"
              class="form-control"
              placeholder="Tags (PHP, JavaScript, AI)">
            <small class="text-light">Comma separated</small>
          </div>

          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" value="1" id="isAnnouncement" name="is_announcement">
            <label class="form-check-label" for="isAnnouncement">
              Mark as Announcement
            </label>
          </div>

          <!-- IMAGE -->
          <div class="mb-2">
            <input type="file"
              name="image"
              class="form-control">
          </div>

        </div>

        <!-- MODAL FOOTER -->
        <div class="modal-footer border-0">
          <button type="button"
            class="btn btn-outline-light rounded-pill"
            data-bs-dismiss="modal">
            Cancel
          </button>

          <button type="submit"
            class="btn btn-primary rounded-pill px-4">
            Post
          </button>
        </div>

      </form>

    </div>
  </div>
</div>
