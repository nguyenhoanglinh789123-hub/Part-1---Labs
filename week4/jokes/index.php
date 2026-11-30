<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=ijdb;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = 'SELECT joketext FROM joke';
    $jokes = $pdo->query($sql);
} catch (PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
}

include 'templates/jokes.html.php';