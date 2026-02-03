<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Posts - BlogWave</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">BlogWave</a>
                <div class="nav-links">
                    <a href="index.php">Home</a>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="my_posts.php" class="active">My Posts</a>
                    <a href="create_post.php" class="btn btn-success">New Post</a>
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                </div>
            </nav>
        </div>
    </header>

    <div class="container">
        <h1 style="margin: 2rem 0;">My Posts</h1>
        
        <?php
        // Get current user's posts
        $stmt = $pdo->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$_SESSION['user_id']]);
        $posts = $stmt->fetchAll();
        
        if(count($posts) > 0):
        ?>
        <table style="width:100%; border-collapse:collapse; margin:2rem 0;">
            <thead>
                <tr style="background:#f8f9fa;">
                    <th style="padding:12px; text-align:left;">Title</th>
                    <th style="padding:12px; text-align:left;">Category</th>
                    <th style="padding:12px; text-align:left;">Status</th>
                    <th style="padding:12px; text-align:left;">Date</th>
                    <th style="padding:12px; text-align:left;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($posts as $post): ?>
                <tr style="border-bottom:1px solid #ddd;">
                    <td style="padding:12px;"><?php echo htmlspecialchars($post['title']); ?></td>
                    <td style="padding:12px;"><?php echo htmlspecialchars($post['category']); ?></td>
                    <td style="padding:12px;">
                        <span style="background:<?php echo $post['status']=='published'?'#28a745':'#ffc107'; ?>; 
                              color:white; padding:4px 12px; border-radius:20px; font-size:0.9rem;">
                            <?php echo htmlspecialchars($post['status']); ?>
                        </span>
                    </td>
                    <td style="padding:12px;"><?php echo date('M j, Y', strtotime($post['created_at'])); ?></td>
                    <td style="padding:12px;">
                        <a href="view_post.php?id=<?php echo $post['id']; ?>" class="btn" style="padding:5px 10px;">View</a>
                        <a href="edit_post.php?id=<?php echo $post['id']; ?>" class="btn btn-secondary" style="padding:5px 10px;">Edit</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div style="text-align:center; padding:3rem; background:#f8f9fa; border-radius:8px;">
            <p style="font-size:1.2rem;">You haven't created any posts yet.</p>
            <a href="create_post.php" class="btn btn-success" style="margin-top:1rem;">Create Your First Post</a>
        </div>
        <?php endif; ?>
        
        <div style="margin-top:2rem;">
            <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
            <a href="create_post.php" class="btn btn-success">+ New Post</a>
        </div>
    </div>
</body>
</html>