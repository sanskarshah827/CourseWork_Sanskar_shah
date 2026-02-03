<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

// Only admins can access
requireLogin();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../dashboard.php');
    exit;
}

// Handle actions
if (isset($_GET['action'])) {
    if ($_GET['action'] == 'delete' && isset($_GET['id'])) {
        $user_id = (int)$_GET['id'];
        // Don't allow deleting yourself
        if ($user_id != $_SESSION['user_id']) {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $success = "User deleted successfully!";
        } else {
            $error = "You cannot delete your own account!";
        }
    }
    
    if ($_GET['action'] == 'update_role' && isset($_GET['id']) && isset($_GET['role'])) {
        $user_id = (int)$_GET['id'];
        $role = $_GET['role'];
        
        $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->execute([$role, $user_id]);
        $success = "User role updated!";
    }
}


// Get all users
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Panel</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .table-container {
            overflow-x: auto;
            margin: 2rem 0;
        }
        .role-select {
            padding: 5px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        .search-box {
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
        }
        .search-box input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #007bff;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Admin Header -->
    <div style="background: #343a40; color: white; padding: 1.5rem; margin-bottom: 2rem;">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h1 style="margin: 0;">Manage Users</h1>
                <p style="margin: 0.5rem 0 0 0; opacity: 0.9;">Admin Panel</p>
            </div>
            <div>
                <a href="index.php" class="btn">Dashboard</a>
                <a href="../dashboard.php" class="btn">User View</a>
                <a href="../logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Navigation -->
        <div style="display: flex; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap;">
            <a href="index.php">Dashboard</a>
            <a href="users.php" style="color: #007bff; font-weight: bold;">Users</a>
            <a href="posts.php">Posts</a>
            <a href="comments.php">Comments</a>
            <a href="settings.php">Settings</a>
        </div>

        <!-- Messages -->
        <?php if(isset($success)): ?>
        <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
            <?php echo htmlspecialchars($success); ?>
        </div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
            <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>

        <!-- Search Box -->
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search users by username or email...">
            <button class="btn" onclick="searchUsers()">Search</button>
            
        </div>

        <!-- Users Table -->
        <div class="table-container">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th style="padding: 12px; text-align: left;">User</th>
                        <th style="padding: 12px; text-align: left;">Email</th>
                        <th style="padding: 12px; text-align: left;">Role</th>
                        <th style="padding: 12px; text-align: left;">Joined</th>
                        <th style="padding: 12px; text-align: left;">Posts</th>
                        <th style="padding: 12px; text-align: left;">Actions</th>
                    </tr>
                </thead>
                <tbody id="usersTable">
                    <?php foreach($users as $user): ?>
                    <tr style="border-bottom: 1px solid #dee2e6;">
                        <td style="padding: 12px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="user-avatar">
                                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                </div>
                                <div>
                                    <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                    <?php if($user['id'] == $_SESSION['user_id']): ?>
                                    <span style="background: #007bff; color: white; padding: 2px 6px; border-radius: 10px; font-size: 0.8rem;">You</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td style="padding: 12px;"><?php echo htmlspecialchars($user['email']); ?></td>
                        <td style="padding: 12px;">
                            <select class="role-select" onchange="updateRole(<?php echo $user['id']; ?>, this.value)" 
                                    <?php echo $user['id'] == $_SESSION['user_id'] ? 'disabled' : ''; ?>>
                                <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
                                <option value="author" <?php echo $user['role'] == 'author' ? 'selected' : ''; ?>>Author</option>
                                <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                            </select>
                        </td>
                        <td style="padding: 12px;"><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                        <td style="padding: 12px;">
                            <?php
                            $post_count = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE user_id = ?");
                            $post_count->execute([$user['id']]);
                            echo $post_count->fetchColumn();
                            ?>
                        </td>
                        <td style="padding: 12px;">
                            <div style="display: flex; gap: 5px;">
                                <a href="../profile.php?user_id=<?php echo $user['id']; ?>" class="btn btn-sm">View</a>
                               
                                <?php if($user['id'] != $_SESSION['user_id']): ?>
                                <a href="?action=delete&id=<?php echo $user['id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete user <?php echo addslashes($user['username']); ?>?')">
                                    Delete
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Summary -->
        <div style="background: #f8f9fa; padding: 1rem; border-radius: 4px; margin-top: 2rem;">
            <p><strong>Total Users:</strong> <?php echo count($users); ?></p>
            <p><strong>Admins:</strong> 
                <?php
                $admin_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
                echo $admin_count;
                ?>
            </p>
            <p><strong>Authors:</strong> 
                <?php
                $author_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'author'")->fetchColumn();
                echo $author_count;
                ?>
            </p>
        </div>
    </div>

    <script>
    function updateRole(userId, role) {
        if (confirm('Change user role to ' + role + '?')) {
            window.location.href = 'users.php?action=update_role&id=' + userId + '&role=' + role;
        }
    }
    
    function searchUsers() {
        var input = document.getElementById('searchInput').value.toLowerCase();
        var rows = document.querySelectorAll('#usersTable tr');
        
        rows.forEach(function(row) {
            var text = row.textContent.toLowerCase();
            if (text.includes(input)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
    
    // Auto-search as user types
    document.getElementById('searchInput').addEventListener('input', searchUsers);
    </script>
</body>
</html>