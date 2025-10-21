<?php
// config.php - small config for enrollment demo
return [
    'db_path' => __DIR__ . '/enrollment.sqlite',
    // Notification email - for demo this will write to a log file if mail() isn't configured.
    'notification_from' => 'no-reply@school.local',
    'notification_log' => __DIR__ . '/notifications.log',
];
