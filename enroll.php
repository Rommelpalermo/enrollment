<?php
require_once __DIR__ . '/db.php';
$db = get_db();
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $fn = trim($_POST['first_name'] ?? '');
    $ln = trim($_POST['last_name'] ?? '');
    $grade = trim($_POST['grade'] ?? '');
    $email = trim($_POST['parent_email'] ?? '');
    if ($fn && $ln){
        $ins = $db->prepare('INSERT INTO students (first_name,last_name,grade,parent_email) VALUES (?,?,?,?)');
        $ins->execute([$fn,$ln,$grade,$email]);
        header('Location: students.php'); exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Enroll Student</title></head>
<body>
  <h1>Enroll new student</h1>
  <form method="post">
    <label>First name: <input name="first_name" required></label><br>
    <label>Last name: <input name="last_name" required></label><br>
    <label>Grade: <input name="grade"></label><br>
    <label>Parent email: <input name="parent_email" type="email"></label><br>
    <button type="submit">Enroll</button>
  </form>
  <p><a href="index.php">Back</a></p>
</body>
</html>
