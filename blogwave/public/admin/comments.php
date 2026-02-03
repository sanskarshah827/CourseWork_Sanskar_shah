<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Only admins can access
requireLogin();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../dashboard.php');
    exit;
}

// Get all comments
$comments = $pdo->query("SELECT c.*, u.username, p.title as post_title 
                        FROM comments c 
                        LEFT JOIN users u ON c.user_id = u.id 
                        JOIN posts p ON c.post_id = p.id 
                        ORDER BY c.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Moderate Comments - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div style="padding: 2rem;">
        <h1>Moderate Comments (<?php echo count($comments); ?>)</h1>
        <a href="index.php">← Back to Admin</a>
        
        <table style="width:100%; margin-top:2rem;">
            <tr><th>Comment</th><th>Author</th><th>Post</th><th>Status</th><th>Date</th><th>Actions</th></tr>
            <?php foreach($comments as $comment): ?>
            <tr>
                <td><?php echo substr(htmlspecialchars($comment['comment']), 0, 100); ?>...</td>
                <td><?php echo htmlspecialchars($comment['username'] ?? 'Guest'); ?></td>
                <td><?php echo htmlspecialchars($comment['post_title']); ?></td>
                <td><?php echo htmlspecialchars($comment['status']); ?></td>
                <td><?php echo date('M j, Y', strtotime($comment['created_at'])); ?></td>
                <td>
                    <a href="?approve=<?php echo $comment['id']; ?>">Approve</a>
                    <a href="?delete=<?php echo $comment['id']; ?>">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>