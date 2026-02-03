<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireLogin();
if ($_SESSION['role'] !== 'admin') {
    header('Location: ../dashboard.php');
    exit;
}

$message = '';
if ($_POST) {
    $message = 'Settings saved!';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Settings</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div style="padding: 2rem;">
        <h1>⚙️ Settings</h1>
        <a href="index.php">← Back</a>
        
        <?php if($message): ?>
        <div style="background: green; color: white; padding: 1rem; margin: 1rem 0; border-radius: 4px;">
            ✅ <?php echo $message; ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" style="margin-top: 2rem;">
            <h3>General</h3>
            <input type="text" name="site_name" placeholder="Site Name" style="padding: 10px; width: 300px;"><br><br>
            <input type="text" name="site_url" placeholder="Site URL" style="padding: 10px; width: 300px;"><br><br>
            
            <h3>Users</h3>
            <label><input type="checkbox" name="allow_register"> Allow Registration</label><br>
            <label><input type="checkbox" name="verify_email"> Verify Email</label><br><br>
            
            <h3>Comments</h3>
            <label><input type="checkbox" name="approve_comments" checked> Approve Comments</label><br><br>
            
            <button type="submit" style="background: blue; color: white; padding: 10px 30px; border: none; border-radius: 4px;">
                💾 Save
            </button>
        </form>
        
        <div style="margin-top: 3rem; padding: 1.5rem; background: #ffefef; border-radius: 8px;">
            <h3 style="color: red;">⚠️ Danger Zone</h3>
            <button onclick="if(confirm('Sure?')) alert('Not implemented')" style="background: red; color: white; padding: 10px; border: none; margin: 5px;">
                Clear Cache
            </button>
            <button onclick="if(confirm('Sure?')) alert('Not implemented')" style="background: red; color: white; padding: 10px; border: none; margin: 5px;">
                Reset Database
            </button>
        </div>
    </div>
</body>
</html>