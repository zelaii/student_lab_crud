<?php
$host = "localhost:33066";
$user = "root";  // default XAMPP/WAMP user
$pass = "";      // default password is empty
$db   = "student_lab";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}
?>
