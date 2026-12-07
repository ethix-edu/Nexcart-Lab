<?php
require __DIR__ . '/../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = mysqli_prepare($conn, "SELECT * FROM hidden_admin_accounts WHERE username = ? AND password_sha1 = SHA1(?)");
    mysqli_stmt_bind_param($stmt, 'ss', $username, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $acct = mysqli_fetch_assoc($result);

    if ($acct) {
        $_SESSION['sysop_id'] = $acct['id'];
        $_SESSION['sysop_user'] = $acct['username'];

        $ua = substr($_SERVER['HTTP_USER_AGENT'] ?? 'unknown', 0, 190);
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $stmt2 = mysqli_prepare($conn, "INSERT INTO hidden_admin_sessions (device_label, ip_address, user_agent) VALUES (?, ?, ?)");
        $label = 'New device (first seen just now)';
        mysqli_stmt_bind_param($stmt2, 'sss', $label, $ip, $ua);
        mysqli_stmt_execute($stmt2);
        $_SESSION['sysop_session_row_id'] = mysqli_insert_id($conn);

        require __DIR__ . '/includes/auth.php'; // safe to re-require, defines sysop_log()
        sysop_log($conn, $acct['username'], "Logged in from $ip");

        header('Location: /sysop-9f3a-panel/dashboard.php');
        exit;
    }
    $error = 'Invalid credentials.';
}
$page_title = 'Ops Console — Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $page_title; ?></title>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<div class="sysop-banner">OUT-OF-BAND INFRASTRUCTURE CONSOLE &middot; INTERNAL USE ONLY</div>
<section class="section" style="padding-top:70px;">
  <div class="form-card">
    <div class="brand" style="margin-bottom:18px;"><span class="dot" style="background:var(--danger); box-shadow:0 0 10px var(--danger);"></span>sysop-console</div>
    <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="post">
      <div class="field"><label>Username</label><input name="username" autocomplete="off"></div>
      <div class="field"><label>Password</label><input type="password" name="password"></div>
      <button class="btn btn-danger btn-block" type="submit">Authenticate</button>
    </form>
    <p class="form-note">This console is not linked from anywhere on the public site.</p>
  </div>
</section>
</body>
</html>
