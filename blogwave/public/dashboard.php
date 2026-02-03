<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
requireLogin();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - BlogWave</title>
    <link rel="stylesheet" href="css/style.css">
    <script>
    function confirmDelete(postId, postTitle) {
        return confirm('Are you sure you want to delete "' + postTitle + '"?');
    }
    </script>
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">BlogWave</a>
                <div class="nav-links">
                    <a href="index.php">Home</a>
                    <a href="dashboard.php">Dashboard</a>
                    
                    <!-- ONLY ADD THIS ONE LINE FOR ADMIN PANEL -->
                    <?php if($_SESSION['role'] == 'admin'): ?>
                    <a href="admin/" class="btn" style="background:#ff5722; color:white;">Admin Panel</a>
                    <?php endif; ?>
                    
                    <a href="create_post.php" class="btn btn-success">New Post</a>
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                </div>
            </nav>
        </div>
    </header>

    <div class="container">
        <h1 style="margin:2rem 0;">Welcome, <?php echo escape($_SESSION['username']); ?>!</h1>
        
        <div style="display:grid; grid-template-columns:250px 1fr; gap:2rem;">
          <!-- Sidebar -->
<div class="sidebar">
    <h3>Menu</h3>
    <div class="sidebar-buttons">
        <a href="dashboard.php" class="btn btn-back">Dashboard</a>
        
        <!-- Admin Panel -->
        <?php if($_SESSION['role'] == 'admin'): ?>
        <a href="admin/" class="btn btn-admin">🔧 Admin Panel</a>
        <?php endif; ?>
        
        <a href="my_posts.php" class="btn btn-edit">My Posts</a>
        <a href="profile.php" class="btn btn-profile-edit">Edit Profile</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

    <div class="sidebar-role">
        <p><strong>Role:</strong> <?php echo escape($_SESSION['role']); ?></p>
    </div>
</div>

            <!-- Main Content -->
            <div style="background:white; padding:2rem; border-radius:8px;">
                <h2>Quick Actions</h2>
                <div style="display:flex; gap:1rem; margin:2rem 0;">
                    <a href="create_post.php" class="btn btn-success">Create Post</a>
                    <a href="my_posts.php" class="btn">View Posts</a>
                    <a href="profile.php" class="btn btn-secondary">Edit Profile</a>
                </div>

                <h2>Recent Posts</h2>
                <?php
                $stmt = $pdo->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
                $stmt->execute([$_SESSION['user_id']]);
                $posts = $stmt->fetchAll();
                
                if(count($posts) > 0):
                ?>
                <table style="width:100%; margin-top:1rem; border-collapse:collapse;">
                    <thead>
                        <tr style="background:#f8f9fa;">
                            <th style="padding:10px; text-align:left;">Title</th>
                            <th style="padding:10px; text-align:left;">Status</th>
                            <th style="padding:10px; text-align:left;">Date</th>
                            <th style="padding:10px; text-align:left;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($posts as $post): ?>
                        <tr style="border-bottom:1px solid #ddd;">
                            <td style="padding:10px;"><?php echo escape($post['title']); ?></td>
                            <td style="padding:10px;">
                                <span style="background:<?php echo $post['status']=='published'?'#28a745':'#ffc107'; ?>; 
                                      color:white; padding:2px 8px; border-radius:10px;">
                                    <?php echo escape($post['status']); ?>
                                </span>
                            </td>
                            <td style="padding:10px;"><?php echo date('M j, Y', strtotime($post['created_at'])); ?></td>
                            <td style="padding:10px;">
                                <div style="display:flex; gap:5px;">
                                    <a href="view_post.php?id=<?php echo $post['id']; ?>" class="btn" style="padding:5px 10px; font-size:0.9rem;">View</a>
                                    <a href="edit_post.php?id=<?php echo $post['id']; ?>" class="btn btn-secondary" style="padding:5px 10px; font-size:0.9rem;">Edit</a>
                                    <a href="delete.php?id=<?php echo $post['id']; ?>" 
                                       class="btn btn-danger" 
                                       style="padding:5px 10px; font-size:0.9rem;"
                                       onclick="return confirmDelete(<?php echo $post['id']; ?>, '<?php echo addslashes($post['title']); ?>')">
                                        Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div style="text-align:center; padding:2rem; background:#f8f9fa; border-radius:8px; margin-top:1rem;">
                    <p>No posts yet. <a href="create_post.php">Create your first post</a></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>