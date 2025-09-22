<?php
// config.php
$host = '127.0.0.1';
$db   = 'bpk_school';
$user = 'root';     // ถ้าใช้ XAMPP ปกติจะเป็น root
$pass = '';         // หรือ password ที่ตั้งไว้
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=3308;dbname=$db;charset=$charset";
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];

try {
  $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
  exit('Database error: ' . $e->getMessage());
}
