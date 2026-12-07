<?php
require __DIR__ . '/includes/auth.php';
sysop_log($conn, $_SESSION['sysop_user'] ?? 'unknown', 'Logged out');
session_destroy();
header('Location: /sysop-9f3a-panel/login.php');
exit;
