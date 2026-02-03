<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    
    // Validation
    if (strlen($username) < 3) $errors[] = "Username too short";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email";
    if ($password != $confirm) $errors[] = "Passwords don't match";
    if (strlen($password) < 6) $errors[] = "Password too short";
    
    if (empty($errors)) {
        // Check if user exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if ($stmt->rowCount() > 0) {
            $errors[] = "Username or email already exists";
        } else {
            // Create user
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            
            if ($stmt->execute([$username, $email, $hash])) {
                $success = "Registration successful! Please login.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - BlogWave</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h1 style="text-align:center;">Register</h1>
            
            <?php if(!empty($errors)): ?>
                <div class="message error">
                    <?php foreach($errors as $error): ?>
                        <p><?php echo escape($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if(isset($success)): ?>
                <div class="message success">
                    <?php echo escape($success); ?>
                    <p style="margin-top:1rem;">
                        <a href="login.php" class="btn">Go to Login</a>
                    </p>
                </div>
            <?php else: ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-success" style="width:100%;">Register</button>
                    
                    <div style="text-align:center; margin-top:1rem;">
                        <p>Already have account? <a href="login.php">Login here</a></p>
                        <p><a href="index.php">← Back to Home</a></p>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>