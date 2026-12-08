<?php
// Change the port to 3307 if your MySQL server uses it.
$host = '127.0.0.1';
$port = 3307;
$dbname = 'chapter_lane';
$user = 'root';
$password = '';
try {
    $db = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    http_response_code(503);
    exit('Database connection failed. Import chapter_lane.sql and check partials/database.php.');
}
