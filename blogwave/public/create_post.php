<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
requireLogin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = $_POST['content'];
    $category = trim($_POST['category']);
    $status = $_POST['status'];
    
    if (empty($title) || empty($content)) {
        $error = "Title and content are required";
    } else {
        // Insert post using prepared statement
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, user_id, category, status) 
                              VALUES (?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$title, $content, $_SESSION['user_id'], $category, $status])) {
            $success = "Post created successfully!";
        } else {
            $error = "Failed to create post";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post - BlogWave</title>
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
                    <?php if(isLoggedIn()): ?>
                        <a href="create_post.php" class="btn btn-success">New Post</a>
                        <a href="logout.php" class="btn btn-danger">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn">Login</a>
                        <a href="register.php" class="btn btn-success">Register</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="form-container">
            <h1 style="text-align:center;">Create New Post</h1>
            
            <?php if($error): ?>
                <div class="message error">
                    <?php echo escape($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="message success">
                    <?php echo escape($success); ?>
                    <p style="margin-top:1rem;">
                        <a href="dashboard.php" class="btn">Go to Dashboard</a>
                        <a href="create_post.php" class="btn btn-success">Create Another</a>
                    </p>
                </div>
            <?php else: ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Post Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Category</label>
                        <input type="text" name="category" class="form-control" value="General">
                    </div>
                    
                    <div class="form-group">
                        <label>Content</label>
                        <textarea name="content" class="form-control" rows="10" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-success" style="width:100%;">
                        Publish Post
                    </button>
                    
                    <div style="text-align:center; margin-top:1rem;">
                        <a href="dashboard.php" class="btn btn-secondary">
                            ← Back to Dashboard
                        </a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>