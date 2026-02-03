<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

$query = isset($_GET['q']) ? $_GET['q'] : '';
$results = [];

if (!empty($query)) {
    $stmt = $pdo->prepare("SELECT p.*, u.username 
                          FROM posts p 
                          JOIN users u ON p.user_id = u.id 
                          WHERE (p.title LIKE ? OR p.content LIKE ?) 
                          AND p.status='published' 
                          ORDER BY p.created_at DESC");
    $search = "%$query%";
    $stmt->execute([$search, $search]);
    $results = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search - BlogWave</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">BlogWave</a>
                <div class="nav-links">
                    <a href="index.php">Home</a>
                    <a href="search.php">Search</a>
                    <?php if(isLoggedIn()): ?>
                        <a href="dashboard.php">Dashboard</a>
                        <a href="logout.php" class="btn btn-danger">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn">Login</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <div class="container">
        <!-- Search Box -->
        <div style="text-align:center; padding:3rem 0;">
            <h1>Search Posts</h1>
            <form method="GET" style="max-width:600px; margin:0 auto;">
                <div style="display:flex;">
                    <input type="text" name="q" class="form-control" 
                           value="<?php echo escape($query); ?>" 
                           placeholder="Search for posts..." 
                           style="flex:1; border-radius:4px 0 0 4px;">
                    <button type="submit" class="btn" style="border-radius:0 4px 4px 0;">Search</button>
                </div>
            </form>
        </div>

        <!-- Results -->
        <?php if(!empty($query)): ?>
        <h2>Results for "<?php echo escape($query); ?>"</h2>
        
        <?php if(count($results) > 0): ?>
        <div class="posts">
            <?php foreach($results as $post): ?>
            <div class="post">
                <h3>
                    <a href="view_post.php?id=<?php echo $post['id']; ?>">
                        <?php echo escape($post['title']); ?>
                    </a>
                </h3>
                <div class="post-meta">
                    By <?php echo escape($post['username']); ?> | 
                    <?php echo date('F j, Y', strtotime($post['created_at'])); ?>
                </div>
                <p><?php echo substr(escape($post['content']), 0, 200); ?>...</p>
                <a href="view_post.php?id=<?php echo $post['id']; ?>" class="btn">Read More</a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="message">
            <p>No posts found matching your search.</p>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>