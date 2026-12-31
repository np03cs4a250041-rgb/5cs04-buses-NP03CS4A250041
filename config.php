<?php
// Database connection settings.
// Keep this file private and do not upload it to GitHub.
if (PHP_SAPI === 'cli-server') {
    // Local PHP server through the SSH tunnel.
    $host = '127.0.0.1;port=3307';
} else {
    // College server.
    $host = 'localhost';
}

$db = 'np03cs4a250041';
$user = 'np03cs4a250041';
$pass = 'vmUAHq86YuWsgj';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
