<?php
require_once __DIR__ . '/db.php';
$db = get_db();
$rows = $db->query('SELECT * FROM students ORDER BY last_name, first_name')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Students</title></head>
<body>
  <h1>Students</h1>
  <table border="1" cellpadding="6">
    <tr><th>ID</th><th>Name</th><th>Grade</th><th>Parent email</th><th>Actions</th></tr>
    <?php foreach($rows as $r): ?>
    <tr>
      <td><?php echo $r['id']?></td>
      <td><?php echo htmlspecialchars($r['first_name'].' '.$r['last_name'])?></td>
      <td><?php echo htmlspecialchars($r['grade'])?></td>
      <td><?php echo htmlspecialchars($r['parent_email'])?></td>
      <td><a href="attendance.php?student_id=<?php echo $r['id']?>">Attendance</a></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <p><a href="index.php">Back</a></p>
</body>
</html>
