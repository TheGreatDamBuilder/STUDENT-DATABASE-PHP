<?php
require 'config.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$class = isset($_GET['class']) ? trim($_GET['class']) : '';

$sql = "SELECT `Number`,`Code`,`Prenname`,`Name`,`Surname`,`classroom`,`email`
        FROM tb_student
        WHERE 1";
$params = [];

if ($q !== '') {
    $sql .= " AND (`Name` LIKE :q1 OR `Surname` LIKE :q2 OR `email` LIKE :q3)";
    $params[':q1'] = "%$q%";
    $params[':q2'] = "%$q%";
    $params[':q3'] = "%$q%";
}
if ($class !== '') {
    $sql .= " AND `classroom` = :class";
    $params[':class'] = $class;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>ค้นหานักเรียน</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <h3>ค้นหานักเรียน</h3>
  <form class="row g-2 mb-3" method="get">
    <div class="col-auto">
      <input name="q" value="<?=htmlspecialchars($q)?>" class="form-control" placeholder="ชื่อ/นามสกุล/อีเมล">
    </div>
    <div class="col-auto">
      <input name="class" value="<?=htmlspecialchars($class)?>" class="form-control" placeholder="ห้อง (ตัวอย่าง 101)">
    </div>
    <div class="col-auto">
      <button class="btn btn-primary">ค้นหา</button>
    </div>
  </form>

  <table class="table table-striped table-bordered">
    <thead><tr><th>เลขที่</th><th>รหัส</th><th>คำนำหน้า</th><th>ชื่อ</th><th>นามสกุล</th><th>ห้อง</th><th>อีเมล</th></tr></thead>
    <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?=htmlspecialchars($r['Number'])?></td>
          <td><?=htmlspecialchars($r['Code'])?></td>
          <td><?=htmlspecialchars($r['Prenname'])?></td>
          <td><?=htmlspecialchars($r['Name'])?></td>
          <td><?=htmlspecialchars($r['Surname'])?></td>
          <td><?=htmlspecialchars($r['classroom'])?></td>
          <td><?=htmlspecialchars($r['email'])?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
