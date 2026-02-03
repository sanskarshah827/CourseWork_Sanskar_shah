
<?php
// Simple database config
$host = 'localhost';
$dbname = 'np03cs4a240238';
$username = 'np03cs4a240238';  // Change to school's username
$password = 'q0ivD3thrb';      // Change to school's password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", 
                   $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully";
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>