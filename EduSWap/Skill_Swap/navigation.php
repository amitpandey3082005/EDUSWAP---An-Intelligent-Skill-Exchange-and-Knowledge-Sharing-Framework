<?php
// Get current user data for navigation
$nav_user_stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$nav_user_stmt->execute([$_SESSION['user_id']]);
$nav_user = $nav_user_stmt->fetch();
?>
<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-graduation-cap me-2"></i>EduSwap
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="community.php">Community</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="chat_inbox.php">Messages</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="find_matches.php">Find Matches</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="browse_teachers.php">Browse Teachers</a>
                </li>
            </ul>
            
            <ul class="navbar-nav ms-auto" style="color:black">
                <!-- User Dropdown Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <?php echo displayUserAvatar($nav_user, 32); ?>
                        <span class="ms-2"><?php echo htmlspecialchars($nav_user['username']); ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="profile.php">
                                <i class="fas fa-user me-2"></i>My Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <?php if($nav_user['role'] == 'teacher'): ?>
                        
                        <?php else: ?>
                        
                        <li>
                            <a class="dropdown-item" href="following.php">
                                <i class="fas fa-users me-2"></i>Following
                            </a>
                        </li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>