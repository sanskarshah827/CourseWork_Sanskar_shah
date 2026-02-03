<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
requireLogin();

// Handle AJAX request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])) {
    $post_id = (int)$_POST['post_id'];
    
    // Check ownership
    $stmt = $pdo->prepare("SELECT user_id FROM posts WHERE id = ?");
    $stmt->execute([$post_id]);
    $post = $stmt->fetch();
    
    $response = ['success' => false];
    
    if ($post && ($post['user_id'] == $_SESSION['user_id'] || $_SESSION['role'] == 'admin')) {
        $delete_stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        if ($delete_stmt->execute([$post_id])) {
            $response['success'] = true;
            $response['message'] = 'Post deleted successfully';
        } else {
            $response['message'] = 'Error deleting post';
        }
    } else {
        $response['message'] = 'Permission denied';
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Handle regular form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['post_id'])) {
        die("Post ID required");
    }
    
    $post_id = (int)$_POST['post_id'];
    
    // Check ownership
    $stmt = $pdo->prepare("SELECT user_id FROM posts WHERE id = ?");
    $stmt->execute([$post_id]);
    $post = $stmt->fetch();
    
    if ($post && ($post['user_id'] == $_SESSION['user_id'] || $_SESSION['role'] == 'admin')) {
        $delete_stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        if ($delete_stmt->execute([$post_id])) {
            header('Location: dashboard.php?success=post_deleted');
            exit;
        }
    }
    
    header('Location: dashboard.php?error=delete_failed');
    exit;
}

// If accessed via GET, show confirmation page
if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$post_id = (int)$_GET['id'];

// Get post details for confirmation
$stmt = $pdo->prepare("SELECT p.*, u.username FROM posts p 
                      JOIN users u ON p.user_id = u.id 
                      WHERE p.id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    header('Location: dashboard.php?error=post_not_found');
    exit;
}

// Check ownership
if ($post['user_id'] != $_SESSION['user_id'] && $_SESSION['role'] != 'admin') {
    die("You don't have permission to delete this post");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Post - BlogWave</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .confirmation-box {
            max-width: 500px;
            margin: 4rem auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .post-preview {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 6px;
            margin: 1.5rem 0;
            text-align: left;
        }
        .warning {
            background: #fff3cd;
            color: #856404;
            padding: 1rem;
            border-radius: 4px;
            border: 1px solid #ffeaa7;
            margin: 1rem 0;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 10px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
        }
        .btn-delete:hover {
            background: #c82333;
        }
        .btn-cancel {
            background: #6c757d;
            color: white;
            padding: 10px 30px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
            display: inline-block;
            margin-left: 1rem;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">BlogWave</a>
                <div class="nav-links">
                    <a href="index.php">Home</a>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                </div>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="confirmation-box">
            <h1>Delete Post</h1>
            
            <div class="warning">
                <h3 style="color: #dc3545; margin-top: 0;">⚠️ Warning</h3>
                <p>Are you sure you want to delete this post? This action cannot be undone.</p>
            </div>
            
            <div class="post-preview">
                <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                <p><strong>Author:</strong> <?php echo htmlspecialchars($post['username']); ?></p>
                <p><strong>Created:</strong> <?php echo date('F j, Y', strtotime($post['created_at'])); ?></p>
                <p><strong>Status:</strong> <?php echo htmlspecialchars($post['status']); ?></p>
            </div>
            
            <form method="POST" action="delete.php" id="deleteForm">
                <input type="hidden" name="post_id" value="<?php echo $post_id; ?>">
                
                <button type="submit" class="btn-delete" onclick="return confirm('Are you absolutely sure?')">
                    Yes, Delete This Post
                </button>
                
                <a href="dashboard.php" class="btn-cancel">No, Go Back</a>
            </form>
            
            <p style="margin-top: 2rem; color: #666; font-size: 0.9rem;">
                <i>Note: All comments on this post will also be deleted.</i>
            </p>
        </div>
    </div>
</body>
</html>