<?php
// notify.php - simple absence notification (mail or log)
function notify_absence(array $student, string $date){
    $cfg = require __DIR__ . '/config.php';
    $to = $student['parent_email'] ?? null;
    $subject = 'Absence notice for ' . ($student['first_name'] . ' ' . $student['last_name']);
    $message = "Dear parent/guardian,\n\nThis is to inform you that your child " . ($student['first_name'] . ' ' . $student['last_name']) . " was marked absent on {$date}.\n\nRegards,\nSchool";
    $headers = 'From: ' . $cfg['notification_from'] . "\r\n";

    if ($to && filter_var($to, FILTER_VALIDATE_EMAIL)){
        // Try PHP mail; on XAMPP this usually requires configuring SMTP or using a tool like msmtp.
        $sent = @mail($to, $subject, $message, $headers);
        if (!$sent) {
            // fallback: append to notifications log
            file_put_contents($cfg['notification_log'], date('[Y-m-d H:i] ') . "FAILED mail to {$to} for student {$student['id']} on {$date}\n" , FILE_APPEND);
            file_put_contents($cfg['notification_log'], date('[Y-m-d H:i] ') . "Message: {$message}\n\n", FILE_APPEND);
        } else {
            file_put_contents($cfg['notification_log'], date('[Y-m-d H:i] ') . "Sent mail to {$to} for student {$student['id']} on {$date}\n", FILE_APPEND);
        }
    } else {
        // No parent email configured - log it
        file_put_contents($cfg['notification_log'], date('[Y-m-d H:i] ') . "No email for student {$student['id']} - absent on {$date}\n", FILE_APPEND);
    }
}
