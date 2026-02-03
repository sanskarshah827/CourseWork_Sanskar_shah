<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int)$_GET['id'];

// Get post
$stmt = $pdo->prepare("SELECT p.*, u.username 
                      FROM posts p 
                      JOIN users u ON p.user_id = u.id 
                      WHERE p.id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    header('Location: index.php');
    exit;
}

// Get comments
$stmt = $pdo->prepare("SELECT c.*, u.username 
                      FROM comments c 
                      LEFT JOIN users u ON c.user_id = u.id 
                      WHERE c.post_id = ? 
                      ORDER BY c.created_at DESC");
$stmt->execute([$id]);
$comments = $stmt->fetchAll();

// Handle comment submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['comment'])) {
    $comment = $_POST['comment_text'];
    $name = isLoggedIn() ? $_SESSION['username'] : $_POST['name'];
    $email = isLoggedIn() ? '' : $_POST['email'];
    
    if (!empty($comment)) {
        $user_id = isLoggedIn() ? $_SESSION['user_id'] : NULL;
        
        $stmt = $pdo->prepare("INSERT INTO comments (post_id, user_id, name, email, comment) 
                              VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$id, $user_id, $name, $email, $comment]);
        
        header("Location: view_post.php?id=$id&success=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo escape($post['title']); ?> - BlogWave</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">BlogWave</a>
                <div class="nav-links">
                    <a href="index.php">Home</a>
                    <a href="search.php">Search</a>
                    <?php if(isLoggedIn()): ?>
                        <a href="dashboard.php">Dashboard</a>
                        <a href="logout.php" class="btn btn-danger">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn">Login</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <div class="container">
        <!-- Post -->
        <div style="background:white; padding:2rem; margin:2rem 0; border-radius:8px;">
            <h1><?php echo escape($post['title']); ?></h1>
            <div style="color:#666; margin:1rem 0;">
                By <?php echo escape($post['username']); ?> | 
                <?php echo date('F j, Y', strtotime($post['created_at'])); ?> | 
                Category: <?php echo escape($post['category']); ?>
            </div>
            <div style="line-height:1.8; margin-top:2rem;">
                <?php echo nl2br(escape($post['content'])); ?>
            </div>
        </div>

        <!-- Comments -->
        <div style="background:white; padding:2rem; border-radius:8px;">
            <h2>Comments (<?php echo count($comments); ?>)</h2>
            
            <?php if(isset($_GET['success'])): ?>
                <div class="message success">Comment added successfully!</div>
            <?php endif; ?>
            
            <!-- List Comments -->
            <?php foreach($comments as $comment): ?>
            <div style="border-bottom:1px solid #eee; padding:1rem 0;">
                <div style="font-weight:bold;">
                    <?php echo escape($comment['username'] ?: $comment['name']); ?>
                    <span style="font-weight:normal; color:#666; font-size:0.9rem;">
                        - <?php echo date('M j, Y', strtotime($comment['created_at'])); ?>
                    </span>
                </div>
                <div style="margin-top:0.5rem;">
                    <?php echo nl2br(escape($comment['comment'])); ?>
                </div>
            </div>
            <?php endforeach; ?>
            
            <!-- Add Comment -->
            <div style="margin-top:2rem; padding-top:2rem; border-top:2px solid #eee;">
                <h3>Add a Comment</h3>
                <form method="POST">
                    <?php if(!isLoggedIn()): ?>
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label>Comment</label>
                        <textarea name="comment_text" class="form-control" rows="4" required></textarea>
                    </div>
                    
                    <button type="submit" name="comment" class="btn">Submit Comment</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>