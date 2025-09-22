<?php
// setup_database.php - Run this once to create the database and table
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=3308;charset=$charset";
$options = [
  PDO::ATTR_ERRMODE => PDO::ATTR_ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    // Connect without specifying database
    $pdo = new PDO($dsn, $user, $pass, $options);

    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS bpk_school");
    $pdo->exec("USE bpk_school");

    // Create students table
    $sql = "CREATE TABLE IF NOT EXISTS tb_student (
        id INT AUTO_INCREMENT PRIMARY KEY,
        Number VARCHAR(10) NOT NULL,
        Code VARCHAR(20) NOT NULL,
        Prenname VARCHAR(50) NOT NULL,
        Name VARCHAR(100) NOT NULL,
        Surname VARCHAR(100) NOT NULL,
        classroom VARCHAR(20) NOT NULL,
        email VARCHAR(150) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    $pdo->exec($sql);

    // Insert sample data
    $sampleData = [
        ['1', 'STD001', 'นาย', 'จิรายุ', 'ใจดี', '101', 'jirayu@email.com'],
        ['2', 'STD002', 'นางสาว', 'สมศรี', 'สุขใจ', '101', 'somsri@email.com'],
        ['3', 'STD003', 'นาย', 'วิทยา', 'รักเรียน', '102', 'witthaya@email.com'],
        ['4', 'STD004', 'นางสาว', 'นิดา', 'ขยันเรียน', '102', 'nida@email.com'],
        ['5', 'STD005', 'นาย', 'ชัย', 'เก่งกล้า', '101', 'chai@email.com']
    ];

    $stmt = $pdo->prepare("INSERT INTO tb_student (Number, Code, Prenname, Name, Surname, classroom, email) VALUES (?, ?, ?, ?, ?, ?, ?)");

    foreach ($sampleData as $student) {
        $stmt->execute($student);
    }

    echo "Database 'bpk_school' and table 'tb_student' created successfully!<br>";
    echo "Sample data inserted.<br>";
    echo "You can now use the search.php file.";

} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}
?>
