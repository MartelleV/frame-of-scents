<?php
$db_host = '127.0.0.1';
$db_user = 'username'; // Set the MySQL username here
$db_pass = 'password'; // Set the MySQL password here
$db_name = 'fragrance_db';

try {
    $db = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}