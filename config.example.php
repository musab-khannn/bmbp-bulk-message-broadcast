<?php
// Copy this file to config.php and fill in your own values.
// config.php is git-ignored so real credentials never get committed.
return [
    'db' => [
        'host' => 'localhost',
        'user' => 'root',
        'pass' => '',
        'name' => 'msgsender',
    ],
    'smtp' => [
        'host'     => 'smtp.gmail.com',
        'port'     => 465,
        'secure'   => 'ssl',
        'username' => 'you@example.com',
        // For Gmail, create an App Password: https://myaccount.google.com/apppasswords
        'password' => 'your-app-password',
    ],
    // Python executable used to drive the Android phone over ADB for SMS
    'python' => 'python',
];
