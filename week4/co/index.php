<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=ijdb;charset=utf8mb4', 'root', '');

    // $pdo = new PDO('mysql:host=mysql.cms.gre.ac.uk;dbname=mdb_username;charset=utf8mb4', 'username', 'password');

    $output = 'Database connection established successfully.';
} catch (PDOException $e) {
    $output = 'Unable to connect to the database server: ' . $e->getMessage();
}

include 'template/output.html.php';