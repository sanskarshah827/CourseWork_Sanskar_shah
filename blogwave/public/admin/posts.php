<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Only admins can access
requireLogin();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../dashboard.php');
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $post_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    if ($stmt->execute([$post_id])) {
        $success = "Post deleted successfully!";
    }
}

// Get all posts with author info
$posts = $pdo->query("SELECT p.*, u.username 
                     FROM posts p 
                     JOIN users u ON p.user_id = u.id 
                     ORDER BY p.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Posts - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        th {
            background: #2c3e50;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background: #f8f9fa;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 4px;
            margin: 1rem 0;
        }
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        .btn {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 0.9rem;
        }
        .btn-view {
            background: #007bff;
            color: white;
        }
        .btn-edit {
            background: #28a745;
            color: white;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <div style="padding: 2rem;">
        <h1>Manage Posts (<?php echo count($posts); ?>)</h1>
        <a href="index.php">← Back to Admin</a>
        
        <?php if(isset($success)): ?>
        <div class="success">
            ✅ <?php echo htmlspecialchars($success); ?>
        </div>
        <?php endif; ?>
        
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($posts as $post): ?>
                <tr>
                    <td><?php echo htmlspecialchars($post['title']); ?></td>
                    <td><?php echo htmlspecialchars($post['username']); ?></td>
                    <td>
                        <span style="background:<?php echo $post['status']=='published'?'#28a745':'#ffc107'; ?>; 
                              color:white; padding:4px 10px; border-radius:10px; font-size:0.9rem;">
                            <?php echo htmlspecialchars($post['status']); ?>
                        </span>
                    </td>
                    <td><?php echo date('M j, Y', strtotime($post['created_at'])); ?></td>
                    <td>
                        <div class="action-buttons">
                            <a href="../view_post.php?id=<?php echo $post['id']; ?>" class="btn btn-view">View</a>
                            <a href="../edit_post.php?id=<?php echo $post['id']; ?>" class="btn btn-edit">Edit</a>
                            <a href="?delete=<?php echo $post['id']; ?>" 
                               class="btn btn-delete"
                               onclick="return confirm('Delete post: <?php echo addslashes($post['title']); ?>?')">
                                Delete
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php if(empty($posts)): ?>
        <div style="text-align:center; padding:3rem; background:#f8f9fa; border-radius:8px; margin-top:2rem;">
            <p>No posts found.</p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>