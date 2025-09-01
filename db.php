<?php
$host = 'localhost';
$db   = 'todo_db';
$user = 'postgres';
$pass = 'root';
$dsn = "pgsql:host=$host;dbname=$db";
try {
    $pdo = new PDO($dsn, $user, $pass);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
