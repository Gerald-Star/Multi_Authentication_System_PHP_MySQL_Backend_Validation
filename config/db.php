<?php


function getDatabaseConnection() {
    $host = 'localhost';
    $db   = 'userauth';
    $username = 'root';
    $password = 'user';
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

    // Create MySQLi connection
    $conn = new mysqli($host, $username, $password, $db);
    // Check connection

    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    return $conn;
}

?>