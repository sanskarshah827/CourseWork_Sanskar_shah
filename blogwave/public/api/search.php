<?php
require_once '../../config/database.php';

header('Content-Type: application/json');

if (isset($_GET['q'])) {
    $query = $_GET['q'];
    
    $stmt = $pdo->prepare("SELECT id, title FROM posts 
                          WHERE title LIKE ? AND status='published' 
                          LIMIT 5");
    $search = "%$query%";
    $stmt->execute([$search]);
    
    echo json_encode($stmt->fetchAll());
}
?>