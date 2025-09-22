<?php
// Database folder index - Easy access to database-related files
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>ฐานข้อมูลนักเรียน</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <h3>ฐานข้อมูลนักเรียน</h3>
  <div class="list-group">
    <a href="search.php" class="list-group-item list-group-item-action">
      🔍 ค้นหานักเรียน
    </a>
    <a href="setup_database_mysqli.php" class="list-group-item list-group-item-action">
      ⚙️ ตั้งค่าฐานข้อมูล (ถ้ายังไม่ได้ตั้งค่า)
    </a>
  </div>

  <h4 class="mt-4">ไฟล์ในโฟลเดอร์นี้:</h4>
  <ul>
    <li><code>config.php</code> - การตั้งค่าการเชื่อมต่อฐานข้อมูล</li>
    <li><code>search.php</code> - ระบบค้นหานักเรียน</li>
    <li><code>setup_database.php</code> - ตั้งค่าฐานข้อมูล (PDO)</li>
    <li><code>setup_database_mysqli.php</code> - ตั้งค่าฐานข้อมูล (MySQLi)</li>
    <li><code>index.php</code> - หน้าหลักนี้</li>
  </ul>
</body>
</html>
