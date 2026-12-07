<?php
require __DIR__ . '/../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$error = '';
$debug_query = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_md5 = md5($password);

    // A03: Injection. Both fields are concatenated straight into the SQL
    // string - no prepared statement, no escaping. A username of
    //   ' OR '1'='1' -- 
    // bypasses the password check entirely.
    $query = "SELECT * FROM admins WHERE username = '$username' AND password_md5 = '$password_md5'";
    $result = @mysqli_query($conn, $query);

    if ($result === false) {
        // A05: Security Misconfiguration — the raw DB error (and the
        // query that produced it) is shown straight to the browser.
        // That's exactly the oracle you need to iterate on a payload.
        $error = 'SQL error: ' . mysqli_error($conn);
        $debug_query = $query;
    } elseif (mysqli_num_rows($result) > 0) {
        $admin = mysqli_fetch_assoc($result);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_user'] = $admin['username'];
        header('Location: /admin/dashboard.php');
        exit;
    } else {
        $error = 'Invalid credentials.';
        $debug_query = $query;
    }
}

$page_title = 'NexCart Admin — Login';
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
<section class="section" style="padding-top:90px;">
  <div class="form-card">
    <div class="brand" style="margin-bottom:18px;"><span class="dot"></span>NexCart Admin</div>
    <?php if ($error): ?>
      <div class="alert alert-error">
        <?php echo htmlspecialchars($error); ?>
        <?php if ($debug_query): ?><div class="mono" style="margin-top:8px; font-size:11px; opacity:0.8; word-break:break-all;"><?php echo htmlspecialchars($debug_query); ?></div><?php endif; ?>
      </div>
    <?php endif; ?>
    <form method="post">
      <div class="field"><label>Username</label><input name="username" autocomplete="off"></div>
      <div class="field"><label>Password</label><input type="password" name="password"></div>
      <button class="btn btn-primary btn-block" type="submit">Log in</button>
    </form>
    <p class="form-note">Staff access only.</p>
  </div>
</section>
</body>
</html>
