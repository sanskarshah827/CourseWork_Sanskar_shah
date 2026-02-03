<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Only admins can access
requireLogin();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../dashboard.php');
    exit;
}

// Get statistics for admin dashboard
$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_posts = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$total_comments = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
$total_published = $pdo->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn();
$pending_comments = $pdo->query("SELECT COUNT(*) FROM comments WHERE status = 'pending'")->fetchColumn();

// Get recent activities
$recent_users = $pdo->query("SELECT username, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recent_posts = $pdo->query("SELECT p.title, u.username, p.created_at, p.status 
                             FROM posts p 
                             JOIN users u ON p.user_id = u.id 
                             ORDER BY p.created_at DESC 
                             LIMIT 5")->fetchAll();

// Get recent comments
$recent_comments = $pdo->query("SELECT c.*, u.username, p.title as post_title 
                                FROM comments c 
                                LEFT JOIN users u ON c.user_id = u.id 
                                JOIN posts p ON c.post_id = p.id 
                                ORDER BY c.created_at DESC 
                                LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BlogWave</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        .admin-header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .stat-card h3 {
            font-size: 2.5rem;
            margin: 0;
            color: #3498db;
        }
        .stat-card p {
            color: #666;
            margin: 0.5rem 0 0 0;
            font-size: 0.9rem;
        }
        .admin-nav {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .admin-nav ul {
            display: flex;
            list-style: none;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin: 0;
            padding: 0;
        }
        .admin-nav a {
            padding: 0.8rem 1.5rem;
            background: #f8f9fa;
            color: #333;
            text-decoration: none;
            border-radius: 4px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .admin-nav a:hover,
        .admin-nav a.active {
            background: #3498db;
            color: white;
        }
        .admin-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }
        .admin-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        .activity-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .activity-list li {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .activity-list li:last-child {
            border-bottom: none;
        }
        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .badge-success { background: #27ae60; color: white; }
        .badge-warning { background: #f39c12; color: white; }
        .badge-info { background: #3498db; color: white; }
        .badge-danger { background: #e74c3c; color: white; }
        .badge-secondary { background: #7f8c8d; color: white; }
        
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        .quick-action-btn {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 6px;
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
        }
        .quick-action-btn:hover {
            background: #3498db;
            color: white;
            transform: translateY(-2px);
        }
        .chart-container {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin: 2rem 0;
        }
        .table-responsive {
            overflow-x: auto;
        }
        @media (max-width: 768px) {
            .admin-content {
                grid-template-columns: 1fr;
            }
            .admin-nav ul {
                flex-direction: column;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Admin Header -->
    <div class="admin-header">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1 style="margin: 0;"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
                    <p style="margin: 0.5rem 0 0 0; opacity: 0.9;">
                        Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> (Admin)
                    </p>
                </div>
                <div>
                    <a href="../dashboard.php" class="btn" style="margin-right: 1rem;">
                        <i class="fas fa-user"></i> User Dashboard
                    </a>
                    <a href="../logout.php" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="admin-container">
        <!-- Admin Navigation -->
        <div class="admin-nav">
            <ul>
                <li><a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
                <li><a href="posts.php"><i class="fas fa-newspaper"></i> Posts</a></li>
                <li><a href="comments.php"><i class="fas fa-comments"></i> Comments</a></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            </ul>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3><?php echo $total_users; ?></h3>
                <p><i class="fas fa-users"></i> Total Users</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $total_posts; ?></h3>
                <p><i class="fas fa-file-alt"></i> Total Posts</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $total_published; ?></h3>
                <p><i class="fas fa-check-circle"></i> Published Posts</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $total_comments; ?></h3>
                <p><i class="fas fa-comment"></i> Total Comments</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $pending_comments; ?></h3>
                <p><i class="fas fa-clock"></i> Pending Comments</p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="admin-card">
            <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
            <div class="quick-actions">
               
                </a>
                <a href="../create_post.php" class="quick-action-btn">
                    <i class="fas fa-plus"></i> Create Post
                </a>
                <a href="comments.php?filter=pending" class="quick-action-btn">
                    <i class="fas fa-comment-check"></i> Moderate
                </a>
                <a href="settings.php" class="quick-action-btn">
                    <i class="fas fa-cogs"></i> Settings
                </a>
                <a href="../../database.sql" class="quick-action-btn" download>
                    <i class="fas fa-download"></i> Backup DB
                </a>
                <a href="?refresh=1" class="quick-action-btn">
                    <i class="fas fa-sync"></i> Refresh
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="admin-content">
            <!-- Recent Posts -->
            <div class="admin-card">
                <h2><i class="fas fa-newspaper"></i> Recent Posts</h2>
                <ul class="activity-list">
                    <?php foreach($recent_posts as $post): ?>
                    <li>
                        <div>
                            <strong><?php echo htmlspecialchars($post['title']); ?></strong>
                            <div style="font-size: 0.85rem; color: #666; margin-top: 0.25rem;">
                                By <?php echo htmlspecialchars($post['username']); ?> • 
                                <?php echo date('M j, g:i a', strtotime($post['created_at'])); ?>
                            </div>
                        </div>
                        <span class="badge <?php echo $post['status'] == 'published' ? 'badge-success' : 'badge-warning'; ?>">
                            <?php echo htmlspecialchars($post['status']); ?>
                        </span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <a href="posts.php" class="btn" style="margin-top: 1rem; width: 100%;">
                    <i class="fas fa-list"></i> View All Posts
                </a>
            </div>

            <!-- Recent Users -->
            <div class="admin-card">
                <h2><i class="fas fa-user-plus"></i> Recent Users</h2>
                <ul class="activity-list">
                    <?php foreach($recent_users as $user): ?>
                    <li>
                        <div>
                            <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                            <div style="font-size: 0.85rem; color: #666; margin-top: 0.25rem;">
                                <?php echo htmlspecialchars($user['email']); ?>
                            </div>
                        </div>
                        <span class="badge 
                            <?php echo $user['role'] == 'admin' ? 'badge-danger' : 
                                    ($user['role'] == 'author' ? 'badge-info' : 'badge-secondary'); ?>">
                            <?php echo htmlspecialchars($user['role']); ?>
                        </span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <a href="users.php" class="btn" style="margin-top: 1rem; width: 100%;">
                    <i class="fas fa-users"></i> Manage All Users
                </a>
            </div>
        </div>

        <!-- Recent Comments -->
        <div class="admin-card">
            <h2><i class="fas fa-comments"></i> Recent Comments</h2>
            <div class="table-responsive">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8f9fa;">
                            <th style="padding: 10px; text-align: left;">Comment</th>
                            <th style="padding: 10px; text-align: left;">User</th>
                            <th style="padding: 10px; text-align: left;">Post</th>
                            <th style="padding: 10px; text-align: left;">Status</th>
                            <th style="padding: 10px; text-align: left;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent_comments as $comment): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 10px;">
                                <?php echo substr(htmlspecialchars($comment['comment']), 0, 50); ?>...
                            </td>
                            <td style="padding: 10px;">
                                <?php echo htmlspecialchars($comment['username'] ?? 'Guest'); ?>
                            </td>
                            <td style="padding: 10px;">
                                <?php echo htmlspecialchars($comment['post_title']); ?>
                            </td>
                            <td style="padding: 10px;">
                                <span class="badge 
                                    <?php echo $comment['status'] == 'approved' ? 'badge-success' : 
                                           ($comment['status'] == 'pending' ? 'badge-warning' : 'badge-danger'); ?>">
                                    <?php echo htmlspecialchars($comment['status']); ?>
                                </span>
                            </td>
                            <td style="padding: 10px;">
                                <?php echo date('M j', strtotime($comment['created_at'])); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <a href="comments.php" class="btn" style="margin-top: 1rem; width: 100%;">
                <i class="fas fa-comment-dots"></i> Moderate Comments
            </a>
        </div>

        <!-- System Info -->
        <div class="admin-card">
            <h2><i class="fas fa-info-circle"></i> System Information</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1rem;">
                <div style="background: #f8f9fa; padding: 1rem; border-radius: 6px;">
                    <strong>PHP Version:</strong> <?php echo phpversion(); ?>
                </div>
                <div style="background: #f8f9fa; padding: 1rem; border-radius: 6px;">
                    <strong>MySQL Version:</strong> <?php echo $pdo->query('SELECT VERSION()')->fetchColumn(); ?>
                </div>
                <div style="background: #f8f9fa; padding: 1rem; border-radius: 6px;">
                    <strong>Server Time:</strong> <?php echo date('Y-m-d H:i:s'); ?>
                </div>
                <div style="background: #f8f9fa; padding: 1rem; border-radius: 6px;">
                    <strong>Memory Usage:</strong> <?php echo round(memory_get_usage() / 1024 / 1024, 2); ?> MB
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer style="background: #2c3e50; color: white; text-align: center; padding: 2rem 0; margin-top: 3rem;">
        <div class="container">
            <p>BlogWave CMS Admin Panel • <?php echo date('Y'); ?></p>
            <p style="font-size: 0.9rem; opacity: 0.8;">
                <i class="fas fa-user-shield"></i> Logged in as: <?php echo htmlspecialchars($_SESSION['username']); ?>
                (<?php echo htmlspecialchars($_SESSION['role']); ?>) • 
                <i class="fas fa-clock"></i> <?php echo date('F j, Y, g:i a'); ?>
            </p>
        </div>
    </footer>

    <script>
    // Auto refresh every 60 seconds
    setTimeout(function() {
        location.reload();
    }, 60000);

    // Confirm before actions
    function confirmAction(action, item) {
        return confirm('Are you sure you want to ' + action + ' this ' + item + '?');
    }
    </script>
</body>
</html>