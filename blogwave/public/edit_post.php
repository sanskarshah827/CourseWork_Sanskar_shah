<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
requireLogin();

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$id = (int)$_GET['id'];

// Get post
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$post = $stmt->fetch();

if (!$post) {
    die("Post not found or no permission");
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = $_POST['content'];
    $category = trim($_POST['category']);
    $status = $_POST['status'];
    
    if (empty($title) || empty($content)) {
        $error = "Title and content required";
    } else {
        $stmt = $pdo->prepare("UPDATE posts SET title=?, content=?, category=?, status=? 
                              WHERE id=? AND user_id=?");
        
        if ($stmt->execute([$title, $content, $category, $status, $id, $_SESSION['user_id']])) {
            $success = "Post updated!";
            $post['title'] = $title;
            $post['content'] = $content;
            $post['category'] = $category;
            $post['status'] = $status;
        } else {
            $error = "Update failed";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Post - BlogWave</title>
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
                    <a href="view_post.php?id=<?php echo $id; ?>" class="btn">View Post</a>
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                </div>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="form-container">
            <h1 style="text-align:center;">Edit Post</h1>
            
            <?php if($error): ?>
                <div class="message error"><?php echo escape($error); ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="message success">
                    <?php echo escape($success); ?>
                    <p style="margin-top:1rem;">
                        <a href="view_post.php?id=<?php echo $id; ?>" class="btn">View Post</a>
                        <a href="dashboard.php" class="btn btn-secondary">Dashboard</a>
                    </p>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Post Title</label>
                    <input type="text" name="title" class="form-control" 
                           value="<?php echo escape($post['title']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" name="category" class="form-control" 
                           value="<?php echo escape($post['category']); ?>">
                </div>
                
                <div class="form-group">
                    <label>Content</label>
                    <textarea name="content" class="form-control" rows="10" required>
                        <?php echo escape($post['content']); ?>
                    </textarea>
                </div>
                
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="draft" <?php echo $post['status']=='draft'?'selected':''; ?>>Draft</option>
                        <option value="published" <?php echo $post['status']=='published'?'selected':''; ?>>Published</option>
                    </select>
                </div>
                
                <div style="display:flex; gap:1rem;">
                    <button type="submit" class="btn btn-success" style="flex:1;">Update</button>
                    <a href="view_post.php?id=<?php echo $id; ?>" class="btn" style="flex:1;">View</a>
                    <a href="dashboard.php" class="btn btn-secondary" style="flex:1;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>