<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/notify.php';
$db = get_db();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: attendance.php'); exit;
}

$date = $_POST['date'] ?? date('Y-m-d');
$statuses = $_POST['status'] ?? [];

// Save each student's status (upsert)
$ins = $db->prepare('INSERT INTO attendance (student_id,date,status) VALUES (?,?,?)');
$upd = $db->prepare('UPDATE attendance SET status = ? WHERE student_id = ? AND date = ?');
$sel = $db->prepare('SELECT id FROM attendance WHERE student_id = ? AND date = ?');

foreach($statuses as $sid => $st){
    // sanitize
    $sid = (int)$sid;
    $st = ($st === 'absent') ? 'absent' : 'present';
    $sel->execute([$sid, $date]);
    if ($sel->fetch()) {
        $upd->execute([$st, $sid, $date]);
    } else {
        $ins->execute([$sid, $date, $st]);
    }
    if ($st === 'absent') {
        // get student info
        $s = $db->prepare('SELECT * FROM students WHERE id = ?');
        $s->execute([$sid]);
        $row = $s->fetch();
        if ($row) notify_absence($row, $date);
    }
}

header('Location: attendance.php?date=' . urlencode($date));
exit;
