<?php
// PUBLIC HOMEPAGE - NO LOGIN REQUIRED
require_once '../config/database.php';


session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlogWave - Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">BlogWave</a>
                <div class="nav-links">
                    <a href="index.php">Home</a>
                    <a href="search.php">Search</a>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php">Dashboard</a>
                        <a href="create_post.php">New Post</a>
                        <a href="logout.php" class="btn btn-danger">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn">Login</a>
                        <a href="register.php" class="btn btn-success">Register</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <!-- Welcome Section -->
    <div class="container">
        <div style="text-align:center; padding:3rem 0;">
            <h1>Welcome to BlogWave CMS</h1>
 
            
            <?php if(!isset($_SESSION['user_id'])): ?>
                <div style="margin-top:2rem;">
                    <a href="register.php" class="btn btn-success" style="margin-right:1rem;">Get Started</a>
                    <a href="login.php" class="btn btn-primary">Login</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Latest Posts -->
        <h2>Latest Blog Posts</h2>
        
        <?php
        // Get latest published posts from database
        $stmt = $pdo->prepare("SELECT p.*, u.username 
                              FROM posts p 
                              JOIN users u ON p.user_id = u.id 
                              WHERE p.status = 'published' 
                              ORDER BY p.created_at DESC 
                              LIMIT 10");
        $stmt->execute();
        $posts = $stmt->fetchAll();
        
        if(count($posts) > 0):
        ?>
        <div class="posts">
            <?php foreach($posts as $post): ?>
            <div class="post">
                <h3>
                    <a href="view_post.php?id=<?php echo $post['id']; ?>">
                        <?php echo htmlspecialchars($post['title']); ?>
                    </a>
                </h3>
                <div class="post-meta">
                    By <?php echo htmlspecialchars($post['username']); ?> | 
                    <?php echo date('F j, Y', strtotime($post['created_at'])); ?> | 
                    Category: <?php echo htmlspecialchars($post['category']); ?>
                </div>
                <p><?php echo substr(htmlspecialchars($post['content']), 0, 200); ?>...</p>
                <a href="view_post.php?id=<?php echo $post['id']; ?>" class="btn">Read More</a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div style="text-align:center; padding:2rem; background:#f8f9fa; border-radius:8px;">
            <p>No blog posts yet. Be the first to write one!</p>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="create_post.php" class="btn btn-success" style="margin-top:1rem;">Write First Post</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> BlogWave CMS</p>
            
        </div>
    </footer>
</body>
</html>