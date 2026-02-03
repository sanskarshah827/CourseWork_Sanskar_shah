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
    <title>My Profile - BlogWave</title>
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
                    <a href="profile.php" class="active">Profile</a>
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                </div>
            </nav>
        </div>
    </header>

    <div class="container">
        <div style="max-width: 600px; margin: 2rem auto;">
            <h1>My Profile</h1>
            
            <?php
            // Get user info
            $stmt = $pdo->prepare("SELECT username, email, role, created_at FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();
            
            if(isset($_POST['update'])) {
                $email = trim($_POST['email']);
                $bio = trim($_POST['bio']);
                
                if(filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $update_stmt = $pdo->prepare("UPDATE users SET email = ?, bio = ? WHERE id = ?");
                    if($update_stmt->execute([$email, $bio, $_SESSION['user_id']])) {
                        echo '<div class="success">Profile updated successfully!</div>';
                    }
                } else {
                    echo '<div class="error">Invalid email address</div>';
                }
            }
            ?>
            
            <div style="background: white; padding: 2rem; border-radius: 8px; margin: 2rem 0;">
                <form method="POST">
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Username</label>
                        <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" 
                               style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" 
                               disabled>
                        <small style="color: #666;">Username cannot be changed</small>
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Email</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" 
                               style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" 
                               required>
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Bio (Optional)</label>
                        <textarea name="bio" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;"><?php 
                            echo htmlspecialchars($user['bio'] ?? ''); 
                        ?></textarea>
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Account Information</label>
                        <div style="background: #f8f9fa; padding: 1rem; border-radius: 4px;">
                            <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
                            <p><strong>Member since:</strong> <?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
                        </div>
                    </div>
                    
                    <button type="submit" name="update" 
                            style="background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">
                        Update Profile
                    </button>
                </form>
            </div>
            
            <div style="margin-top: 2rem;">
                <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>