<?php
require __DIR__ . '/../../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['sysop_id'])) {
    header('Location: /sysop-9f3a-panel/login.php');
    exit;
}

function logging_enabled($conn) {
    $r = mysqli_query($conn, "SELECT value FROM app_settings WHERE setting_key = 'logging_enabled'");
    if (!$r) return true; // fail open, same as a lot of real systems
    $row = mysqli_fetch_assoc($r);
    return $row ? $row['value'] === '1' : true;
}

function sysop_log($conn, $actor, $action) {
    if (!logging_enabled($conn)) return;
    $stmt = mysqli_prepare($conn, "INSERT INTO hidden_admin_logs (actor, action) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, 'ss', $actor, $action);
    mysqli_stmt_execute($stmt);
}
