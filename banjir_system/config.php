<?php
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'banjir_db';

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

session_start();

// Base URL untuk memudahkan include
define('BASE_URL', 'http://localhost/banjir_system/');
define('BASE_PATH', dirname(__FILE__) . '/');
?>