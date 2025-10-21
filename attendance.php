<?php
require_once __DIR__ . '/db.php';
$db = get_db();

$date = $_GET['date'] ?? date('Y-m-d');
$students = $db->query('SELECT * FROM students ORDER BY last_name, first_name')->fetchAll();

// Load existing attendance for date
$stmt = $db->prepare('SELECT * FROM attendance WHERE date = ?');
$stmt->execute([$date]);
$existing = [];
foreach($stmt->fetchAll() as $a) $existing[$a['student_id']] = $a;

?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Attendance</title></head>
<body>
  <h1>Attendance for <?php echo htmlspecialchars($date) ?></h1>
  <form method="get">
    <label>Date: <input type="date" name="date" value="<?php echo htmlspecialchars($date) ?>"></label>
    <button type="submit">Go</button>
  </form>

  <form method="post" action="mark_attendance.php">
    <input type="hidden" name="date" value="<?php echo htmlspecialchars($date) ?>">
    <table border="1" cellpadding="6">
      <tr><th></th><th>Name</th><th>Status</th></tr>
      <?php foreach($students as $s):
        $sid = $s['id'];
        $stat = $existing[$sid]['status'] ?? 'present';
      ?>
      <tr>
        <td><?php echo $sid ?></td>
        <td><?php echo htmlspecialchars($s['first_name'].' '.$s['last_name']) ?></td>
        <td>
          <label><input type="radio" name="status[<?php echo $sid ?>]" value="present" <?php if($stat==='present') echo 'checked' ?>> Present</label>
          <label><input type="radio" name="status[<?php echo $sid ?>]" value="absent" <?php if($stat==='absent') echo 'checked' ?>> Absent</label>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
    <button type="submit">Save attendance</button>
  </form>
  <p><a href="index.php">Back</a></p>
</body>
</html>
