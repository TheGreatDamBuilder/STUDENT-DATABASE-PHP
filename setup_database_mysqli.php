<?php
// setup_database_mysqli.php - Run this once to create the database and table using mysqli
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$port = 3308;

try {
    // Connect to MySQL server
    $conn = mysqli_connect($host, $user, $pass, '', $port);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    echo "Connected to MySQL server successfully!<br>";

    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS bpk_school";
    if (mysqli_query($conn, $sql)) {
        echo "Database 'bpk_school' created successfully!<br>";
    } else {
        echo "Error creating database: " . mysqli_error($conn) . "<br>";
    }

    // Select the database
    mysqli_select_db($conn, 'bpk_school');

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

    if (mysqli_query($conn, $sql)) {
        echo "Table 'tb_student' created successfully!<br>";
    } else {
        echo "Error creating table: " . mysqli_error($conn) . "<br>";
    }

    // Insert sample data
    $sampleData = [
        ['1', 'STD001', 'นาย', 'จิรายุ', 'ใจดี', '101', 'jirayu@email.com'],
        ['2', 'STD002', 'นางสาว', 'สมศรี', 'สุขใจ', '101', 'somsri@email.com'],
        ['3', 'STD003', 'นาย', 'วิทยา', 'รักเรียน', '102', 'witthaya@email.com'],
        ['4', 'STD004', 'นางสาว', 'นิดา', 'ขยันเรียน', '102', 'nida@email.com'],
        ['5', 'STD005', 'นาย', 'ชัย', 'เก่งกล้า', '101', 'chai@email.com']
    ];

    foreach ($sampleData as $student) {
        $sql = "INSERT INTO tb_student (Number, Code, Prenname, Name, Surname, classroom, email)
                VALUES ('$student[0]', '$student[1]', '$student[2]', '$student[3]', '$student[4]', '$student[5]', '$student[6]')";

        if (mysqli_query($conn, $sql)) {
            echo "Inserted student: $student[3] $student[4]<br>";
        } else {
            echo "Error inserting data: " . mysqli_error($conn) . "<br>";
        }
    }

    echo "<br>Database setup completed successfully!<br>";
    echo "You can now use the search.php file.";

    mysqli_close($conn);

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
